<?php

namespace App\Libraries;

/** Satu sumber data untuk tabel di halaman, CSV, dan PDF. */
class Laporan
{
    public const JENIS = ['pendapatan' => 'Pendapatan per Acara', 'kategori' => 'Penjualan per Kategori Tiket', 'transaksi' => 'Transaksi', 'kehadiran' => 'Kehadiran Peserta'];

    private const HADIR = "SUM(CASE WHEN e.status = 'terpakai' THEN 1 ELSE 0 END)";

    /**
     * @param array      $filter  ['acara' => , 'dari' => 'Y-m-d', 'sampai' => 'Y-m-d']
     * @param array|null $lingkup id acara yang boleh dilihat, null = semua
     */
    public function susun(string $jenis, array $filter, ?array $lingkup): array
    {
        $q = db_connect()->table('pesanan p')->join('acara a', 'a.id = p.acara_id')->where('p.status', 'lunas');
        dalam_lingkup($q, 'p.acara_id', $lingkup);

        if ($filter['acara'] ?? '') {
            $q->where('p.acara_id', (int) $filter['acara']);
        }
        if ($filter['dari'] ?? '') {
            $q->where('p.dibayar_at >=', $filter['dari'] . ' 00:00:00');
        }
        if ($filter['sampai'] ?? '') {
            $q->where('p.dibayar_at <=', $filter['sampai'] . ' 23:59:59');
        }

        [$kolom, $query] = match ($jenis) {
            'pendapatan' => [
                ['Acara', 'Pesanan', 'Tiket', 'Penjualan Tiket', 'Biaya Layanan', 'Total'],
                $q->select('a.judul, COUNT(*) AS n, SUM(p.jumlah_tiket) AS t, SUM(p.total - p.biaya_layanan) AS s, SUM(p.biaya_layanan) AS b, SUM(p.total) AS total')
                    ->groupBy('a.id, a.judul')->orderBy('total', 'DESC'),
            ],
            'kategori' => [
                ['Acara', 'Kategori Tiket', 'Terjual', 'Pendapatan'],
                $q->select('a.judul, e.nama_tiket, COUNT(*) AS n, SUM(e.harga) AS s')->join('e_tiket e', 'e.pesanan_id = p.id')
                    ->groupBy('a.id, a.judul, e.tiket_id, e.nama_tiket')->orderBy('a.judul'),
            ],
            'transaksi' => [
                ['Kode', 'Dibayar', 'Pemesan', 'Acara', 'Metode', 'Total'],
                $q->select('p.kode, p.dibayar_at, p.nama, a.judul, p.metode, p.total')->orderBy('p.dibayar_at', 'DESC'),
            ],
            'kehadiran' => [
                ['Acara', 'Tiket Terbit', 'Hadir', 'Belum Hadir', 'Persentase (%)'],
                $q->select('a.judul, COUNT(*) AS terbit, ' . self::HADIR . ' AS hadir, COUNT(*) - ' . self::HADIR . ' AS belum, ROUND(100.0 * ' . self::HADIR . ' / COUNT(*), 1) AS persen', false)
                    ->join('e_tiket e', 'e.pesanan_id = p.id')->groupBy('a.id, a.judul')->orderBy('a.judul'),
            ],
            default => tidak_ada(),
        };

        return ['judul' => self::JENIS[$jenis], 'kolom' => $kolom, 'baris' => array_map('array_values', $query->get()->getResultArray())];
    }

    public function csv(array $laporan): string
    {
        $f = fopen('php://temp', 'r+');

        foreach ([$laporan['kolom'], ...$laporan['baris']] as $baris) {
            // sel yang diawali = + - @ bisa dijalankan Excel sebagai rumus
            fputcsv($f, array_map(static fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v, $baris), ';', '"', '');
        }
        rewind($f);

        // BOM agar Excel membaca UTF-8
        return "\xEF\xBB\xBF" . stream_get_contents($f);
    }
}
