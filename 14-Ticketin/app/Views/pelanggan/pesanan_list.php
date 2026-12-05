<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Riwayat Pesanan</h1>
<div class="panel table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Kode</th><th>Acara</th><th>Tiket</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($pesanan as $p): ?>
            <tr><td><a href="<?= site_url("pesanan/{$p['kode']}") ?>"><?= esc($p['kode']) ?></a></td><td><?= esc($p['judul']) ?></td><td><?= $p['jumlah_tiket'] ?></td><td><?= rupiah($p['total']) ?></td><td><?= lencana($p['status']) ?></td></tr>
        <?php endforeach ?>
        <?php if (! $pesanan): ?><tr><td colspan="5">Belum ada pesanan.</td></tr><?php endif ?>
        </tbody>
    </table>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
