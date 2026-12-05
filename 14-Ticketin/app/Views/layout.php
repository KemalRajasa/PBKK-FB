<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Ticketin') ?> · Ticketin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Source+Sans+3:wght@400;600&display=swap">
    <link rel="stylesheet" href="<?= base_url('css/ticketin.css') ?>">
</head>
<body>
<?php
$role = user('role');
$menu = match ($role) {
    'admin'         => ['portal' => 'Dashboard', 'portal/acara' => 'Acara', 'portal/pesanan' => 'Pesanan', 'portal/peserta' => 'Peserta', 'portal/pembayaran' => 'Pembayaran', 'portal/laporan' => 'Laporan', 'portal/checkin' => 'Check-in', 'portal/kategori' => 'Kategori', 'portal/pengguna' => 'Pengguna', 'portal/pengaturan' => 'Pengaturan', 'portal/log' => 'Log'],
    'penyelenggara' => ['portal' => 'Dashboard', 'portal/acara' => 'Acara Saya', 'portal/pesanan' => 'Pesanan', 'portal/peserta' => 'Peserta', 'portal/laporan' => 'Laporan'],
    'petugas'       => ['portal' => 'Dashboard', 'portal/checkin' => 'Check-in'],
    'pelanggan'     => ['/' => 'Jelajahi', 'tiket' => 'Tiket Saya', 'pesanan' => 'Pesanan'],
    default         => ['/' => 'Jelajahi'],
};
?>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bar" aria-label="Menu utama">
        <div class="container">
            <a class="navbar-brand merek" href="<?= site_url('/') ?>">Ticket<span>in</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto flex-wrap">
                    <?php foreach ($menu as $url => $teks): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url($url) ?>"><?= $teks ?></a></li>
                    <?php endforeach ?>
                </ul>
                <?php if ($role): ?>
                    <a class="nav-link text-white me-3" href="<?= site_url('profil') ?>"><?= esc(user('nama')) ?></a>
                    <form method="post" action="<?= site_url('keluar') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-light">Keluar</button></form>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-light me-2" href="<?= site_url('masuk') ?>">Masuk</a>
                    <a class="btn btn-sm btn-aksen" href="<?= site_url('daftar') ?>">Daftar</a>
                <?php endif ?>
            </div>
        </div>
    </nav>
</header>
<main class="container py-4">
    <?php if ($pesan = session('sukses')): ?><div class="alert alert-success" role="status"><?= esc($pesan) ?></div><?php endif ?>
    <?php if ($pesan = session('galat')): ?><div class="alert alert-danger" role="alert"><?= esc($pesan) ?></div><?php endif ?>
    <?php if ($errors = session('errors')): ?>
        <div class="alert alert-danger" role="alert"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul></div>
    <?php endif ?>
    <?= $this->renderSection('isi') ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('skrip') ?>
</body>
</html>
