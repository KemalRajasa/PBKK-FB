<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function loginForm()
    {
        if (session('user')) {
            return redirect()->to('/');
        }

        return view('auth/login', ['title' => 'Masuk']);
    }

    public function registerForm()
    {
        if (session('user')) {
            return redirect()->to('/');
        }

        return view('auth/register', ['title' => 'Daftar']);
    }

    public function register()
    {
        $rules = [
            'name'             => 'required|max_length[255]',
            'email'            => 'required|valid_email|max_length[255]|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'email'            => ['is_unique' => 'Email ini sudah terdaftar.'],
            'password_confirm' => ['matches' => 'Konfirmasi password tidak sama.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->validator->getValidated();
        unset($data['password_confirm']);
        $id = (new UserModel())->insert($data);

        $this->startSession(['id' => $id, 'name' => $data['name']]);

        return redirect()->to('/')->with('success', 'Akun berhasil dibuat. Selamat datang, ' . $data['name'] . '!');
    }

    public function login()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');
        $user     = (new UserModel())->where('email', $email)->first();

        // Same message for unknown email and wrong password, so emails can't be probed.
        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('errors', ['email' => 'Email atau password salah.']);
        }

        $this->startSession($user);

        return redirect()->to('/')->with('success', 'Halo lagi, ' . $user['name'] . '!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }

    private function startSession(array $user): void
    {
        session()->regenerate(true);
        session()->set('user', ['id' => $user['id'], 'name' => $user['name']]);
    }
}
