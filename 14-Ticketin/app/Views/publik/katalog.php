<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1 class="mb-3">Cari acara, amankan tiketmu</h1>
<div class="row g-4">
    <form id="filter" class="col-lg-3" method="get" action="<?= site_url('/') ?>">
        <div class="panel vstack gap-3">
            <label>Cari
                <input type="search" name="q" class="form-control" value="<?= esc($filter['q'] ?? '') ?>" placeholder="Judul atau lokasi">
            </label>
            <label>Kategori
                <select name="kategori" class="form-select">
                    <option value="">Semua</option>
                    <?php foreach ($kategori as $k): ?><option value="<?= $k['id'] ?>" <?= ($filter['kategori'] ?? '') == $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option><?php endforeach ?>
                </select>
            </label>
            <label>Kota
                <select name="kota" class="form-select">
                    <option value="">Semua</option>
                    <?php foreach ($kota as $k): ?><option <?= ($filter['kota'] ?? '') === $k ? 'selected' : '' ?>><?= esc($k) ?></option><?php endforeach ?>
                </select>
            </label>
            <label>Waktu
                <select name="waktu" class="form-select">
                    <?php foreach (['' => 'Kapan saja', 'minggu' => '7 hari ke depan', 'bulan' => '30 hari ke depan'] as $v => $t): ?><option value="<?= $v ?>" <?= ($filter['waktu'] ?? '') === $v ? 'selected' : '' ?>><?= $t ?></option><?php endforeach ?>
                </select>
            </label>
            <label>Harga maksimal (Rp)
                <input type="number" name="maks" min="0" step="5000" class="form-control" value="<?= esc($filter['maks'] ?? '') ?>">
            </label>
            <label class="form-check"><input type="checkbox" class="form-check-input" name="gratis" value="1" <?= empty($filter['gratis']) ? '' : 'checked' ?>> Hanya acara gratis</label>
            <label>Urutkan
                <select name="urut" class="form-select">
                    <?php foreach (\App\Models\AcaraModel::URUTAN as $v => $t): ?><option value="<?= $v ?>" <?= ($filter['urut'] ?? '') === $v ? 'selected' : '' ?>><?= $t ?></option><?php endforeach ?>
                </select>
            </label>
            <noscript><button class="btn btn-aksen">Terapkan</button></noscript>
            <a href="<?= site_url('/') ?>">Hapus filter</a>
        </div>
    </form>
    <section class="col-lg-9" aria-label="Daftar acara">
        <?php if (! $acara): ?><p class="panel">Tidak ada acara yang cocok.</p><?php endif ?>
        <div class="row g-3">
            <?php foreach ($acara as $a): ?>
                <div class="col-sm-6 col-xl-4">
                    <a class="tiket" href="<?= site_url("acara/{$a['id']}") ?>">
                        <?php if ($a['poster']): ?><img class="gambar" loading="lazy" src="<?= base_url('uploads/poster/' . $a['poster']) ?>" alt="Poster <?= esc($a['judul'], 'attr') ?>"><?php else: ?><div class="gambar"></div><?php endif ?>
                        <div class="badan">
                            <small class="text-uppercase text-muted"><?= esc($a['kategori']) ?></small>
                            <h2 class="h5 mt-1"><?= esc($a['judul']) ?></h2>
                            <div><?= tgl($a['mulai']) ?></div>
                            <div class="text-muted"><?= esc($a['lokasi']) ?>, <?= esc($a['kota']) ?></div>
                        </div>
                        <div class="sobek"><span>Mulai</span><span><?= $a['harga_min'] === null ? 'Belum dijual' : rupiah($a['harga_min']) ?></span></div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
        <?= $pager->links() ?>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script>
    // filter langsung diterapkan begitu nilainya berubah
    document.getElementById('filter').addEventListener('change', e => e.currentTarget.requestSubmit());
</script>
<?= $this->endSection() ?>
