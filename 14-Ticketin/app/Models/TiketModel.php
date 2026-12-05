<?php

namespace App\Models;

use CodeIgniter\Model;

class TiketModel extends Model
{
    protected $table         = 'tiket';
    protected $allowedFields = ['acara_id', 'nama', 'harga', 'kuota', 'maks', 'jual_mulai', 'jual_selesai', 'aktif'];

    public static function sisa(array $t): int
    {
        return $t['kuota'] - $t['dipesan'] - $t['terjual'];
    }

    public function statusJual(array $t): string
    {
        $kini = date('Y-m-d H:i:s');

        return match (true) {
            ! $t['aktif']                                    => 'penjualan dihentikan',
            $t['jual_mulai'] && $t['jual_mulai'] > $kini     => 'belum mulai dijual',
            $t['jual_selesai'] && $t['jual_selesai'] < $kini => 'penjualan berakhir',
            self::sisa($t) <= 0                              => 'habis',
            default                                          => 'dijual',
        };
    }
}
