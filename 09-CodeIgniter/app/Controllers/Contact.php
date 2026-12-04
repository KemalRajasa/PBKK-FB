<?php

namespace App\Controllers;

use App\Models\MessageModel;

class Contact extends BaseController
{
    public function submit()
    {
        $rules = [
            'name'     => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[255]',
            'whatsapp' => 'permit_empty|regex_match[/^[0-9+]{8,20}$/]',
            'topic'    => 'required|in_list[Pesanan,Reservasi,Kerja Sama,Lainnya]',
            'message'  => 'required|min_length[10]|max_length[2000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new MessageModel())->insert($this->validator->getValidated());

        return redirect()->to('/contact')->with('success', 'Terima kasih! Pesanmu sudah kami terima.');
    }
}
