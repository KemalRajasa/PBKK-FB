<?php

namespace App\Controllers\Portal;

use App\Controllers\BaseController;

class Acara extends BaseController
{
    /** aksi => [status asal yang sah, status tujuan] */
    private const ALUR = [
        'ajukan'    => [['draf'], 'review'],
        'terbitkan' => [['draf', 'review', 'arsip'], 'terbit'],
        'tolak'     => [['review'], 'draf'],
        'arsipkan'  => [['draf', 'review', 'terbit'], 'arsip'],
    ];

    public function index()
    {
        $model = model('AcaraModel');
        $q     = dalam_lingkup($model->select('acara.*, (SELECT COALESCE(SUM(terjual), 0) FROM tiket WHERE tiket.acara_id = acara.id) AS terjual', false), 'acara.id', lingkup());
        if ($status = $this->request->getGet('status')) {
            $q->where('status', (string) $status);
        }

        return view('portal/acara_index', ['acara' => $q->orderBy('mulai', 'DESC')->paginate(15), 'pager' => $model->pager->only(['status'])]);
    }

    public function form(?int $id = null)
    {
        return view('portal/acara_form', [
            'acara'    => $id ? acara_saya($id) : null,
            'kategori' => model('KategoriModel')->orderBy('nama')->findAll(),
        ]);
    }

    public function simpan(?int $id = null)
    {
        $lama = $id ? acara_saya($id) : null;
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = array_intersect_key($this->validator->getValidated(), array_flip(['judul', 'kategori_id', 'deskripsi', 'lokasi', 'kota', 'mulai', 'selesai']));

        foreach (['mulai', 'selesai'] as $k) {
            $data[$k] = date('Y-m-d H:i:s', strtotime($data[$k]));
        }
        if ($data['selesai'] <= $data['mulai']) {
            return redirect()->back()->withInput()->with('galat', 'Waktu selesai harus setelah waktu mulai.');
        }
        $poster = $this->request->getFile('poster');
        if ($poster && $poster->isValid()) {
            // nama acak dan ekstensi dari isi berkas, bukan dari nama kiriman pengguna
            $data['poster'] = bin2hex(random_bytes(16)) . '.' . $poster->guessExtension();
            $poster->move(FCPATH . 'uploads/poster', $data['poster']);
        }
        $model = model('AcaraModel');
        if ($lama) {
            $model->update($id, $data);
        } else {
            $id = $model->insert($data + ['penyelenggara_id' => user('id'), 'status' => 'draf']);
        }
        catat(($lama ? 'Mengubah' : 'Membuat') . " acara {$data['judul']}");

        return redirect()->to($lama ? 'portal/acara' : "portal/acara/{$id}/tiket")->with('sukses', 'Acara disimpan.');
    }

    public function status(int $id)
    {
        $acara = acara_saya($id);
        $aksi  = (string) $this->request->getPost('aksi');
        [$asal, $tujuan] = self::ALUR[$aksi] ?? tidak_ada();

        $admin = user('role') === 'admin';
        if (($aksi === 'tolak' && ! $admin) || ($aksi === 'terbitkan' && ! $admin && pengaturan('wajib_review') === '1')) {
            tidak_ada();
        }
        if (! in_array($acara['status'], $asal, true)) {
            return redirect()->back()->with('galat', 'Status acara sudah berubah.');
        }
        if (in_array($tujuan, ['review', 'terbit'], true) && ! model('TiketModel')->where('acara_id', $id)->countAllResults()) {
            return redirect()->back()->with('galat', 'Tambahkan kategori tiket dulu.');
        }
        model('AcaraModel')->update($id, ['status' => $tujuan]);
        catat("Acara {$acara['judul']}: {$acara['status']} menjadi {$tujuan}");

        return redirect()->back()->with('sukses', "Status acara: {$tujuan}.");
    }

    public function hapus(int $id)
    {
        $acara = acara_saya($id);
        $db    = db_connect();
        $dipakai = $db->table('pesanan')->where('acara_id', $id)->countAllResults() + $db->table('check_in')->where('acara_id', $id)->countAllResults();
        // riwayat transaksi tidak boleh hilang
        if ($dipakai) {
            model('AcaraModel')->update($id, ['status' => 'arsip']);

            return redirect()->to('portal/acara')->with('sukses', 'Acara sudah punya riwayat, jadi diarsipkan.');
        }
        $db->transStart();
        $db->table('petugas_acara')->where('acara_id', $id)->delete();
        $db->table('tiket')->where('acara_id', $id)->delete();
        $db->table('acara')->where('id', $id)->delete();
        $db->transComplete();
        if ($acara['poster'] && is_file($berkas = FCPATH . 'uploads/poster/' . $acara['poster'])) {
            unlink($berkas);
        }
        catat("Menghapus acara {$acara['judul']}");

        return redirect()->to('portal/acara')->with('sukses', 'Acara dihapus.');
    }

    private function aturan(): array
    {
        $aturan = [
            'judul'       => 'required|min_length[5]|max_length[150]',
            'kategori_id' => 'required|is_not_unique[kategori.id]',
            'deskripsi'   => 'required|max_length[5000]',
            'lokasi'      => 'required|max_length[150]',
            'kota'        => 'required|max_length[80]',
            'mulai'       => 'required|valid_date[Y-m-d\TH:i]',
            'selesai'     => 'required|valid_date[Y-m-d\TH:i]',
        ];
        // poster opsional: aturan berkas hanya dipasang bila ada unggahan
        $poster = $this->request->getFile('poster');
        if ($poster && $poster->getError() !== UPLOAD_ERR_NO_FILE) {
            $aturan['poster'] = 'uploaded[poster]|max_size[poster,2048]|is_image[poster]|mime_in[poster,image/jpeg,image/png,image/webp]|ext_in[poster,jpg,jpeg,png,webp]';
        }

        return $aturan;
    }
}
