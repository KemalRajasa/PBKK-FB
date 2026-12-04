<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1>Menu <?= esc($title) ?></h1>
<?php if ($products === []): ?>
    <p class="muted">Belum ada menu di kategori ini.</p>
<?php endif ?>
<div class="grid">
    <?php foreach ($products as $p): ?>
        <?= view('partials/product_card', ['p' => $p]) ?>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
