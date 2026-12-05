<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<form class="panel vstack gap-3 mx-auto" style="max-width:560px" method="post" action="<?= site_url('portal/pengguna/' . ($u['id'] ?? 'baru')) ?>">
    <?= csrf_field() ?>
    <h1 class="h3"><?= $u ? 'Ubah pengguna' : 'Pengguna baru' ?></h1>
    <label>Nama <input name="nama" class="form-control" required maxlength="100" value="<?= esc(old('nama', $u['nama'] ?? '', false)) ?>"></label>
    <label>Email <input type="email" name="email" class="form-control" required value="<?= esc(old('email', $u['email'] ?? '', false)) ?>"></label>
    <label>Role
        <select name="role" class="form-select"><?php foreach (\App\Models\UserModel::ROLE as $v => $t): ?><option value="<?= $v ?>" <?= old('role', $u['role'] ?? 'pelanggan') === $v ? 'selected' : '' ?>><?= $t ?></option><?php endforeach ?></select>
    </label>
    <label>Kata sandi <?= $u ? '(kosongkan bila tidak diganti)' : '' ?> <input type="password" name="sandi" class="form-control" minlength="8" autocomplete="new-password" <?= $u ? '' : 'required' ?>></label>
    <label class="form-check"><input type="checkbox" class="form-check-input" name="aktif" value="1" <?= ($u['aktif'] ?? 1) ? 'checked' : '' ?>> Akun aktif</label>
    <fieldset>
        <legend class="h6">Penugasan acara (khusus Petugas Tiket)</legend>
        <?php foreach ($acara as $id => $judul): ?>
            <label class="form-check d-block"><input type="checkbox" class="form-check-input" name="acara[]" value="<?= $id ?>" <?= in_array($id, $tugas) ? 'checked' : '' ?>> <?= esc($judul) ?></label>
        <?php endforeach ?>
    </fieldset>
    <button class="btn btn-aksen">Simpan</button>
</form>
<?= $this->endSection() ?>
