<?php

namespace App\Controllers;

class Katalog extends BaseController
{
    public function index()
    {
        // buang parameter berbentuk array agar tidak masuk ke query
        $filter = array_filter($this->request->getGet(), 'is_string');
        $acara  = model('AcaraModel');

        return view('publik/katalog', [
            'filter'   => $filter,
            'acara'    => $acara->katalog($filter)->paginate(9),
            'pager'    => $acara->pager->only(['q', 'kategori', 'kota', 'waktu', 'maks', 'gratis', 'urut']),
            'kategori' => model('KategoriModel')->orderBy('nama')->findAll(),
            'kota'     => array_column(db_connect()->table('acara')->select('kota')->distinct()->where('status', 'terbit')->orderBy('kota')->get()->getResultArray(), 'kota'),
        ]);
    }

    public function detail(int $id)
    {
        $acara = model('AcaraModel')->select('acara.*, kategori.nama AS kategori, users.nama AS penyelenggara')
            ->join('kategori', 'kategori.id = acara.kategori_id')->join('users', 'users.id = acara.penyelenggara_id')
            ->where('status', 'terbit')->find($id) ?? tidak_ada();

        return view('publik/detail', [
            'acara'   => $acara,
            'selesai' => $acara['selesai'] < date('Y-m-d H:i:s'),
            'tiket'   => model('TiketModel')->where('acara_id', $id)->orderBy('harga')->findAll(),
        ]);
    }
}
