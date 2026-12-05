<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Acara yang ditugaskan</h1>
<?php if (! $acara): ?><p class="panel">Belum ada penugasan. Hubungi admin.</p><?php endif ?>
<div class="row g-3">
    <?php foreach ($acara as $a): ?>
        <div class="col-md-6 col-lg-4">
            <a class="tiket" href="<?= site_url("portal/checkin/{$a['id']}") ?>">
                <div class="badan"><h2 class="h5"><?= esc($a['judul']) ?></h2><div><?= tgl($a['mulai']) ?></div><div class="angka"><?= $a['hadir'] ?> / <?= $a['terbit'] ?></div>peserta hadir</div>
                <div class="sobek"><span>Buka check-in</span><?= lencana($a['status']) ?></div>
            </a>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
