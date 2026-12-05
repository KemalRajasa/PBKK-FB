<?php

namespace App\Controllers;

use App\Libraries\Pemesanan;
use DomainException;

class Pelanggan extends BaseController
{
    public function checkout(int $acaraId)
    {
        $acara  = model('AcaraModel')->where('status', 'terbit')->find($acaraId) ?? tidak_ada();
        $input  = $this->request->getGet('jumlah') ?? old('jumlah');
        $jumlah = array_filter(array_map('intval', (array) $input), static fn ($q) => $q > 0 && $q <= 100);
        $tiket  = $jumlah ? model('TiketModel')->where('acara_id', $acaraId)->whereIn('id', array_keys($jumlah))->findAll() : [];
        if (! $tiket) {
            return redirect()->to("acara/{$acaraId}")->with('galat', 'Pilih minimal satu tiket.');
        }
        $subtotal = array_sum(array_map(static fn ($t) => $t['harga'] * $jumlah[$t['id']], $tiket));

        return view('pelanggan/checkout', [
            'acara'  => $acara,
            'tiket'  => $tiket,
            'jumlah' => $jumlah,
            'biaya'  => $subtotal > 0 ? (int) pengaturan('biaya_layanan') : 0,
            'total'  => $subtotal,
        ]);
    }

    public function pesan(int $acaraId)
    {
        $jumlah = (array) $this->request->getPost('jumlah');
        $kembali = site_url("acara/{$acaraId}/pesan") . '?' . http_build_query(['jumlah' => $jumlah]);

        if (! $this->validate([
            'nama'  => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[150]',
            'hp'    => 'required|regex_match[/^[0-9+]{8,16}$/]',
        ])) {
            return redirect()->to($kembali)->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $kode = (new Pemesanan())->buat(
                (int) user('id'),
                $acaraId,
                $jumlah,
                $this->validator->getValidated(),
                (array) $this->request->getPost('peserta'),
                (string) $this->request->getPost('metode'),
            );
        } catch (DomainException $e) {
            return redirect()->to($kembali)->withInput()->with('galat', $e->getMessage());
        }

        return redirect()->to("pesanan/{$kode}")->with('sukses', 'Pesanan dibuat.');
    }

    public function pesananSaya()
    {
        $model = model('PesananModel');

        return view('pelanggan/pesanan_list', [
            'pesanan' => $model->denganAcara()->where('user_id', user('id'))->orderBy('pesanan.id', 'DESC')->paginate(15),
            'pager'   => $model->pager,
        ]);
    }

    public function pesanan(string $kode)
    {
        $p = $this->milikSaya($kode);

        return view('pelanggan/pesanan', ['p' => $p, 'peserta' => $this->peserta($p['id']), 'sandbox' => $this->sandbox()]);
    }

    /** Simulasi gateway: membuat callback bertanda tangan, jalurnya sama dengan webhook asli. */
    public function bayar(string $kode)
    {
        $p = $this->milikSaya($kode);
        if (! $this->sandbox()) {
            tidak_ada();
        }
        $body = json_encode(['kode' => $p['kode'], 'status' => 'paid', 'jumlah' => (int) $p['total']]);
        [, $hasil] = (new Pemesanan())->terimaCallback($body, Pemesanan::signature($body));

        return redirect()->to("pesanan/{$kode}")->with(
            $hasil === 'paid' ? 'sukses' : 'galat',
            $hasil === 'paid' ? 'Pembayaran berhasil, e-ticket sudah terbit.' : "Pembayaran ditolak ({$hasil}).",
        );
    }

    public function bukti(string $kode)
    {
        $p = $this->milikSaya($kode);
        if ($p['status'] !== 'lunas') {
            tidak_ada();
        }

        return unduh_pdf('pdf/bukti', ['p' => $p, 'peserta' => $this->peserta($p['id'])], "bukti-{$kode}.pdf");
    }

    public function tiketSaya()
    {
        return view('pelanggan/tiket_list', ['tiket' => $this->queryTiket()->orderBy('a.mulai', 'DESC')->get()->getResultArray()]);
    }

    public function tiket(string $kode)
    {
        return view('pelanggan/tiket', ['t' => $this->tiketMilikSaya($kode)]);
    }

    public function tiketPdf(string $kode)
    {
        return unduh_pdf('pdf/eticket', ['t' => $this->tiketMilikSaya($kode)], "eticket-{$kode}.pdf");
    }

    private function milikSaya(string $kode): array
    {
        return model('PesananModel')->denganAcara()->where(['kode' => $kode, 'user_id' => user('id')])->first() ?? tidak_ada();
    }

    private function peserta(int|string $pesananId): array
    {
        return db_connect()->table('e_tiket')->where('pesanan_id', $pesananId)->orderBy('id')->get()->getResultArray();
    }

    private function queryTiket()
    {
        return db_connect()->table('e_tiket e')->select('e.*, a.judul, a.mulai, a.lokasi, a.kota, p.kode AS kode_pesanan')
            ->join('pesanan p', 'p.id = e.pesanan_id')->join('acara a', 'a.id = p.acara_id')
            ->where(['p.user_id' => user('id'), 'p.status' => 'lunas']);
    }

    private function tiketMilikSaya(string $kode): array
    {
        return $this->queryTiket()->where('e.kode', $kode)->get()->getRowArray() ?? tidak_ada();
    }

    private function sandbox(): bool
    {
        return filter_var(env('payment.sandbox', false), FILTER_VALIDATE_BOOL);
    }
}
