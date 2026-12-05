<?php

namespace App\Controllers\Portal;

use App\Controllers\BaseController;

class Tiket extends BaseController
{
    public function index(int $acaraId, ?int $id = null)
    {
        return view('portal/tiket', [
            'acara' => acara_saya($acaraId),
            'tiket' => model('TiketModel')->where('acara_id', $acaraId)->orderBy('harga')->findAll(),
            'ubah'  => $id ? $this->milik($acaraId, $id) : null,
        ]);
    }

    public function simpan(int $acaraId, ?int $id = null)
    {
        acara_saya($acaraId);
        $lama = $id ? $this->milik($acaraId, $id) : null;
        if (! $this->validate([
            'nama'         => 'required|max_length[80]',
            'harga'        => 'required|is_natural|less_than_equal_to[100000000]',
            'kuota'        => 'required|is_natural_no_zero|less_than_equal_to[1000000]',
            'maks'         => 'required|is_natural_no_zero|less_than_equal_to[100]',
            'jual_mulai'   => 'permit_empty|valid_date[Y-m-d\TH:i]',
            'jual_selesai' => 'permit_empty|valid_date[Y-m-d\TH:i]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = array_intersect_key($this->validator->getValidated(), array_flip(['nama', 'harga', 'kuota', 'maks', 'jual_mulai', 'jual_selesai']));

        foreach (['jual_mulai', 'jual_selesai'] as $k) {
            $data[$k] = empty($data[$k]) ? null : date('Y-m-d H:i:s', strtotime($data[$k]));
        }
        if ($lama) {
            // syarat di WHERE agar pesanan yang masuk bersamaan tidak membuat kuota kurang
            $db = db_connect();
            $db->table('tiket')->where('id', $id)->where('dipesan + terjual <= ' . (int) $data['kuota'], null, false)->update($data);
            if ($db->affectedRows() !== 1) {
                return redirect()->back()->withInput()->with('galat', 'Kuota tidak boleh di bawah jumlah yang sudah dipesan atau terjual.');
            }
        } else {
            model('TiketModel')->insert($data + ['acara_id' => $acaraId, 'aktif' => 1]);
        }
        catat("Menyimpan tiket {$data['nama']} (acara #{$acaraId})");

        return redirect()->to("portal/acara/{$acaraId}/tiket")->with('sukses', 'Kategori tiket disimpan.');
    }

    /** Hentikan atau buka penjualan. */
    public function jual(int $acaraId, int $id)
    {
        acara_saya($acaraId);
        $t = $this->milik($acaraId, $id);
        model('TiketModel')->update($id, ['aktif' => $t['aktif'] ? 0 : 1]);
        catat(($t['aktif'] ? 'Menghentikan' : 'Membuka') . " penjualan tiket {$t['nama']}");

        return redirect()->to("portal/acara/{$acaraId}/tiket");
    }

    private function milik(int $acaraId, int $id): array
    {
        return model('TiketModel')->where('acara_id', $acaraId)->find($id) ?? tidak_ada();
    }
}
