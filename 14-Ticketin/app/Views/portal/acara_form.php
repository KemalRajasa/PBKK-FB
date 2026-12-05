<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<?php
$v     = static fn (string $k) => esc(old($k, $acara[$k] ?? '', false));
$waktu = static fn (string $k) => esc(old($k, isset($acara[$k]) ? date('Y-m-d\TH:i', strtotime($acara[$k])) : '', false));
?>
<form class="panel row g-3" method="post" enctype="multipart/form-data" action="<?= site_url('portal/acara/' . ($acara['id'] ?? 'baru')) ?>">
    <?= csrf_field() ?>
    <h1 class="h3"><?= $acara ? 'Ubah acara' : 'Acara baru' ?></h1>
    <label class="col-md-8">Judul <input name="judul" class="form-control" required minlength="5" maxlength="150" value="<?= $v('judul') ?>"></label>
    <label class="col-md-4">Kategori
        <select name="kategori_id" class="form-select" required>
            <?php foreach ($kategori as $k): ?><option value="<?= $k['id'] ?>" <?= old('kategori_id', $acara['kategori_id'] ?? '') == $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option><?php endforeach ?>
        </select>
    </label>
    <label class="col-12">Deskripsi dan syarat <textarea name="deskripsi" rows="5" class="form-control" required maxlength="5000"><?= $v('deskripsi') ?></textarea></label>
    <label class="col-md-8">Lokasi <input name="lokasi" class="form-control" required maxlength="150" value="<?= $v('lokasi') ?>"></label>
    <label class="col-md-4">Kota <input name="kota" class="form-control" required maxlength="80" value="<?= $v('kota') ?>"></label>
    <label class="col-md-6">Mulai <input type="datetime-local" name="mulai" class="form-control" required value="<?= $waktu('mulai') ?>"></label>
    <label class="col-md-6">Selesai <input type="datetime-local" name="selesai" class="form-control" required value="<?= $waktu('selesai') ?>"></label>
    <label class="col-12">Poster (JPG/PNG/WebP, maks. 2 MB) <input type="file" name="poster" class="form-control" accept="image/jpeg,image/png,image/webp"></label>
    <?php if (! empty($acara['poster'])): ?><div class="col-12"><img class="qr" src="<?= base_url('uploads/poster/' . $acara['poster']) ?>" alt="Poster saat ini"></div><?php endif ?>
    <div class="col-12"><button class="btn btn-aksen">Simpan</button> <a href="<?= site_url('portal/acara') ?>">Batal</a></div>
</form>
<?= $this->endSection() ?>
