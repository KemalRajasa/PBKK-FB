<?php

namespace App\Libraries;

use DomainException;
use RuntimeException;
use Throwable;

/**
 * Aturan bisnis pesanan dan pembayaran. Stok dijaga dengan UPDATE bersyarat,
 * sehingga dua pembeli tiket terakhir tidak bisa sama-sama berhasil.
 */
class Pemesanan
{
    public const METODE = ['va_bca' => 'Virtual Account BCA', 'va_bni' => 'Virtual Account BNI', 'va_mandiri' => 'Virtual Account Mandiri', 'qris' => 'QRIS'];

    private const PREFIX_VA = ['va_bca' => '39011', 'va_bni' => '98801', 'va_mandiri' => '88608'];

    /**
     * @param array $jumlah  [tiketId => qty]
     * @param array $pemesan ['nama' => , 'email' => , 'hp' => ]
     * @param array $peserta [tiketId => [nama, ...]]
     *
     * @return string kode booking
     */
    public function buat(int $userId, int $acaraId, array $jumlah, array $pemesan, array $peserta, string $metode): string
    {
        $acara = db_connect()->table('acara')->where(['id' => $acaraId, 'status' => 'terbit'])
            ->where('selesai >=', date('Y-m-d H:i:s'))->get()->getRowArray();
        if (! $acara) {
            throw new DomainException('Acara tidak sedang membuka pemesanan.');
        }
        if (! isset(self::METODE[$metode])) {
            throw new DomainException('Pilih metode pembayaran.');
        }
        $baris = $this->susunPeserta($acaraId, $jumlah, $peserta);

        return $this->transaksi(function ($db) use ($userId, $acaraId, $baris, $pemesan, $metode) {
            // tulisan pertama dalam transaksi, jadi SQLite langsung mengunci untuk menulis
            $this->reservasi($db, $baris);
            $this->batasiPerAkun($db, $userId, $acaraId, $baris);

            $subtotal = array_sum(array_column($baris, 'harga'));
            $biaya    = $subtotal > 0 ? (int) pengaturan('biaya_layanan') : 0;
            $kode     = $this->kode('TKT', 8);
            $db->table('pesanan')->insert([
                'kode' => $kode, 'user_id' => $userId, 'acara_id' => $acaraId,
                'nama' => $pemesan['nama'], 'email' => $pemesan['email'], 'hp' => $pemesan['hp'],
                'jumlah_tiket' => count($baris), 'biaya_layanan' => $biaya, 'total' => $subtotal + $biaya,
                'metode' => $metode, 'no_bayar' => $this->nomorBayar($metode, $kode), 'status' => 'menunggu',
                'batas_bayar' => date('Y-m-d H:i:s', time() + 60 * (int) pengaturan('batas_bayar_menit')),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $id = $db->insertID();
            $db->table('e_tiket')->insertBatch(array_map(static fn ($b) => $b + ['pesanan_id' => $id], $baris));

            if ($subtotal === 0) {
                $this->tandaiLunas($db, $id, 'otomatis (gratis)');
            }

            return $kode;
        });
    }

    /** Validasi pilihan tiket, hasilnya satu baris per peserta. Harga selalu dari database. */
    private function susunPeserta(int $acaraId, array $jumlah, array $peserta): array
    {
        $jumlah = array_filter(array_map('intval', $jumlah), static fn ($q) => $q > 0);
        if (! $jumlah) {
            throw new DomainException('Pilih minimal satu tiket.');
        }
        $model = model('TiketModel');
        $tiket = $model->where('acara_id', $acaraId)->whereIn('id', array_keys($jumlah))->findAll();
        if (count($tiket) !== count($jumlah)) {
            throw new DomainException('Tiket tidak ditemukan.');
        }
        $baris = [];

        foreach ($tiket as $t) {
            $qty    = $jumlah[$t['id']];
            $status = $model->statusJual($t);
            if ($status !== 'dijual') {
                throw new DomainException("Tiket {$t['nama']}: {$status}.");
            }
            if ($qty > $t['maks']) {
                throw new DomainException("Tiket {$t['nama']} maksimal {$t['maks']} per pesanan.");
            }

            for ($i = 0; $i < $qty; $i++) {
                $nama = $peserta[$t['id']][$i] ?? '';
                $nama = is_string($nama) ? trim($nama) : '';
                if ($nama === '' || mb_strlen($nama) > 100) {
                    throw new DomainException('Isi nama setiap peserta (maksimal 100 karakter).');
                }
                $baris[] = ['tiket_id' => $t['id'], 'nama_tiket' => $t['nama'], 'harga' => (int) $t['harga'], 'peserta' => $nama];
            }
        }

        return $baris;
    }

    private function reservasi($db, array $baris): void
    {
        foreach (array_count_values(array_column($baris, 'tiket_id')) as $id => $qty) {
            $db->query(
                'UPDATE tiket SET dipesan = dipesan + ? WHERE id = ? AND aktif = 1 AND kuota - dipesan - terjual >= ?',
                [$qty, $id, $qty],
            );
            if ($db->affectedRows() !== 1) {
                throw new DomainException('Sisa tiket tidak mencukupi.');
            }
        }
    }

    /** Satu pesanan belum dibayar per acara, dan tiket gratis dibatasi per akun (bukan hanya per pesanan). */
    private function batasiPerAkun($db, int $userId, int $acaraId, array $baris): void
    {
        if ($db->table('pesanan')->where(['user_id' => $userId, 'acara_id' => $acaraId, 'status' => 'menunggu'])->countAllResults()) {
            throw new DomainException('Selesaikan dulu pembayaran pesanan Anda sebelumnya untuk acara ini.');
        }
        $gratis = array_filter($baris, static fn ($b) => $b['harga'] === 0);

        foreach (array_count_values(array_column($gratis, 'tiket_id')) as $tiketId => $qty) {
            $punya = $db->table('e_tiket e')->join('pesanan p', 'p.id = e.pesanan_id')
                ->where(['p.user_id' => $userId, 'p.status' => 'lunas', 'e.tiket_id' => $tiketId])->countAllResults();
            $maks = (int) $db->table('tiket')->where('id', $tiketId)->get()->getRow('maks');
            if ($punya + $qty > $maks) {
                throw new DomainException("Tiket gratis dibatasi {$maks} per akun.");
            }
        }
    }

    /** Pembayaran yang masuk terlambat: tahan stok lagi lalu lunasi. Hanya untuk verifikasi manual admin. */
    public function pulihkan(int $id, string $verifikasi): bool
    {
        return $this->transaksi(function ($db) use ($id, $verifikasi) {
            $db->table('pesanan')->where(['id' => $id, 'status' => 'kedaluwarsa'])->update(['status' => 'menunggu']);
            if ($db->affectedRows() !== 1) {
                return false;
            }
            $this->reservasi($db, $db->table('e_tiket')->where('pesanan_id', $id)->get()->getResultArray());
            if (! $this->tandaiLunas($db, $id, $verifikasi)) {
                throw new DomainException('Acara sudah diarsipkan.');
            }

            return true;
        });
    }

    /** Pesanan yang lewat batas bayar melepas kuotanya. */
    public function kedaluwarsakan(): void
    {
        $lewat = db_connect()->table('pesanan')->select('id')->where('status', 'menunggu')
            ->where('batas_bayar <', date('Y-m-d H:i:s'))->get()->getResultArray();

        foreach ($lewat as $p) {
            $this->transaksi(function ($db) use ($p) {
                $db->table('pesanan')->where(['id' => $p['id'], 'status' => 'menunggu'])->update(['status' => 'kedaluwarsa']);
                if ($db->affectedRows() !== 1) {
                    return;
                }

                foreach ($this->hitungTiket($db, $p['id']) as $t) {
                    $db->query('UPDATE tiket SET dipesan = dipesan - ? WHERE id = ?', [$t['qty'], $t['tiket_id']]);
                }
            });
        }
    }

    /** Dipakai webhook dan verifikasi manual. false bila pesanan tidak sedang menunggu. */
    public function lunasi(int $id, string $verifikasi): bool
    {
        $this->kedaluwarsakan();

        return $this->transaksi(fn ($db) => $this->tandaiLunas($db, $id, $verifikasi));
    }

    /** Satu-satunya tempat pelunasan: pindahkan stok dan terbitkan e-ticket. */
    private function tandaiLunas($db, int $id, string $verifikasi): bool
    {
        $db->table('pesanan')->where(['id' => $id, 'status' => 'menunggu'])
            ->where("acara_id IN (SELECT id FROM acara WHERE status <> 'arsip')", null, false)
            ->update(['status' => 'lunas', 'dibayar_at' => date('Y-m-d H:i:s'), 'verifikasi' => $verifikasi]);
        if ($db->affectedRows() !== 1) {
            return false;
        }

        foreach ($this->hitungTiket($db, $id) as $t) {
            $db->query('UPDATE tiket SET dipesan = dipesan - ?, terjual = terjual + ? WHERE id = ?', [$t['qty'], $t['qty'], $t['tiket_id']]);
        }

        foreach ($db->table('e_tiket')->where('pesanan_id', $id)->get()->getResultArray() as $e) {
            $db->table('e_tiket')->where('id', $e['id'])->update(['kode' => $this->kode('ETK', 16), 'status' => 'valid']);
        }

        return true;
    }

    public static function signature(string $body): string
    {
        return hash_hmac('sha256', $body, (string) env('payment.serverKey'));
    }

    /** @return array{0:int,1:string} kode HTTP dan hasil */
    public function terimaCallback(string $body, string $signature): array
    {
        // tanpa serverKey semua callback ditolak
        $sah   = (string) env('payment.serverKey') !== '' && hash_equals(self::signature($body), $signature);
        $hasil = $sah ? $this->prosesCallback(json_decode($body, true)) : [401, 'invalid_signature'];

        db_connect()->table('log_pembayaran')->insert([
            'payload' => mb_strcut($body, 0, 2000), 'sah' => (int) $sah, 'hasil' => $hasil[1], 'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $hasil;
    }

    private function prosesCallback($data): array
    {
        if (! is_array($data) || ! is_string($data['kode'] ?? null) || ! is_int($data['jumlah'] ?? null)) {
            return [400, 'bad_payload'];
        }
        $this->kedaluwarsakan();
        $p = model('PesananModel')->where('kode', $data['kode'])->first();

        return match (true) {
            $p === null                           => [404, 'unknown_order'],
            ($data['status'] ?? '') !== 'paid'    => [200, 'ignored'],
            (int) $p['total'] !== $data['jumlah'] => [422, 'amount_mismatch'],
            $p['status'] === 'lunas'              => [200, 'duplicate'],
            default                               => $this->lunasi((int) $p['id'], 'webhook') ? [200, 'paid'] : [409, 'not_payable'],
        };
    }

    private function hitungTiket($db, int|string $pesananId): array
    {
        return $db->table('e_tiket')->select('tiket_id, COUNT(*) AS qty')->where('pesanan_id', $pesananId)->groupBy('tiket_id')->get()->getResultArray();
    }

    private function nomorBayar(string $metode, string $kode): string
    {
        return $metode === 'qris' ? "QRIS-SANDBOX|{$kode}" : self::PREFIX_VA[$metode] . random_int(1_000_000_000, 9_999_999_999);
    }

    /** Kode acak tanpa karakter yang mirip (O/0, I/1). 16 karakter = 80 bit. */
    private function kode(string $awalan, int $panjang): string
    {
        $abjad = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $acak  = '';

        for ($i = 0; $i < $panjang; $i++) {
            $acak .= $abjad[random_int(0, 31)];
        }

        return $awalan . '-' . implode('-', str_split($acak, 4));
    }

    private function transaksi(callable $kerja)
    {
        $db = db_connect();
        $db->transBegin();

        try {
            $hasil = $kerja($db);
            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi database gagal.');
            }
            $db->transCommit();

            return $hasil;
        } catch (Throwable $e) {
            $db->transRollback();

            throw $e;
        }
    }
}
