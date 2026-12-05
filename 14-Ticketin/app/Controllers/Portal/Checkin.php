<?php

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Libraries\Checkin as Pemindai;

class Checkin extends BaseController
{
    public function index()
    {
        $q = db_connect()->table('acara')->where('status', 'terbit')->orderBy('mulai');

        return view('portal/checkin_pilih', ['acara' => dalam_lingkup($q, 'id', lingkup())->get()->getResultArray()]);
    }

    public function halaman(int $acaraId)
    {
        return view('portal/checkin', [
            'acara'   => acara_saya($acaraId),
            'rekap'   => (new Pemindai())->rekap($acaraId),
            'riwayat' => db_connect()->table('check_in')->where('acara_id', $acaraId)->orderBy('id', 'DESC')->limit(10)->get()->getResultArray(),
        ]);
    }

    public function pindai(int $acaraId)
    {
        acara_saya($acaraId);
        $hasil = (new Pemindai())->pindai($acaraId, (string) $this->request->getPost('kode'), (int) user('id'));

        // token CSRF berganti tiap request, kirim yang baru untuk pemindaian berikutnya
        return $this->response->setJSON($hasil + ['csrf' => csrf_hash()]);
    }
}
