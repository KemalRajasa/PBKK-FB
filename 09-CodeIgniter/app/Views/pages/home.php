<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="hero">
    <div>
        <p class="eyebrow">Kedai kopi lokal sejak 2026</p>
        <h1>Seduhan jujur dari biji kopi Nusantara.</h1>
        <p class="lead">Pesan kopi, non-kopi, dan pastry favoritmu. Promo minggu ini: <strong>diskon 20%</strong> untuk semua manual brew.</p>
        <a class="btn btn-lg" href="<?= site_url('menu/coffee') ?>">Lihat Menu</a>
    </div>
    <div class="hero-art" aria-hidden="true">☕</div>
</section>

<h2>Paling Dicari</h2>
<div class="grid">
    <?php foreach ($featured as $p): ?>
        <?= view('partials/product_card', ['p' => $p]) ?>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
