<?php

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Libraries\Laporan;

/** Daftar pesanan, peserta, dan laporan; semuanya dibatasi lingkup acara. */
class Data extends BaseController
{
    private const BATAS_PDF = 1000;

    public function pesanan()
    {
        $model = model('PesananModel');
        $q     = dalam_lingkup($model->select('kode, pesanan.nama, acara.judul AS acara, jumlah_tiket, total, pesanan.status, created_at AS dipesan')
            ->join('acara', 'acara.id = pesanan.acara_id'), 'acara_id', lingkup());
        if ($cari = (string) $this->request->getGet('q')) {
            $q->groupStart()->like('kode', $cari)->orLike('pesanan.nama', $cari)->orLike('acara.judul', $cari)->groupEnd();
        }

        return view('portal/tabel', ['judul' => 'Pesanan', 'baris' => $q->orderBy('pesanan.id', 'DESC')->paginate(20), 'pager' => $model->pager->only(['q'])]);
    }

    public function peserta()
    {
        $model = model('PesananModel');
        $q     = dalam_lingkup($model->select('e.kode AS e_ticket, e.peserta, e.nama_tiket AS kategori, acara.judul AS acara, pesanan.kode AS pesanan, e.status, e.dipakai_at AS check_in')
            ->join('e_tiket e', 'e.pesanan_id = pesanan.id')->join('acara', 'acara.id = pesanan.acara_id')
            ->where('pesanan.status', 'lunas'), 'acara_id', lingkup());
        if ($cari = (string) $this->request->getGet('q')) {
            $q->groupStart()->like('e.kode', $cari)->orLike('e.peserta', $cari)->orLike('acara.judul', $cari)->groupEnd();
        }

        return view('portal/tabel', ['judul' => 'E-Ticket dan Peserta', 'baris' => $q->orderBy('e.id', 'DESC')->paginate(20), 'pager' => $model->pager->only(['q'])]);
    }

    public function laporan()
    {
        $get    = array_filter($this->request->getGet(), 'is_string');
        $jenis  = $get['jenis'] ?? 'pendapatan';
        $filter = ['acara' => $get['acara'] ?? ''];

        foreach (['dari', 'sampai'] as $k) {
            $filter[$k] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $get[$k] ?? '') ? $get[$k] : '';
        }
        $lib     = new Laporan();
        $laporan = $lib->susun($jenis, $filter, lingkup());
        $nama    = "laporan-{$jenis}-" . date('Ymd');

        return match ($get['format'] ?? '') {
            'csv'   => $this->response->download("{$nama}.csv", $lib->csv($laporan))->setContentType('text/csv'),
            // shortcut: PDF dibatasi agar Dompdf tidak kehabisan memori, data lengkap ada di CSV
            'pdf'   => unduh_pdf('pdf/laporan', ['baris' => array_slice($laporan['baris'], 0, self::BATAS_PDF)] + $laporan + ['filter' => $filter], "{$nama}.pdf", 'landscape'),
            default => view('portal/laporan', $laporan + ['jenis' => $jenis, 'filter' => $filter, 'acara' => pilihan_acara()]),
        };
    }
}
