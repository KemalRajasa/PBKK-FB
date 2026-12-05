<?php

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pengguna extends BaseController
{
    public function index()
    {
        $model = model('UserModel');

        return view('portal/pengguna_index', ['pengguna' => $model->orderBy('role')->orderBy('nama')->paginate(20), 'pager' => $model->pager]);
    }

    public function form(?int $id = null)
    {
        return view('portal/pengguna_form', [
            'u'       => $id ? (model('UserModel')->find($id) ?? tidak_ada()) : null,
            'acara'   => pilihan_acara(),
            'tugas'   => $id ? array_column(db_connect()->table('petugas_acara')->where('user_id', $id)->get()->getResultArray(), 'acara_id') : [],
        ]);
    }

    public function simpan(?int $id = null)
    {
        $lama = $id ? (model('UserModel')->find($id) ?? tidak_ada()) : null;
        $unik = 'is_unique[users.email' . ($id ? ",id,{$id}" : '') . ']';
        $input          = $this->request->getPost();
        $input['email'] = strtolower(trim((string) ($this->request->getPost('email'))));
        if (! $this->validateData($input, [
            'nama'  => 'required|max_length[100]',
            'email' => "required|valid_email|max_length[150]|{$unik}",
            'role'  => 'required|in_list[' . implode(',', array_keys(UserModel::ROLE)) . ']',
            'sandi' => ($id ? 'permit_empty' : 'required') . '|min_length[8]|max_length[72]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $input['email'],
            'role'  => $this->request->getPost('role'),
            'aktif' => $this->request->getPost('aktif') ? 1 : 0,
        ];
        // admin tidak boleh mengunci dirinya sendiri
        if ($id === (int) user('id')) {
            $data = ['role' => 'admin', 'aktif' => 1] + $data;
        }
        if ($sandi = (string) $this->request->getPost('sandi')) {
            $data += ['password_hash' => UserModel::hash($sandi), 'reset_hash' => null, 'reset_expires' => null];
            if ($id === (int) user('id')) {
                session()->set('sidik', UserModel::sidik($data));
            }
        }
        if ($lama) {
            model('UserModel')->update($id, $data);
        } else {
            $id = (int) model('UserModel')->insert($data);
        }
        $this->tugaskan($id, $data['role'] === 'petugas' ? (array) $this->request->getPost('acara') : []);
        catat("Menyimpan pengguna {$data['email']} ({$data['role']})");

        return redirect()->to('portal/pengguna')->with('sukses', 'Pengguna disimpan.');
    }

    private function tugaskan(int $userId, array $acaraIds): void
    {
        $sah = array_intersect(array_keys(pilihan_acara()), array_map('intval', $acaraIds));
        $db  = db_connect();
        $db->transStart();
        $db->table('petugas_acara')->where('user_id', $userId)->delete();
        if ($sah) {
            $db->table('petugas_acara')->insertBatch(array_map(static fn ($a) => ['user_id' => $userId, 'acara_id' => $a], array_values($sah)));
        }
        $db->transComplete();
    }
}
