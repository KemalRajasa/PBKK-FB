<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Check-in: pilih acara</h1>
<?php if (! $acara): ?><p class="panel">Tidak ada acara yang bisa di-check-in.</p><?php endif ?>
<div class="list-group">
    <?php foreach ($acara as $a): ?><a class="list-group-item list-group-item-action" href="<?= site_url("portal/checkin/{$a['id']}") ?>"><strong><?= esc($a['judul']) ?></strong> · <?= tgl($a['mulai']) ?></a><?php endforeach ?>
</div>
<?= $this->endSection() ?>
