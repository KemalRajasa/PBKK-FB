<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    private const SANDI = 'required|min_length[8]|max_length[72]';

    public function masuk()
    {
        return view('auth/masuk');
    }

    public function prosesMasuk()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $sandi = (string) $this->request->getPost('sandi');
        $kunci = 'masuk_' . md5($this->request->getIPAddress() . '|' . $email);
        if (! service('throttler')->check($kunci, 5, MINUTE)) {
            return redirect()->to('masuk')->withInput()->with('galat', 'Terlalu banyak percobaan. Coba lagi sebentar.');
        }

        $u = model('UserModel')->where(['email' => $email, 'aktif' => 1])->first();
        if (! $u) {
            UserModel::hash($sandi); // samakan lama respons untuk email yang tidak terdaftar
        }
        if (! $u || ! password_verify($sandi, $u['password_hash'])) {
            return redirect()->to('masuk')->withInput()->with('galat', 'Email atau kata sandi salah.');
        }

        return $this->mulaiSesi($u);
    }

    public function daftar()
    {
        return view('auth/daftar');
    }

    public function prosesDaftar()
    {
        $input          = $this->request->getPost();
        $input['email'] = strtolower(trim((string) ($this->request->getPost('email'))));
        if (! $this->validateData($input, [
            'nama'   => 'required|max_length[100]',
            'email'  => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'sandi'  => self::SANDI,
            'ulangi' => 'required|matches[sandi]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $d     = $this->validator->getValidated();
        $model = model('UserModel');
        // role tidak pernah diambil dari form
        $id = $model->insert(['nama' => $d['nama'], 'email' => $d['email'], 'password_hash' => UserModel::hash($d['sandi']), 'role' => 'pelanggan', 'aktif' => 1]);

        return $this->mulaiSesi($model->find($id));
    }

    public function keluar()
    {
        session()->destroy();

        return redirect()->to('/');
    }

    public function lupa()
    {
        return view('auth/lupa');
    }

    public function kirimReset()
    {
        if (! service('throttler')->check('lupa_' . md5($this->request->getIPAddress()), 5, MINUTE)) {
            return redirect()->to('lupa')->with('galat', 'Terlalu banyak percobaan. Coba lagi sebentar.');
        }
        $u = model('UserModel')->where(['email' => strtolower(trim((string) $this->request->getPost('email'))), 'aktif' => 1])->first();
        if ($u) {
            $token = bin2hex(random_bytes(32));
            model('UserModel')->update($u['id'], ['reset_hash' => hash('sha256', $token), 'reset_expires' => date('Y-m-d H:i:s', time() + HOUR)]);
            // shortcut: belum ada server email, tautan ditulis ke writable/logs; ganti dengan service('email')
            log_message('warning', 'Tautan reset kata sandi: ' . site_url("reset/{$token}"));
        }

        // pesan sama untuk email terdaftar maupun tidak
        return redirect()->to('lupa')->with('sukses', 'Jika email terdaftar, tautan reset sudah dikirim.');
    }

    public function reset(string $token)
    {
        if (! $this->pemilikToken($token)) {
            return redirect()->to('lupa')->with('galat', 'Tautan reset tidak berlaku.');
        }

        return view('auth/reset', ['token' => $token]);
    }

    public function simpanReset(string $token)
    {
        $u = $this->pemilikToken($token);
        if (! $u) {
            return redirect()->to('lupa')->with('galat', 'Tautan reset tidak berlaku.');
        }
        if (! $this->validate(['sandi' => self::SANDI, 'ulangi' => 'required|matches[sandi]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        model('UserModel')->update($u['id'], ['password_hash' => UserModel::hash($this->request->getPost('sandi')), 'reset_hash' => null, 'reset_expires' => null]);

        return redirect()->to('masuk')->with('sukses', 'Kata sandi diperbarui.');
    }

    public function profil()
    {
        return view('auth/profil');
    }

    public function simpanProfil()
    {
        $aturan = ['nama' => 'required|max_length[100]'];
        $ganti  = (string) $this->request->getPost('sandi') !== '';
        if ($ganti) {
            $aturan += ['sandi' => self::SANDI, 'ulangi' => 'required|matches[sandi]'];
        }
        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = ['nama' => $this->request->getPost('nama')];
        if ($ganti) {
            if (! password_verify((string) $this->request->getPost('sandi_lama'), user('password_hash'))) {
                return redirect()->back()->with('galat', 'Kata sandi lama salah.');
            }
            $data += ['password_hash' => UserModel::hash($this->request->getPost('sandi')), 'reset_hash' => null, 'reset_expires' => null];
            session()->set('sidik', UserModel::sidik($data));
        }
        model('UserModel')->update(user('id'), $data);

        return redirect()->to('profil')->with('sukses', 'Profil disimpan.');
    }

    private function pemilikToken(string $token): ?array
    {
        return model('UserModel')->where(['reset_hash' => hash('sha256', $token), 'aktif' => 1])
            ->where('reset_expires >', date('Y-m-d H:i:s'))->first();
    }

    private function mulaiSesi(array $u)
    {
        session()->regenerate(true);
        session()->set(['user_id' => $u['id'], 'sidik' => UserModel::sidik($u)]);
        service('request')->pengguna = $u;
        catat('Masuk');

        $tujuan = session('tujuan');
        session()->remove('tujuan');
        $awal = ['admin' => 'portal', 'penyelenggara' => 'portal', 'petugas' => 'portal/checkin'][$u['role']] ?? '/';

        return redirect()->to($tujuan ?: $awal)->with('sukses', 'Halo, ' . $u['nama'] . '.');
    }
}
