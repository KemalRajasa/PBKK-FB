<?php

namespace App\Database\Seeds;

use App\Libraries\Pemesanan;
use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

/** Data contoh. Semua akun memakai sandi demo1234. */
class TicketinSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('users')->countAllResults()) {
            return;
        }
        helper('app');
        $hash = UserModel::hash('demo1234');

        foreach ([
            ['Admin Ticketin', 'admin@ticketin.test', 'admin'],
            ['Himpunan Informatika', 'panitia@ticketin.test', 'penyelenggara'],
            ['Petugas Gerbang', 'petugas@ticketin.test', 'petugas'],
            ['Rani Pelanggan', 'rani@mail.test', 'pelanggan'],
        ] as [$nama, $email, $role]) {
            $this->db->table('users')->insert(['nama' => $nama, 'email' => $email, 'role' => $role, 'password_hash' => $hash, 'aktif' => 1]);
        }
        $id = array_column($this->db->table('users')->get()->getResultArray(), 'id', 'role');

        foreach (['Seminar & Workshop', 'Konser & Pertunjukan', 'Pendidikan', 'Festival & Pameran', 'Komunitas', 'Olahraga'] as $nama) {
            $this->db->table('kategori')->insert(['nama' => $nama]);
        }
        $kategori = array_column($this->db->table('kategori')->get()->getResultArray(), 'id', 'nama');

        // [judul, kategori, kota, lokasi, H+, status, [[nama, harga, kuota]]]
        $contoh = [
            ['Workshop Laravel untuk Pemula', 'Seminar & Workshop', 'Surabaya', 'Gedung Informatika', 5, 'terbit', [['Mahasiswa', 35000, 40], ['Umum', 75000, 20]]],
            ['Malam Musik Akhir Semester', 'Konser & Pertunjukan', 'Surabaya', 'Lapangan Rektorat', 20, 'terbit', [['Reguler', 60000, 300], ['VIP', 150000, 50]]],
            ['Pameran Karya Mahasiswa', 'Festival & Pameran', 'Malang', 'Aula Kampus', 45, 'terbit', [['Pengunjung', 0, 200]]],
            ['Temu Komunitas Open Source', 'Komunitas', 'Sidoarjo', 'Ruang Kolaborasi', 12, 'review', [['Peserta', 0, 60]]],
        ];

        foreach ($contoh as [$judul, $kat, $kota, $lokasi, $hari, $status, $tiket]) {
            $this->db->table('acara')->insert([
                'penyelenggara_id' => $id['penyelenggara'], 'kategori_id' => $kategori[$kat], 'judul' => $judul,
                'deskripsi' => "{$judul} terbuka untuk umum.\nBawa e-ticket (QR Code) saat masuk.",
                'lokasi' => $lokasi, 'kota' => $kota, 'status' => $status,
                'mulai' => date('Y-m-d 09:00:00', strtotime("+{$hari} days")), 'selesai' => date('Y-m-d 17:00:00', strtotime("+{$hari} days")),
            ]);
            $acaraId = $this->db->insertID();

            foreach ($tiket as [$nama, $harga, $kuota]) {
                $this->db->table('tiket')->insert(['acara_id' => $acaraId, 'nama' => $nama, 'harga' => $harga, 'kuota' => $kuota, 'maks' => 4, 'aktif' => 1]);
            }
        }
        $workshop = $this->db->table('acara')->orderBy('id')->get()->getRowArray();
        $this->db->table('petugas_acara')->insert(['user_id' => $id['petugas'], 'acara_id' => $workshop['id']]);

        // pesanan contoh dibuat lewat service yang sama dengan aplikasi: satu lunas, satu menunggu
        $tiket   = $this->db->table('tiket')->where('acara_id', $workshop['id'])->orderBy('id')->get()->getRowArray();
        $pemesan = ['nama' => 'Rani Pelanggan', 'email' => 'rani@mail.test', 'hp' => '081234567890'];
        $layanan = new Pemesanan();

        foreach ([true, false] as $lunas) {
            $kode = $layanan->buat((int) $id['pelanggan'], (int) $workshop['id'], [$tiket['id'] => 2], $pemesan, [$tiket['id'] => ['Rani', 'Dimas']], 'va_bca');
            if ($lunas) {
                $layanan->lunasi((int) $this->db->table('pesanan')->where('kode', $kode)->get()->getRow('id'), 'data contoh');
            }
        }
    }
}
