<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="form-card">
    <h1>Daftar Akun</h1>
    <?= view('partials/errors') ?>
    <form action="<?= site_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <label>Nama <input name="name" value="<?= old('name') ?>" required autocomplete="name"></label>
        <label>Email <input type="email" name="email" value="<?= old('email') ?>" required autocomplete="email"></label>
        <label>Password <input type="password" name="password" required minlength="6" autocomplete="new-password"></label>
        <label>Ulangi Password <input type="password" name="password_confirm" required minlength="6" autocomplete="new-password"></label>
        <button class="btn btn-lg" type="submit">Daftar</button>
    </form>
    <p class="muted">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
</section>
<?= $this->endSection() ?>
