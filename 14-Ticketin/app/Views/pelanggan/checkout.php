<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Checkout</h1>
<p><?= esc($acara['judul']) ?> · <?= tgl($acara['mulai']) ?></p>
<form class="row g-4" method="post" action="<?= site_url("acara/{$acara['id']}/pesan") ?>">
    <?= csrf_field() ?>
    <div class="col-lg-7 vstack gap-3">
        <fieldset class="panel vstack gap-2">
            <legend class="h5">Data pemesan</legend>
            <label>Nama <input name="nama" class="form-control" required maxlength="100" value="<?= esc(old('nama', user('nama'), false)) ?>"></label>
            <label>Email <input type="email" name="email" class="form-control" required value="<?= esc(old('email', user('email'), false)) ?>"></label>
            <label>Nomor HP <input type="tel" name="hp" class="form-control" required pattern="[0-9+]{8,16}" value="<?= esc(old('hp', '', false)) ?>"></label>
        </fieldset>
        <fieldset class="panel vstack gap-2">
            <legend class="h5">Nama peserta</legend>
            <?php foreach ($tiket as $t): ?>
                <input type="hidden" name="jumlah[<?= $t['id'] ?>]" value="<?= $jumlah[$t['id']] ?>">
                <?php for ($i = 0; $i < $jumlah[$t['id']]; $i++): ?>
                    <label><?= esc($t['nama']) ?> #<?= $i + 1 ?>
                        <input name="peserta[<?= $t['id'] ?>][]" class="form-control" required maxlength="100" value="<?= esc(old("peserta.{$t['id']}.{$i}", '', false)) ?>">
                    </label>
                <?php endfor ?>
            <?php endforeach ?>
        </fieldset>
    </div>
    <div class="col-lg-5">
        <div class="panel vstack gap-2">
            <h2 class="h5">Tagihan</h2>
            <?php foreach ($tiket as $t): ?><div class="d-flex justify-content-between"><span><?= esc($t['nama']) ?> × <?= $jumlah[$t['id']] ?></span><span><?= rupiah($t['harga'] * $jumlah[$t['id']]) ?></span></div><?php endforeach ?>
            <div class="d-flex justify-content-between"><span>Biaya layanan</span><span><?= rupiah($biaya) ?></span></div>
            <div class="d-flex justify-content-between border-top pt-2"><strong>Total</strong><strong><?= rupiah($total + $biaya) ?></strong></div>
            <label>Metode pembayaran
                <select name="metode" class="form-select">
                    <?php foreach (\App\Libraries\Pemesanan::METODE as $v => $teks): ?><option value="<?= $v ?>" <?= old('metode') === $v ? 'selected' : '' ?>><?= $teks ?></option><?php endforeach ?>
                </select>
            </label>
            <button class="btn btn-aksen">Buat pesanan</button>
            <small class="text-muted">Tiket ditahan selama <?= (int) pengaturan('batas_bayar_menit') ?> menit.</small>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
