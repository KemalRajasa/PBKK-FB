<?php

use App\Libraries\Checkin;
use App\Libraries\Laporan;
use App\Libraries\Pemesanan;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class TicketinTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;
    protected $seed      = 'App\Database\Seeds\TicketinSeeder';

    private const PEMESAN = ['nama' => 'Uji', 'email' => 'uji@mail.test', 'hp' => '081200000000'];

    protected function setUp(): void
    {
        parent::setUp();
        helper('app');
        service('cache')->clean();
        putenv('payment.serverKey=kunci-uji');
        $_ENV['payment.serverKey'] = $_SERVER['payment.serverKey'] = 'kunci-uji';
    }

    protected function tearDown(): void
    {
        service('request')->pengguna = null;
        parent::tearDown();
    }

    private function id(string $role): int
    {
        return (int) $this->db->table('users')->where('role', $role)->get()->getRow('id');
    }

    private function pelangganBaru(): int
    {
        $this->db->table('users')->insert(['nama' => 'Baru', 'email' => bin2hex(random_bytes(6)) . '@mail.test', 'role' => 'pelanggan', 'password_hash' => 'x', 'aktif' => 1]);

        return (int) $this->db->insertID();
    }

    private function sesi(int $id): array
    {
        return ['user_id' => $id, 'sidik' => UserModel::sidik($this->baris('users', ['id' => $id]))];
    }

    private function baris(string $tabel, array $where): array
    {
        return $this->db->table($tabel)->where($where)->get()->getRowArray();
    }

    private function pesan(int $qty = 1, int $tiketId = 1): array
    {
        $kode = (new Pemesanan())->buat($this->pelangganBaru(), 1, [$tiketId => $qty], self::PEMESAN, [$tiketId => array_fill(0, $qty, 'Peserta')], 'va_bni');

        return $this->baris('pesanan', ['kode' => $kode]);
    }

    private function kirimCallback(array $p, ?int $jumlah = null, ?string $signature = null): array
    {
        $body = json_encode(['kode' => $p['kode'], 'status' => 'paid', 'jumlah' => $jumlah ?? (int) $p['total']]);

        return (new Pemesanan())->terimaCallback($body, $signature ?? Pemesanan::signature($body));
    }

    public function testPesananMenahanKuotaDanMenambahBiayaLayanan(): void
    {
        $sebelum = $this->baris('tiket', ['id' => 1])['dipesan'];
        $p       = $this->pesan(2);

        $this->assertSame(75000, (int) $p['total']);
        $this->assertSame($sebelum + 2, (int) $this->baris('tiket', ['id' => 1])['dipesan']);
    }

    public function testTidakBisaMelebihiSisaStok(): void
    {
        $this->db->table('tiket')->where('id', 1)->update(['kuota' => 5]); // seeder sudah memakai 4

        $this->pesan(1);
        $this->expectException(DomainException::class);
        $this->pesan(1);
    }

    public function testTidakBisaMelebihiMaksimalPerPesanan(): void
    {
        $this->expectException(DomainException::class);
        $this->pesan(5);
    }

    public function testPesananKedaluwarsaMelepasKuota(): void
    {
        $sebelum = $this->baris('tiket', ['id' => 1])['dipesan'];
        $p       = $this->pesan(2);
        $this->db->table('pesanan')->where('id', $p['id'])->update(['batas_bayar' => '2000-01-01 00:00:00']);

        $this->assertSame([409, 'not_payable'], $this->kirimCallback($p));
        $this->assertSame('kedaluwarsa', $this->baris('pesanan', ['id' => $p['id']])['status']);
        $this->assertSame((int) $sebelum, (int) $this->baris('tiket', ['id' => 1])['dipesan']);
    }

    public function testWebhookMemeriksaSignatureDanJumlahLaluIdempoten(): void
    {
        $p = $this->pesan(2);

        $this->assertSame(401, $this->kirimCallback($p, null, 'palsu')[0]);
        $this->assertSame(422, $this->kirimCallback($p, 1000)[0]);
        $this->assertSame([200, 'paid'], $this->kirimCallback($p));
        $this->assertSame([200, 'duplicate'], $this->kirimCallback($p));
        $this->assertSame(2, $this->db->table('e_tiket')->where(['pesanan_id' => $p['id'], 'status' => 'valid'])->countAllResults());
        $this->assertSame(4, (int) $this->baris('tiket', ['id' => 1])['terjual']);
    }

    public function testTiketGratisLangsungLunas(): void
    {
        $kode = (new Pemesanan())->buat($this->id('pelanggan'), 3, [5 => 1], self::PEMESAN, [5 => ['A']], 'qris');

        $this->assertSame('lunas', $this->baris('pesanan', ['kode' => $kode])['status']);
    }

    public function testSatuAkunTidakBisaMemborong(): void
    {
        $layanan = new Pemesanan();
        $user    = $this->pelangganBaru();
        $pesan   = static fn (int $acara, int $tiket, int $qty) => $layanan->buat($user, $acara, [$tiket => $qty], self::PEMESAN, [$tiket => array_fill(0, $qty, 'A')], 'qris');

        $pesan(1, 1, 1);
        $pesan(3, 5, 4); // gratis, sampai batas
        foreach ([[1, 1, 1], [3, 5, 1]] as $ulang) {
            try {
                $pesan(...$ulang);
                $this->fail('pesanan berulang diterima');
            } catch (DomainException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testPembayaranTerlambatDanAcaraDiarsipkan(): void
    {
        $layanan = new Pemesanan();
        $p       = $this->pesan(1);
        $this->db->table('pesanan')->where('id', $p['id'])->update(['batas_bayar' => '2000-01-01 00:00:00']);

        $this->assertFalse($layanan->lunasi((int) $p['id'], 'manual'));
        $this->assertTrue($layanan->pulihkan((int) $p['id'], 'manual'));
        $this->assertSame('lunas', $this->baris('pesanan', ['id' => $p['id']])['status']);

        $lain = $this->pesan(1);
        $this->db->table('acara')->where('id', 1)->update(['status' => 'arsip']);
        $this->assertSame([409, 'not_payable'], $this->kirimCallback($lain));
    }

    public function testSesiLamaMatiSetelahSandiDiganti(): void
    {
        $sesi = $this->sesi($this->id('pelanggan'));
        $this->db->table('users')->where('id', $sesi['user_id'])->update(['password_hash' => 'baru']);

        $this->withSession($sesi)->get('profil')->assertRedirect();
    }

    public function testTiketHanyaBisaDipakaiSekali(): void
    {
        $e       = $this->baris('e_tiket', ['status' => 'valid']);
        $petugas = $this->id('petugas');
        $cek     = new Checkin();

        $this->assertSame('acara_lain', $cek->pindai(2, $e['kode'], $petugas)['hasil']);
        $this->assertSame('berhasil', $cek->pindai(1, strtolower($e['kode']), $petugas)['hasil']);
        $this->assertSame('sudah_dipakai', $cek->pindai(1, $e['kode'], $petugas)['hasil']);
        $this->assertSame('tidak_valid', $cek->pindai(1, 'ETK-PALSU', $petugas)['hasil']);
    }

    public function testLaporanDanCsvAmanDariRumus(): void
    {
        $this->db->table('acara')->where('id', 1)->update(['judul' => '=CMD()']);
        $lib = new Laporan();

        foreach (array_keys(Laporan::JENIS) as $jenis) {
            $this->assertNotEmpty($lib->susun($jenis, [], null)['baris'], $jenis);
            $this->assertEmpty($lib->susun($jenis, [], [])['baris'], "{$jenis} di luar lingkup");
        }
        $this->assertStringContainsString("'=CMD()", $lib->csv($lib->susun('pendapatan', [], null)));
    }

    public function testHalamanPublikDanFilterKatalog(): void
    {
        $this->get('/')->assertSee('Workshop Laravel');
        $this->call('GET', '/', ['gratis' => '1', 'urut' => 'termurah', 'maks' => '1000', 'q' => 'Pameran'])->assertSee('Pameran Karya');
        $this->call('GET', '/', ['gratis' => '1'])->assertDontSee('Malam Musik');
        $this->get('acara/1')->assertOK();
    }

    public function testSemuaHalamanTerbukaUntukRoleYangBerhak(): void
    {
        $kodePesanan = $this->baris('pesanan', ['status' => 'menunggu'])['kode'];
        $tiket       = $this->baris('e_tiket', ['status' => 'valid'])['kode'];
        $halaman     = [
            'pelanggan' => ['acara/1/pesan?jumlah[1]=1', 'pesanan', "pesanan/{$kodePesanan}", 'tiket', "tiket/{$tiket}", 'profil'],
            'admin'     => ['portal', 'portal/acara', 'portal/acara/1', 'portal/acara/baru', 'portal/acara/1/tiket', 'portal/acara/1/tiket/1', 'portal/pesanan', 'portal/peserta', 'portal/laporan', 'portal/kategori', 'portal/pengguna', 'portal/pengguna/3', 'portal/pembayaran', 'portal/pengaturan', 'portal/log', 'portal/checkin', 'portal/checkin/1'],
            'penyelenggara' => ['portal', 'portal/acara', 'portal/pesanan', 'portal/peserta', 'portal/laporan'],
            'petugas'       => ['portal', 'portal/checkin', 'portal/checkin/1'],
        ];

        foreach ($halaman as $role => $daftar) {
            foreach ($daftar as $url) {
                [$path, $query] = explode('?', $url . '?', 3);
                parse_str($query, $param);
                $this->withSession($this->sesi($this->id($role)))->call('GET', $path, $param)->assertStatus(200);
            }
        }
    }

    public function testPdfBisaDibuat(): void
    {
        $tiket = $this->baris('e_tiket', ['status' => 'valid'])['kode'];
        $kode  = $this->baris('pesanan', ['status' => 'lunas'])['kode'];
        $sesi  = $this->sesi($this->id('pelanggan'));

        $this->withSession($sesi)->get("tiket/{$tiket}/pdf")->assertStatus(200);
        $this->withSession($sesi)->get("pesanan/{$kode}/bukti")->assertStatus(200);
        $this->withSession($this->sesi($this->id('admin')))->call('GET', 'portal/laporan', ['format' => 'pdf'])->assertStatus(200);
    }

    public function testRoleSalahDanAcaraDiLuarTugasDijawab404(): void
    {
        foreach ([['pelanggan', 'portal'], ['penyelenggara', 'portal/pengguna'], ['petugas', 'portal/acara'], ['petugas', 'portal/checkin/2']] as [$role, $url]) {
            try {
                $this->withSession($this->sesi($this->id($role)))->get($url);
                $this->fail("{$role} bisa membuka {$url}");
            } catch (PageNotFoundException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testPesananOrangLainTidakBisaDibuka(): void
    {
        $lain = $this->pelangganBaru();
        $kode = $this->baris('pesanan', ['status' => 'lunas'])['kode'];

        $this->expectException(PageNotFoundException::class);
        $this->withSession($this->sesi($lain))->get("pesanan/{$kode}");
    }
}
