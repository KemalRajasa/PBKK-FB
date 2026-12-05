<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Pembayaran</h1>
<div class="panel table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Pesanan</th><th>Acara</th><th>Metode</th><th>No. bayar</th><th>Total</th><th>Status</th><th>Verifikasi</th></tr></thead>
        <tbody>
        <?php foreach ($pesanan as $p): ?>
            <tr>
                <td><?= esc($p['kode']) ?></td><td><?= esc($p['judul']) ?></td><td><?= \App\Libraries\Pemesanan::METODE[$p['metode']] ?></td><td><?= esc($p['no_bayar']) ?></td><td><?= rupiah($p['total']) ?></td><td><?= lencana($p['status']) ?></td>
                <td>
                    <?php if (in_array($p['status'], ['menunggu', 'kedaluwarsa'], true)): ?>
                        <form method="post" action="<?= site_url("portal/pembayaran/{$p['id']}/verifikasi") ?>" onsubmit="return confirm('Dana sudah diterima? Pesanan akan ditandai lunas.')"><?= csrf_field() ?><button class="btn btn-sm btn-aksen">Verifikasi manual</button></form>
                    <?php else: ?><?= esc($p['verifikasi'] ?? '-') ?><?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $pager->links() ?>
<h2 class="h4 mt-4">Log callback (30 terakhir)</h2>
<div class="panel table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Waktu</th><th>Signature</th><th>Hasil</th><th>Payload</th></tr></thead>
        <tbody>
        <?php foreach ($log as $l): ?><tr><td><?= tgl($l['created_at']) ?></td><td><?= $l['sah'] ? 'sah' : 'TIDAK SAH' ?></td><td><?= lencana($l['hasil']) ?></td><td><code class="text-break"><?= esc($l['payload']) ?></code></td></tr><?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
