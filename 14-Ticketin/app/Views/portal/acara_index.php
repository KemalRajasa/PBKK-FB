<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<?php $admin = user('role') === 'admin'; $bolehTerbit = $admin || pengaturan('wajib_review') !== '1'; ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h1>Acara</h1>
    <a class="btn btn-aksen" href="<?= site_url('portal/acara/baru') ?>">Acara baru</a>
</div>
<p><?php foreach (['' => 'Semua', 'draf' => 'Draf', 'review' => 'Review', 'terbit' => 'Terbit', 'arsip' => 'Arsip'] as $v => $t): ?><a class="me-3" href="<?= site_url('portal/acara') . ($v ? "?status={$v}" : '') ?>"><?= $t ?></a><?php endforeach ?></p>
<div class="panel table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Acara</th><th>Jadwal</th><th>Terjual</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($acara as $a):
            $aksi = [];
            if ($a['status'] === 'draf' && ! $bolehTerbit) { $aksi['ajukan'] = 'Kirim review'; }
            if ($a['status'] !== 'terbit' && $bolehTerbit) { $aksi['terbitkan'] = 'Terbitkan'; }
            if ($a['status'] === 'review' && $admin) { $aksi['tolak'] = 'Tolak'; }
            if ($a['status'] !== 'arsip') { $aksi['arsipkan'] = 'Arsipkan'; }
            ?>
            <tr>
                <td><?= esc($a['judul']) ?></td><td><?= tgl($a['mulai']) ?></td><td><?= $a['terjual'] ?></td><td><?= lencana($a['status']) ?></td>
                <td class="d-flex flex-wrap gap-1">
                    <a class="btn btn-sm btn-outline-dark" href="<?= site_url("portal/acara/{$a['id']}") ?>">Ubah</a>
                    <a class="btn btn-sm btn-outline-dark" href="<?= site_url("portal/acara/{$a['id']}/tiket") ?>">Tiket</a>
                    <form method="post" action="<?= site_url("portal/acara/{$a['id']}/status") ?>"><?= csrf_field() ?>
                        <?php foreach ($aksi as $v => $t): ?><button class="btn btn-sm btn-aksen" name="aksi" value="<?= $v ?>"><?= $t ?></button><?php endforeach ?>
                    </form>
                    <form method="post" action="<?= site_url("portal/acara/{$a['id']}/hapus") ?>" onsubmit="return confirm('Hapus acara ini?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                </td>
            </tr>
        <?php endforeach ?>
        <?php if (! $acara): ?><tr><td colspan="5">Belum ada acara.</td></tr><?php endif ?>
        </tbody>
    </table>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
