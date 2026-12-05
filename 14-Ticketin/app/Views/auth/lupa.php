<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<form class="panel vstack gap-3 mx-auto" style="max-width:420px" method="post" action="<?= site_url('lupa') ?>">
    <?= csrf_field() ?>
    <h1 class="h3">Lupa kata sandi</h1>
    <label>Email <input type="email" name="email" class="form-control" required></label>
    <button class="btn btn-aksen">Kirim tautan reset</button>
</form>
<?= $this->endSection() ?>
