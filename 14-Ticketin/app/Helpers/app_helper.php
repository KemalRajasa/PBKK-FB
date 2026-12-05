<?php

use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;
use Dompdf\Options;

/** Pengguna yang sedang masuk (diisi filter Identitas). */
function user(?string $kolom = null)
{
    $u = service('request')->pengguna ?? null;

    return $kolom === null ? $u : ($u[$kolom] ?? null);
}

function tidak_ada(): never
{
    throw PageNotFoundException::forPageNotFound();
}

/** Id acara yang boleh dilihat pengguna portal. null = semua (admin). */
function lingkup(): ?array
{
    $db = db_connect();

    return match (user('role')) {
        'admin'         => null,
        'penyelenggara' => array_column($db->table('acara')->select('id')->where('penyelenggara_id', user('id'))->get()->getResultArray(), 'id'),
        'petugas'       => array_column($db->table('petugas_acara')->select('acara_id')->where('user_id', user('id'))->get()->getResultArray(), 'acara_id'),
        default         => [],
    };
}

/** Batasi query ke lingkup acara. Array kosong berarti tidak ada data sama sekali. */
function dalam_lingkup($builder, string $kolom, ?array $ids)
{
    return $ids === null ? $builder : $builder->whereIn($kolom, $ids ?: [0]);
}

/** Acara dalam lingkup pengguna, atau 404. */
function acara_saya(int $id): array
{
    $ids = lingkup();
    if ($ids !== null && ! in_array($id, array_map('intval', $ids), true)) {
        tidak_ada();
    }

    return model('AcaraModel')->find($id) ?? tidak_ada();
}

/** Pilihan acara (id => judul) dalam lingkup pengguna. */
function pilihan_acara(): array
{
    $q = dalam_lingkup(db_connect()->table('acara')->select('id, judul')->orderBy('mulai', 'DESC'), 'id', lingkup());

    return array_column($q->get()->getResultArray(), 'judul', 'id');
}

function pengaturan(string $kunci): string
{
    return db_connect()->table('pengaturan')->where('kunci', $kunci)->get()->getRow('nilai') ?? '';
}

function catat(string $aksi): void
{
    db_connect()->table('log_aktivitas')->insert(['user_id' => user('id'), 'aksi' => mb_substr($aksi, 0, 255), 'created_at' => date('Y-m-d H:i:s')]);
}

function rupiah($n): string
{
    return (int) $n === 0 ? 'Gratis' : 'Rp' . number_format((int) $n, 0, ',', '.');
}

function tgl(?string $waktu, bool $jam = true): string
{
    if (! $waktu) {
        return '-';
    }
    $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t     = strtotime($waktu);

    return date('j', $t) . ' ' . $bulan[date('n', $t) - 1] . ' ' . date('Y', $t) . ($jam ? date(', H.i', $t) : '');
}

function lencana(string $status): string
{
    $warna = ['terbit' => 'success', 'lunas' => 'success', 'valid' => 'success', 'berhasil' => 'success', 'paid' => 'success', 'review' => 'warning', 'menunggu' => 'warning', 'kedaluwarsa' => 'secondary', 'draf' => 'secondary', 'arsip' => 'dark', 'terpakai' => 'info'];

    return '<span class="badge text-bg-' . ($warna[$status] ?? 'danger') . '">' . esc(str_replace('_', ' ', $status)) . '</span>';
}

/** Gambar QR sebagai data URI SVG (tidak butuh ekstensi GD, bisa dipakai Dompdf). */
function qr(string $isi): string
{
    return (new QRCode(new QROptions(['outputInterface' => QRMarkupSVG::class, 'outputBase64' => true])))->render($isi);
}

function unduh_pdf(string $view, array $data, string $nama, string $orientasi = 'portrait')
{
    $opsi = new Options();
    $opsi->setIsRemoteEnabled(false);
    $pdf = new Dompdf($opsi);
    $pdf->loadHtml(view($view, $data));
    $pdf->setPaper('A4', $orientasi);
    $pdf->render();

    return service('response')->download($nama, $pdf->output())->setContentType('application/pdf');
}
