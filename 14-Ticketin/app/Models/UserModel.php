<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    public const ROLE = ['admin' => 'Super Admin', 'penyelenggara' => 'Penyelenggara', 'petugas' => 'Petugas Tiket', 'pelanggan' => 'Pelanggan'];

    protected $table         = 'users';
    protected $allowedFields = ['nama', 'email', 'password_hash', 'role', 'aktif', 'reset_hash', 'reset_expires'];

    /** Sidik sandi yang disimpan di sesi: berubah begitu kata sandi diganti. */
    public static function sidik(array $u): string
    {
        return hash('sha256', $u['password_hash']);
    }

    public static function hash(string $sandi): string
    {
        return password_hash($sandi, PASSWORD_BCRYPT);
    }
}
