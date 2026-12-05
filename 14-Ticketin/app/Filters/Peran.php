<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Peran implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! user()) {
            if ($request->is('get')) {
                session()->set('tujuan', (string) current_url(true));
            }

            return redirect()->to('/masuk')->with('galat', 'Silakan masuk dulu.');
        }
        // role salah dijawab 404 agar halaman manajemen tidak ketahuan keberadaannya
        if ($arguments && ! in_array(user('role'), $arguments, true)) {
            tidak_ada();
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
