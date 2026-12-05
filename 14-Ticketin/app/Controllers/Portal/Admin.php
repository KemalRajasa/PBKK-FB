<?php

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Libraries\Pemesanan;
use DomainException;

/** Menu khusus Super Admin: kategori, pembayaran, pengaturan, log. */
class Admin extends BaseController
{
    private const PENGATURAN = [
        'biaya_layanan'     => 'required|is_natural|less_than_equal_to[1000000]',
        'batas_bayar_menit' => 'required|is_natural_no_zero|less_than_equal_to[1440]',
        'wajib_review'      => 'required|in_list[0,1]',
    ];

    public function kategori()
    {
        return view('portal/kategori', ['kategori' => model('KategoriModel')->orderBy('nama')->findAll()]);
    }

    public function simpanKategori(?int $id = null)
    {
        $unik = 'is_unique[kategori.nama' . ($id ? ",id,{$id}" : '') . ']';
        if (! $this->validate(['nama' => "required|max_length[60]|{$unik}"])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $data = ['nama' => $this->request->getPost('nama')];
        $id ? model('KategoriModel')->update($id, $data) : model('KategoriModel')->insert($data);
        catat("Menyimpan kategori {$data['nama']}");

        return redirect()->to('portal/kategori')->with('sukses', 'Kategori disimpan.');
    }

    public function hapusKategori(int $id)
    {
        if (model('AcaraModel')->where('kategori_id', $id)->countAllResults()) {
            return redirect()->back()->with('galat', 'Kategori masih dipakai acara.');
        }
        model('KategoriModel')->delete($id);
        catat("Menghapus kategori #{$id}");

        return redirect()->to('portal/kategori')->with('sukses', 'Kategori dihapus.');
    }

    public function pembayaran()
    {
        $model = model('PesananModel');

        return view('portal/pembayaran', [
            'pesanan' => $model->denganAcara()->orderBy("pesanan.status = 'menunggu'", 'DESC', false)->orderBy('pesanan.id', 'DESC')->paginate(20),
            'pager'   => $model->pager,
            'log'     => db_connect()->table('log_pembayaran')->orderBy('id', 'DESC')->limit(30)->get()->getResultArray(),
        ]);
    }

    public function verifikasi(int $id)
    {
        $p = model('PesananModel')->find($id) ?? tidak_ada();
        $layanan = new Pemesanan();
        $oleh    = 'manual: ' . user('nama');

        try {
            $lunas = $p['status'] === 'kedaluwarsa' ? $layanan->pulihkan($id, $oleh) : $layanan->lunasi($id, $oleh);
        } catch (DomainException $e) {
            return redirect()->back()->with('galat', $e->getMessage());
        }
        if (! $lunas) {
            return redirect()->back()->with('galat', 'Pesanan ini tidak bisa dilunasi (sudah diproses atau acara diarsipkan).');
        }
        catat("Verifikasi manual pesanan {$p['kode']}");

        return redirect()->back()->with('sukses', "Pembayaran {$p['kode']} diverifikasi, e-ticket terbit.");
    }

    public function pengaturan()
    {
        $nilai = array_column(db_connect()->table('pengaturan')->get()->getResultArray(), 'nilai', 'kunci');

        return view('portal/pengaturan', ['nilai' => $nilai]);
    }

    public function simpanPengaturan()
    {
        if (! $this->validate(self::PENGATURAN)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        foreach (array_keys(self::PENGATURAN) as $kunci) {
            db_connect()->table('pengaturan')->where('kunci', $kunci)->update(['nilai' => $this->request->getPost($kunci)]);
        }
        catat('Mengubah pengaturan');

        return redirect()->to('portal/pengaturan')->with('sukses', 'Pengaturan disimpan.');
    }

    public function log()
    {
        $model = model('UserModel');
        $baris = $model->select('l.created_at AS waktu, users.nama, users.role, l.aksi')->join('log_aktivitas l', 'l.user_id = users.id')->orderBy('l.id', 'DESC')->paginate(30);

        return view('portal/tabel', ['judul' => 'Log Aktivitas', 'baris' => $baris, 'pager' => $model->pager, 'tanpaCari' => true]);
    }
}
