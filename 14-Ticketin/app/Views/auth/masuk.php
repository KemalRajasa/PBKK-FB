<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<form class="panel vstack gap-3 mx-auto" style="max-width:420px" method="post" action="<?= site_url('masuk') ?>">
    <?= csrf_field() ?>
    <h1 class="h3">Masuk</h1>
    <label>Email <input type="email" name="email" class="form-control" required autocomplete="username" value="<?= esc(old('email', '', false)) ?>"></label>
    <label>Kata sandi <input type="password" name="sandi" class="form-control" required autocomplete="current-password"></label>
    <button class="btn btn-aksen">Masuk</button>
    <div><a href="<?= site_url('lupa') ?>">Lupa kata sandi?</a> · <a href="<?= site_url('daftar') ?>">Daftar</a></div>
</form>
<?= $this->endSection() ?>
