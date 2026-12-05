<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BuatTabel extends Migration
{
    private const TABEL = ['users', 'kategori', 'acara', 'petugas_acara', 'tiket', 'pesanan', 'e_tiket', 'log_pembayaran', 'check_in', 'log_aktivitas', 'pengaturan'];

    public function up()
    {
        $this->buat('users', [
            'nama'          => $this->teks(100),
            'email'         => $this->teks(150) + ['unique' => true],
            'password_hash' => $this->teks(255),
            'role'          => $this->teks(20),
            'aktif'         => $this->angka() + ['default' => 1],
            'reset_hash'    => $this->teks(64, true),
            'reset_expires' => $this->waktu(true),
        ]);
        $this->buat('kategori', ['nama' => $this->teks(60) + ['unique' => true]]);
        $this->buat('acara', [
            'penyelenggara_id' => $this->angka(),
            'kategori_id'      => $this->angka(),
            'judul'            => $this->teks(150),
            'deskripsi'        => ['type' => 'TEXT'],
            'lokasi'           => $this->teks(150),
            'kota'             => $this->teks(80),
            'mulai'            => $this->waktu(),
            'selesai'          => $this->waktu(),
            'poster'           => $this->teks(80, true),
            'status'           => $this->teks(10) + ['default' => 'draf'],
        ], ['penyelenggara_id' => 'users', 'kategori_id' => 'kategori']);
        $this->buat('petugas_acara', ['user_id' => $this->angka(), 'acara_id' => $this->angka()], ['user_id' => 'users', 'acara_id' => 'acara'], ['user_id', 'acara_id']);
        $this->buat('tiket', [
            'acara_id'     => $this->angka(),
            'nama'         => $this->teks(80),
            'harga'        => $this->angka(),
            'kuota'        => $this->angka(),
            'dipesan'      => $this->angka() + ['default' => 0],
            'terjual'      => $this->angka() + ['default' => 0],
            'maks'         => $this->angka(),
            'jual_mulai'   => $this->waktu(true),
            'jual_selesai' => $this->waktu(true),
            'aktif'        => $this->angka() + ['default' => 1],
        ], ['acara_id' => 'acara']);
        $this->buat('pesanan', [
            'kode'          => $this->teks(20) + ['unique' => true],
            'user_id'       => $this->angka(),
            'acara_id'      => $this->angka(),
            'nama'          => $this->teks(100),
            'email'         => $this->teks(150),
            'hp'            => $this->teks(20),
            'jumlah_tiket'  => $this->angka(),
            'biaya_layanan' => $this->angka(),
            'total'         => $this->angka(),
            'metode'        => $this->teks(20),
            'no_bayar'      => $this->teks(80),
            'status'        => $this->teks(12),
            'batas_bayar'   => $this->waktu(),
            'dibayar_at'    => $this->waktu(true),
            'verifikasi'    => $this->teks(120, true),
            'created_at'    => $this->waktu(),
        ], ['user_id' => 'users', 'acara_id' => 'acara']);
        // satu baris per peserta; kode terisi (e-ticket terbit) setelah lunas
        $this->buat('e_tiket', [
            'pesanan_id' => $this->angka(),
            'tiket_id'   => $this->angka(),
            'nama_tiket' => $this->teks(80),
            'harga'      => $this->angka(),
            'peserta'    => $this->teks(100),
            'kode'       => $this->teks(24, true) + ['unique' => true],
            'status'     => $this->teks(10) + ['default' => 'menunggu'],
            'dipakai_at' => $this->waktu(true),
        ], ['pesanan_id' => 'pesanan', 'tiket_id' => 'tiket']);
        $this->buat('log_pembayaran', [
            'payload'    => ['type' => 'TEXT'],
            'sah'        => $this->angka(),
            'hasil'      => $this->teks(30),
            'created_at' => $this->waktu(),
        ]);
        $this->buat('check_in', [
            'acara_id'   => $this->angka(),
            'petugas_id' => $this->angka(),
            'kode'       => $this->teks(64),
            'hasil'      => $this->teks(20),
            'created_at' => $this->waktu(),
        ], ['acara_id' => 'acara', 'petugas_id' => 'users']);
        $this->buat('log_aktivitas', ['user_id' => $this->angka(), 'aksi' => $this->teks(255), 'created_at' => $this->waktu()], ['user_id' => 'users']);
        $this->buat('pengaturan', ['kunci' => $this->teks(40) + ['unique' => true], 'nilai' => $this->teks(100)]);

        $this->db->table('pengaturan')->insertBatch([
            ['kunci' => 'biaya_layanan', 'nilai' => '5000'],
            ['kunci' => 'batas_bayar_menit', 'nilai' => '15'],
            ['kunci' => 'wajib_review', 'nilai' => '1'],
        ]);
    }

    public function down()
    {
        foreach (array_reverse(self::TABEL) as $t) {
            $this->forge->dropTable($t, true);
        }
    }

    private function buat(string $tabel, array $kolom, array $relasi = [], array $unik = []): void
    {
        $this->forge->addField(['id' => ['type' => 'INTEGER', 'auto_increment' => true]] + $kolom);
        $this->forge->addPrimaryKey('id');
        if ($unik) {
            $this->forge->addUniqueKey($unik);
        }
        foreach ($relasi as $kolomFk => $induk) {
            $this->forge->addForeignKey($kolomFk, $induk, 'id', '', 'RESTRICT');
        }
        $this->forge->createTable($tabel);
    }

    private function teks(int $panjang, bool $null = false): array
    {
        return ['type' => 'VARCHAR', 'constraint' => $panjang, 'null' => $null];
    }

    private function angka(): array
    {
        return ['type' => 'INTEGER'];
    }

    private function waktu(bool $null = false): array
    {
        return ['type' => 'DATETIME', 'null' => $null];
    }
}
