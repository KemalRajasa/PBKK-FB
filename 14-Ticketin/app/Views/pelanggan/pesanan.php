<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1><?= esc($p['kode']) ?> <?= lencana($p['status']) ?></h1>
<p><?= esc($p['judul']) ?> · <?= tgl($p['mulai']) ?> · <?= esc($p['lokasi']) ?></p>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel">
            <p class="angka"><?= rupiah($p['total']) ?></p>
            <?php if ($p['status'] === 'menunggu'): ?>
                <p><?= \App\Libraries\Pemesanan::METODE[$p['metode']] ?></p>
                <?php if ($p['metode'] === 'qris'): ?>
                    <img class="qr" src="<?= qr($p['no_bayar']) ?>" alt="Kode QRIS sandbox">
                <?php else: ?>
                    <p class="angka"><?= esc($p['no_bayar']) ?></p>
                <?php endif ?>
                <p role="timer">Bayar sebelum <?= tgl($p['batas_bayar']) ?> (<strong id="sisa" data-detik="<?= max(0, strtotime($p['batas_bayar']) - time()) ?>"></strong>)</p>
                <?php if ($sandbox): ?>
                    <form method="post" action="<?= site_url("pesanan/{$p['kode']}/bayar") ?>"><?= csrf_field() ?><button class="btn btn-aksen">Bayar (simulasi gateway)</button></form>
                <?php endif ?>
            <?php elseif ($p['status'] === 'lunas'): ?>
                <p>Dibayar <?= tgl($p['dibayar_at']) ?></p>
                <a class="btn btn-aksen" href="<?= site_url("pesanan/{$p['kode']}/bukti") ?>">Unduh bukti transaksi (PDF)</a>
            <?php else: ?>
                <p>Batas pembayaran sudah lewat. Silakan pesan lagi.</p>
            <?php endif ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel">
            <h2 class="h5">Peserta</h2>
            <?php foreach ($peserta as $e): ?>
                <div class="d-flex justify-content-between border-top py-2">
                    <span><?= esc($e['peserta']) ?> · <?= esc($e['nama_tiket']) ?></span>
                    <?php if ($e['kode']): ?><a href="<?= site_url("tiket/{$e['kode']}") ?>">Lihat e-ticket</a><?php else: ?><span><?= rupiah($e['harga']) ?></span><?php endif ?>
                </div>
            <?php endforeach ?>
            <div class="d-flex justify-content-between border-top py-2"><span>Biaya layanan</span><span><?= rupiah($p['biaya_layanan']) ?></span></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script>
    const el = document.getElementById('sisa');
    if (el) {
        const akhir = Date.now() + el.dataset.detik * 1000;
        const tik = () => {
            const s = Math.max(0, Math.round((akhir - Date.now()) / 1000));
            el.textContent = Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0');
            if (s === 0) { clearInterval(jam); setTimeout(() => location.reload(), 1500); }
        };
        const jam = setInterval(tik, 1000);
        tik();
    }
</script>
<?= $this->endSection() ?>
