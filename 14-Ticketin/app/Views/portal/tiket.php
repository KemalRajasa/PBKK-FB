<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<?php
$dasar = "portal/acara/{$acara['id']}/tiket";
$v     = static fn (string $k, $awal = '') => esc(old($k, $ubah[$k] ?? $awal, false));
$waktu = static fn (string $k) => esc(old($k, empty($ubah[$k]) ? '' : date('Y-m-d\TH:i', strtotime($ubah[$k])), false));
?>
<h1>Kategori tiket</h1>
<p><?= esc($acara['judul']) ?> <?= lencana($acara['status']) ?> · <a href="<?= site_url('portal/acara') ?>">Kembali ke daftar acara</a></p>
<div class="panel table-responsive mb-3">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nama</th><th>Harga</th><th>Kuota</th><th>Dipesan</th><th>Terjual</th><th>Sisa</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($tiket as $t): ?>
            <tr>
                <td><?= esc($t['nama']) ?></td><td><?= rupiah($t['harga']) ?></td><td><?= $t['kuota'] ?></td><td><?= $t['dipesan'] ?></td><td><?= $t['terjual'] ?></td><td><?= \App\Models\TiketModel::sisa($t) ?></td>
                <td><?= esc(model('TiketModel')->statusJual($t)) ?></td>
                <td class="d-flex gap-1">
                    <a class="btn btn-sm btn-outline-dark" href="<?= site_url("{$dasar}/{$t['id']}") ?>">Ubah</a>
                    <form method="post" action="<?= site_url("{$dasar}/{$t['id']}/jual") ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-dark"><?= $t['aktif'] ? 'Hentikan' : 'Buka' ?></button></form>
                </td>
            </tr>
        <?php endforeach ?>
        <?php if (! $tiket): ?><tr><td colspan="8">Belum ada kategori tiket.</td></tr><?php endif ?>
        </tbody>
    </table>
</div>
<form class="panel row g-3" method="post" action="<?= site_url($dasar . ($ubah ? "/{$ubah['id']}" : '')) ?>">
    <?= csrf_field() ?>
    <h2 class="h5"><?= $ubah ? 'Ubah kategori tiket' : 'Tambah kategori tiket' ?></h2>
    <label class="col-md-3">Nama <input name="nama" class="form-control" required maxlength="80" value="<?= $v('nama') ?>"></label>
    <label class="col-md-3">Harga (0 = gratis) <input type="number" name="harga" min="0" class="form-control" required value="<?= $v('harga', 0) ?>"></label>
    <label class="col-md-3">Kuota <input type="number" name="kuota" min="1" class="form-control" required value="<?= $v('kuota', 100) ?>"></label>
    <label class="col-md-3">Maks. per pesanan <input type="number" name="maks" min="1" max="100" class="form-control" required value="<?= $v('maks', 4) ?>"></label>
    <label class="col-md-6">Mulai dijual (opsional) <input type="datetime-local" name="jual_mulai" class="form-control" value="<?= $waktu('jual_mulai') ?>"></label>
    <label class="col-md-6">Selesai dijual (opsional) <input type="datetime-local" name="jual_selesai" class="form-control" value="<?= $waktu('jual_selesai') ?>"></label>
    <div class="col-12"><button class="btn btn-aksen">Simpan</button></div>
</form>
<?= $this->endSection() ?>
