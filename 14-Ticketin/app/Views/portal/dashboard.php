<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Dashboard</h1>
<div class="row g-3 mb-3">
    <?php foreach ($statistik as $nama => $nilai): ?>
        <div class="col-6 col-lg-3"><div class="panel h-100"><div><?= $nama ?></div><div class="angka"><?= esc($nilai) ?></div></div></div>
    <?php endforeach ?>
</div>
<div class="row g-3 mb-3">
    <div class="col-lg-8"><div class="panel"><h2 class="h5">Pendapatan harian (14 hari)</h2><canvas id="harian" role="img" aria-label="Grafik pendapatan harian"></canvas></div></div>
    <div class="col-lg-4"><div class="panel"><h2 class="h5">Tiket per kategori acara</h2><canvas id="kategori" role="img" aria-label="Grafik tiket per kategori"></canvas><?php if (! $kategori): ?><p>Belum ada penjualan.</p><?php endif ?></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="panel table-responsive">
        <h2 class="h5">Pesanan terbaru</h2>
        <table class="table mb-0">
            <?php foreach ($terbaru as $p): ?><tr><td><?= esc($p['kode']) ?></td><td><?= esc($p['judul']) ?></td><td><?= rupiah($p['total']) ?></td><td><?= lencana($p['status']) ?></td></tr><?php endforeach ?>
        </table>
    </div></div>
    <div class="col-lg-5"><div class="panel table-responsive">
        <h2 class="h5">Acara terlaris</h2>
        <table class="table mb-0">
            <?php foreach ($laris as $a): ?><tr><td><?= esc($a['judul']) ?></td><td><?= $a['n'] ?> tiket</td><td><?= rupiah($a['total']) ?></td></tr><?php endforeach ?>
        </table>
    </div></div>
</div>
<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<?php $json = static fn ($v) => json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('harian'), {
        type: 'bar',
        data: { labels: <?= $json(array_map(static fn ($d) => date('d/m', strtotime($d)), array_keys($harian))) ?>, datasets: [{ label: 'Rp', data: <?= $json(array_values($harian)) ?>, backgroundColor: '#1b1f3b' }] },
        options: { plugins: { legend: { display: false } } }
    });
    new Chart(document.getElementById('kategori'), {
        type: 'doughnut',
        data: { labels: <?= $json(array_column($kategori, 'nama')) ?>, datasets: [{ data: <?= $json(array_map('intval', array_column($kategori, 'n'))) ?>, backgroundColor: ['#1b1f3b', '#ffb100', '#2a9d8f', '#e76f51', '#7b6d8d', '#8ab17d'] }] }
    });
</script>
<?= $this->endSection() ?>
