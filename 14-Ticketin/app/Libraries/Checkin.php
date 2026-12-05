<?php

namespace App\Libraries;

class Checkin
{
    public const LABEL = ['berhasil' => 'Berhasil, silakan masuk', 'sudah_dipakai' => 'Tiket sudah digunakan', 'tidak_valid' => 'Tiket tidak valid', 'acara_lain' => 'Tiket untuk acara lain', 'belum_lunas' => 'Pesanan belum lunas'];

    public function pindai(int $acaraId, string $kode, int $petugasId): array
    {
        $kode = mb_substr(strtoupper(trim($kode)), 0, 64);
        $db   = db_connect();
        $t    = $db->table('e_tiket e')->select('e.*, p.acara_id, p.status AS status_pesanan')
            ->join('pesanan p', 'p.id = e.pesanan_id')->where('e.kode', $kode)->get()->getRowArray();

        $hasil = match (true) {
            $t === null                       => 'tidak_valid',
            (int) $t['acara_id'] !== $acaraId => 'acara_lain',
            $t['status_pesanan'] !== 'lunas'  => 'belum_lunas',
            default                           => $this->pakai((int) $t['id']),
        };
        $db->table('check_in')->insert(['acara_id' => $acaraId, 'petugas_id' => $petugasId, 'kode' => $kode, 'hasil' => $hasil, 'created_at' => date('Y-m-d H:i:s')]);

        return [
            'hasil'   => $hasil,
            'label'   => self::LABEL[$hasil],
            'peserta' => in_array($hasil, ['berhasil', 'sudah_dipakai'], true) ? $t['peserta'] . ' (' . $t['nama_tiket'] . ')' : '',
            'rekap'   => $this->rekap($acaraId),
        ];
    }

    /** UPDATE bersyarat: dari dua pemindaian bersamaan hanya satu yang berhasil. */
    private function pakai(int $id): string
    {
        $db = db_connect();
        $db->table('e_tiket')->where(['id' => $id, 'status' => 'valid'])->update(['status' => 'terpakai', 'dipakai_at' => date('Y-m-d H:i:s')]);

        return $db->affectedRows() === 1 ? 'berhasil' : 'sudah_dipakai';
    }

    public function rekap(int $acaraId): array
    {
        $r = db_connect()->table('e_tiket e')
            ->select("COUNT(*) AS terbit, SUM(CASE WHEN e.status = 'terpakai' THEN 1 ELSE 0 END) AS hadir")
            ->join('pesanan p', 'p.id = e.pesanan_id')->where(['p.acara_id' => $acaraId, 'p.status' => 'lunas'])->get()->getRowArray();

        return ['terbit' => (int) $r['terbit'], 'hadir' => (int) $r['hadir']];
    }
}
