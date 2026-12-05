<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Tiket Saya</h1>
<?php if (! $tiket): ?><p class="panel">Belum ada e-ticket. <a href="<?= site_url('/') ?>">Cari acara</a>.</p><?php endif ?>
<div class="row g-3">
    <?php foreach ($tiket as $t): ?>
        <div class="col-md-6 col-lg-4">
            <a class="tiket" href="<?= site_url("tiket/{$t['kode']}") ?>">
                <div class="badan"><h2 class="h5"><?= esc($t['judul']) ?></h2><div><?= tgl($t['mulai']) ?></div><div class="text-muted"><?= esc($t['peserta']) ?> · <?= esc($t['nama_tiket']) ?></div></div>
                <div class="sobek"><span><?= esc($t['kode']) ?></span><?= lencana($t['status']) ?></div>
            </a>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
