<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<div class="d-flex justify-content-between align-items-center"><h1>Pengguna</h1><a class="btn btn-aksen" href="<?= site_url('portal/pengguna/baru') ?>">Tambah pengguna</a></div>
<div class="panel table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Akun</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($pengguna as $u): ?>
            <tr><td><?= esc($u['nama']) ?></td><td><?= esc($u['email']) ?></td><td><?= \App\Models\UserModel::ROLE[$u['role']] ?></td><td><?= $u['aktif'] ? 'Aktif' : 'Nonaktif' ?></td><td><a href="<?= site_url("portal/pengguna/{$u['id']}") ?>">Ubah</a></td></tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
