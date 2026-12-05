<?php

namespace App\Filters;

use App\Libraries\Pemesanan;
use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Baca ulang akun dari database tiap request, agar penonaktifan dan perubahan role langsung berlaku. */
class Identitas implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // shortcut: kedaluwarsa dicek per request; pakai cron kalau trafik sudah besar
        (new Pemesanan())->kedaluwarsakan();

        $u = null;
        if ($id = session('user_id')) {
            $u = model('UserModel')->where('aktif', 1)->find($id);
            if ($u === null || UserModel::sidik($u) !== session('sidik')) {
                $u = null;
                session()->remove(['user_id', 'sidik']);
            }
        }
        service('request')->pengguna = $u;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
