<?php

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Libraries\Checkin;

class Dashboard extends BaseController
{
    private const HARI_GRAFIK = 14;

    public function index()
    {
        $ids = lingkup();
        if (user('role') === 'petugas') {
            $acara = dalam_lingkup(db_connect()->table('acara')->orderBy('mulai'), 'id', $ids)->get()->getResultArray();
            $acara = array_map(static fn ($a) => $a + (new Checkin())->rekap((int) $a['id']), $acara);

            return view('portal/dashboard_petugas', ['acara' => $acara]);
        }

        return view('portal/dashboard', [
            'statistik' => $this->statistik($ids),
            'harian'    => $this->pendapatanHarian($ids),
            'kategori'  => $this->lunas($ids)->select('k.nama, SUM(p.jumlah_tiket) AS n')->join('acara a', 'a.id = p.acara_id')->join('kategori k', 'k.id = a.kategori_id')->groupBy('k.id, k.nama')->get()->getResultArray(),
            'laris'     => $this->lunas($ids)->select('a.judul, SUM(p.jumlah_tiket) AS n, SUM(p.total) AS total')->join('acara a', 'a.id = p.acara_id')->groupBy('a.id, a.judul')->orderBy('n', 'DESC')->limit(5)->get()->getResultArray(),
            'terbaru'   => dalam_lingkup(model('PesananModel')->denganAcara(), 'acara_id', $ids)->orderBy('pesanan.id', 'DESC')->findAll(6),
        ]);
    }

    private function lunas(?array $ids)
    {
        return dalam_lingkup(db_connect()->table('pesanan p')->where('p.status', 'lunas'), 'p.acara_id', $ids);
    }

    private function statistik(?array $ids): array
    {
        $db    = db_connect();
        $total = $this->lunas($ids)->select('COALESCE(SUM(p.total), 0) AS uang, COALESCE(SUM(p.jumlah_tiket), 0) AS tiket')->get()->getRowArray();
        $hasil = [
            'Pendapatan'       => 'Rp' . number_format((int) $total['uang'], 0, ',', '.'),
            'Tiket terjual'    => $total['tiket'],
            'Acara terbit'     => dalam_lingkup($db->table('acara')->where('status', 'terbit'), 'id', $ids)->countAllResults(),
            'Menunggu dibayar' => dalam_lingkup($db->table('pesanan')->where('status', 'menunggu'), 'acara_id', $ids)->countAllResults(),
        ];
        if (user('role') === 'admin') {
            $hasil['Menunggu review'] = $db->table('acara')->where('status', 'review')->countAllResults();
            $hasil['Pengguna aktif']  = $db->table('users')->where('aktif', 1)->countAllResults();
        }

        return $hasil;
    }

    /** [tanggal => pendapatan], hari tanpa penjualan tetap muncul sebagai 0. */
    private function pendapatanHarian(?array $ids): array
    {
        $hari = [];

        for ($i = self::HARI_GRAFIK - 1; $i >= 0; $i--) {
            $hari[date('Y-m-d', strtotime("-{$i} days"))] = 0;
        }
        $rows = $this->lunas($ids)->select('DATE(p.dibayar_at) AS tgl, SUM(p.total) AS total', false)
            ->where('p.dibayar_at >=', array_key_first($hari) . ' 00:00:00')->groupBy('tgl')->get()->getResultArray();

        return array_replace($hari, array_map('intval', array_column($rows, 'total', 'tgl')));
    }
}
