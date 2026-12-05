<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<form class="panel vstack gap-3 mx-auto" style="max-width:420px" method="post" action="<?= site_url('reset/' . $token) ?>">
    <?= csrf_field() ?>
    <h1 class="h3">Kata sandi baru</h1>
    <label>Kata sandi (min. 8) <input type="password" name="sandi" class="form-control" required minlength="8" autocomplete="new-password"></label>
    <label>Ulangi <input type="password" name="ulangi" class="form-control" required autocomplete="new-password"></label>
    <button class="btn btn-aksen">Simpan</button>
</form>
<?= $this->endSection() ?>
