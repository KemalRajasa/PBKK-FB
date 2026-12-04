<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="form-card">
    <h1>Masuk</h1>
    <?= view('partials/errors') ?>
    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <label>Email <input type="email" name="email" value="<?= old('email') ?>" required autocomplete="email"></label>
        <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
        <button class="btn btn-lg" type="submit">Masuk</button>
    </form>
    <p class="muted">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></p>
</section>
<?= $this->endSection() ?>
