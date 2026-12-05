<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Katalog::index');
$routes->get('acara/(:num)', 'Katalog::detail/$1');
$routes->post('webhook/pembayaran', 'Webhook::pembayaran');

$routes->get('masuk', 'Auth::masuk');
$routes->post('masuk', 'Auth::prosesMasuk');
$routes->get('daftar', 'Auth::daftar');
$routes->post('daftar', 'Auth::prosesDaftar');
$routes->post('keluar', 'Auth::keluar');
$routes->get('lupa', 'Auth::lupa');
$routes->post('lupa', 'Auth::kirimReset');
$routes->get('reset/(:segment)', 'Auth::reset/$1');
$routes->post('reset/(:segment)', 'Auth::simpanReset/$1');

$routes->group('', ['filter' => 'peran'], static function ($routes) {
    $routes->get('profil', 'Auth::profil');
    $routes->post('profil', 'Auth::simpanProfil');
});

$routes->group('', ['filter' => 'peran:pelanggan'], static function ($routes) {
    $routes->get('acara/(:num)/pesan', 'Pelanggan::checkout/$1');
    $routes->post('acara/(:num)/pesan', 'Pelanggan::pesan/$1');
    $routes->get('pesanan', 'Pelanggan::pesananSaya');
    $routes->get('pesanan/(:segment)', 'Pelanggan::pesanan/$1');
    $routes->post('pesanan/(:segment)/bayar', 'Pelanggan::bayar/$1');
    $routes->get('pesanan/(:segment)/bukti', 'Pelanggan::bukti/$1');
    $routes->get('tiket', 'Pelanggan::tiketSaya');
    $routes->get('tiket/(:segment)', 'Pelanggan::tiket/$1');
    $routes->get('tiket/(:segment)/pdf', 'Pelanggan::tiketPdf/$1');
});

$routes->group('portal', ['namespace' => 'App\Controllers\Portal'], static function ($routes) {
    $routes->get('/', 'Dashboard::index', ['filter' => 'peran:admin,penyelenggara,petugas']);

    $routes->group('checkin', ['filter' => 'peran:admin,petugas'], static function ($routes) {
        $routes->get('/', 'Checkin::index');
        $routes->get('(:num)', 'Checkin::halaman/$1');
        $routes->post('(:num)', 'Checkin::pindai/$1');
    });

    $routes->group('', ['filter' => 'peran:admin,penyelenggara'], static function ($routes) {
        $routes->get('acara', 'Acara::index');
        $routes->get('acara/baru', 'Acara::form');
        $routes->post('acara/baru', 'Acara::simpan');
        $routes->get('acara/(:num)', 'Acara::form/$1');
        $routes->post('acara/(:num)', 'Acara::simpan/$1');
        $routes->post('acara/(:num)/status', 'Acara::status/$1');
        $routes->post('acara/(:num)/hapus', 'Acara::hapus/$1');
        $routes->get('acara/(:num)/tiket', 'Tiket::index/$1');
        $routes->get('acara/(:num)/tiket/(:num)', 'Tiket::index/$1/$2');
        $routes->post('acara/(:num)/tiket', 'Tiket::simpan/$1');
        $routes->post('acara/(:num)/tiket/(:num)', 'Tiket::simpan/$1/$2');
        $routes->post('acara/(:num)/tiket/(:num)/jual', 'Tiket::jual/$1/$2');
        $routes->get('pesanan', 'Data::pesanan');
        $routes->get('peserta', 'Data::peserta');
        $routes->get('laporan', 'Data::laporan');
    });

    $routes->group('', ['filter' => 'peran:admin'], static function ($routes) {
        $routes->get('kategori', 'Admin::kategori');
        $routes->post('kategori', 'Admin::simpanKategori');
        $routes->post('kategori/(:num)', 'Admin::simpanKategori/$1');
        $routes->post('kategori/(:num)/hapus', 'Admin::hapusKategori/$1');
        $routes->get('pengguna', 'Pengguna::index');
        $routes->get('pengguna/baru', 'Pengguna::form');
        $routes->post('pengguna/baru', 'Pengguna::simpan');
        $routes->get('pengguna/(:num)', 'Pengguna::form/$1');
        $routes->post('pengguna/(:num)', 'Pengguna::simpan/$1');
        $routes->get('pembayaran', 'Admin::pembayaran');
        $routes->post('pembayaran/(:num)/verifikasi', 'Admin::verifikasi/$1');
        $routes->get('pengaturan', 'Admin::pengaturan');
        $routes->post('pengaturan', 'Admin::simpanPengaturan');
        $routes->get('log', 'Admin::log');
    });
});
