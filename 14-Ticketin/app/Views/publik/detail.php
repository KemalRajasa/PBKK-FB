<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<div class="row g-4">
    <article class="col-lg-7">
        <?php if ($acara['poster']): ?><img class="img-fluid rounded mb-3" src="<?= base_url('uploads/poster/' . $acara['poster']) ?>" alt="Poster <?= esc($acara['judul'], 'attr') ?>"><?php endif ?>
        <small class="text-uppercase text-muted"><?= esc($acara['kategori']) ?></small>
        <h1><?= esc($acara['judul']) ?></h1>
        <p><strong><?= tgl($acara['mulai']) ?></strong> sampai <?= tgl($acara['selesai']) ?><br>
            <?= esc($acara['lokasi']) ?>, <?= esc($acara['kota']) ?><br>
            Diselenggarakan oleh <?= esc($acara['penyelenggara']) ?></p>
        <p style="white-space:pre-line"><?= esc($acara['deskripsi']) ?></p>
    </article>
    <form class="col-lg-5" method="get" action="<?= site_url("acara/{$acara['id']}/pesan") ?>">
        <div class="panel">
            <h2 class="h4">Pilih tiket</h2>
            <?php if ($selesai): ?><p>Acara sudah selesai.</p><?php endif ?>
            <?php foreach ($tiket as $t): $status = model('TiketModel')->statusJual($t); $sisa = \App\Models\TiketModel::sisa($t); ?>
                <div class="d-flex justify-content-between align-items-center border-top py-3 gap-3">
                    <div>
                        <strong><?= esc($t['nama']) ?></strong><br><?= rupiah($t['harga']) ?>
                        <div class="small text-muted">Sisa <?= $sisa ?> · maks <?= $t['maks'] ?> per pesanan</div>
                    </div>
                    <?php if (! $selesai && $status === 'dijual'): ?>
                        <input type="number" class="form-control w-25 jumlah" name="jumlah[<?= $t['id'] ?>]" value="0" min="0" max="<?= min($t['maks'], $sisa) ?>" data-harga="<?= $t['harga'] ?>" aria-label="Jumlah tiket <?= esc($t['nama'], 'attr') ?>">
                    <?php else: ?><span class="badge text-bg-secondary"><?= esc($status) ?></span><?php endif ?>
                </div>
            <?php endforeach ?>
            <p class="d-flex justify-content-between border-top pt-3"><span>Subtotal</span><strong id="subtotal">Rp0</strong></p>
            <?php if (! $selesai): ?><button class="btn btn-aksen w-100">Pesan sekarang</button><?php endif ?>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script>
    document.addEventListener('input', () => {
        const total = [...document.querySelectorAll('.jumlah')].reduce((n, i) => n + i.value * i.dataset.harga, 0);
        document.getElementById('subtotal').textContent = 'Rp' + total.toLocaleString('id-ID');
    });
</script>
<?= $this->endSection() ?>
