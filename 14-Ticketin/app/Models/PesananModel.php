<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table = 'pesanan';

    public function denganAcara(): self
    {
        return $this->select('pesanan.*, acara.judul, acara.mulai, acara.lokasi, acara.kota')->join('acara', 'acara.id = pesanan.acara_id');
    }
}
