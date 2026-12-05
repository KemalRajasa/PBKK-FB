<?php

namespace App\Models;

use CodeIgniter\Model;

class AcaraModel extends Model
{
    public const URUTAN = ['terdekat' => 'Jadwal terdekat', 'termurah' => 'Harga termurah', 'terbaru' => 'Baru ditambahkan'];

    private const HARGA_MIN = '(SELECT MIN(harga) FROM tiket WHERE tiket.acara_id = acara.id AND tiket.aktif = 1)';

    protected $table         = 'acara';
    protected $allowedFields = ['penyelenggara_id', 'kategori_id', 'judul', 'deskripsi', 'lokasi', 'kota', 'mulai', 'selesai', 'poster', 'status'];

    /** Katalog publik: hanya acara terbit yang belum selesai. */
    public function katalog(array $f): self
    {
        $this->select('acara.*, kategori.nama AS kategori, ' . self::HARGA_MIN . ' AS harga_min', false)
            ->join('kategori', 'kategori.id = acara.kategori_id')
            ->where('status', 'terbit')->where('selesai >=', date('Y-m-d H:i:s'));

        if ($f['q'] ?? '') {
            $this->groupStart()->like('judul', $f['q'])->orLike('deskripsi', $f['q'])->orLike('lokasi', $f['q'])->groupEnd();
        }
        if ($f['kategori'] ?? '') {
            $this->where('kategori_id', (int) $f['kategori']);
        }
        if ($f['kota'] ?? '') {
            $this->where('kota', $f['kota']);
        }
        $batas = ['minggu' => '+7 days', 'bulan' => '+30 days'][$f['waktu'] ?? ''] ?? null;
        if ($batas) {
            $this->where('mulai <=', date('Y-m-d 23:59:59', strtotime($batas)));
        }
        if ($f['gratis'] ?? '') {
            $this->where(self::HARGA_MIN . ' = 0', null, false);
        } elseif (is_numeric($f['maks'] ?? null)) {
            $this->where(self::HARGA_MIN . ' <= ' . (int) $f['maks'], null, false);
        }

        return match ($f['urut'] ?? '') {
            'termurah' => $this->orderBy('harga_min', 'ASC'),
            'terbaru'  => $this->orderBy('acara.id', 'DESC'),
            default    => $this->orderBy('mulai', 'ASC'),
        };
    }
}
