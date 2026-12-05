<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<form class="panel vstack gap-3 mx-auto" style="max-width:420px" method="post" action="<?= site_url('daftar') ?>">
    <?= csrf_field() ?>
    <h1 class="h3">Daftar</h1>
    <label>Nama <input name="nama" class="form-control" required maxlength="100" value="<?= esc(old('nama', '', false)) ?>"></label>
    <label>Email <input type="email" name="email" class="form-control" required value="<?= esc(old('email', '', false)) ?>"></label>
    <label>Kata sandi (min. 8) <input type="password" name="sandi" class="form-control" required minlength="8" autocomplete="new-password"></label>
    <label>Ulangi kata sandi <input type="password" name="ulangi" class="form-control" required autocomplete="new-password"></label>
    <button class="btn btn-aksen">Buat akun</button>
</form>
<?= $this->endSection() ?>
