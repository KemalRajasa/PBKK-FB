<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Kopi Kita') ?> · Kopi Kita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= site_url('/') ?>">Kopi<span>Kita</span></a>
    <nav aria-label="Navigasi utama">
        <a href="<?= site_url('/') ?>">Beranda</a>
        <?php foreach (\App\Controllers\Pages::CATEGORIES as $slug => $label): ?>
            <a href="<?= site_url('menu/' . $slug) ?>"><?= esc($label) ?></a>
        <?php endforeach ?>
        <a href="<?= site_url('about') ?>">Tentang</a>
        <a href="<?= site_url('contact') ?>">Kontak</a>
    </nav>
    <div class="header-actions">
        <a class="cart-link" href="<?= site_url('cart') ?>">Keranjang <span id="cart-count" class="badge">0</span></a>
        <?php if ($user = session('user')): ?>
            <span class="hello">Hai, <?= esc($user['name']) ?></span>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button class="btn btn-ghost" type="submit">Keluar</button>
            </form>
        <?php else: ?>
            <a class="btn btn-ghost" href="<?= site_url('login') ?>">Masuk</a>
            <a class="btn" href="<?= site_url('register') ?>">Daftar</a>
        <?php endif ?>
    </div>
</header>

<main>
    <?php if (session('success')): ?>
        <p class="flash" role="status"><?= esc(session('success')) ?></p>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>

<footer class="site-footer">
    <p>© <?= date('Y') ?> Kopi Kita · Jl. Teknik Kimia, Surabaya · Buka 07.00–22.00</p>
</footer>
<script src="<?= base_url('js/cart.js') ?>"></script>
</body>
</html>
