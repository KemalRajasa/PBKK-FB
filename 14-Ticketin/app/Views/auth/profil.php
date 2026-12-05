<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<form class="panel vstack gap-3 mx-auto" style="max-width:480px" method="post" action="<?= site_url('profil') ?>">
    <?= csrf_field() ?>
    <h1 class="h3">Profil</h1>
    <p class="mb-0"><?= esc(user('email')) ?> · <?= \App\Models\UserModel::ROLE[user('role')] ?></p>
    <label>Nama <input name="nama" class="form-control" required maxlength="100" value="<?= esc(old('nama', user('nama'), false)) ?>"></label>
    <fieldset class="vstack gap-2">
        <legend class="h6">Ganti kata sandi (opsional)</legend>
        <label>Kata sandi lama <input type="password" name="sandi_lama" class="form-control" autocomplete="current-password"></label>
        <label>Kata sandi baru <input type="password" name="sandi" class="form-control" minlength="8" autocomplete="new-password"></label>
        <label>Ulangi <input type="password" name="ulangi" class="form-control" autocomplete="new-password"></label>
    </fieldset>
    <button class="btn btn-aksen">Simpan</button>
</form>
<?= $this->endSection() ?>
