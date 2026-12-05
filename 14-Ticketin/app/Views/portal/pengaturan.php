<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<form class="panel vstack gap-3 mx-auto" style="max-width:480px" method="post" action="<?= site_url('portal/pengaturan') ?>">
    <?= csrf_field() ?>
    <h1 class="h3">Pengaturan</h1>
    <label>Biaya layanan per pesanan (Rp) <input type="number" min="0" name="biaya_layanan" class="form-control" required value="<?= esc($nilai['biaya_layanan']) ?>"></label>
    <label>Batas waktu pembayaran (menit) <input type="number" min="1" max="1440" name="batas_bayar_menit" class="form-control" required value="<?= esc($nilai['batas_bayar_menit']) ?>"></label>
    <label>Acara baru wajib disetujui admin
        <select name="wajib_review" class="form-select"><option value="1" <?= $nilai['wajib_review'] === '1' ? 'selected' : '' ?>>Ya</option><option value="0" <?= $nilai['wajib_review'] === '0' ? 'selected' : '' ?>>Tidak</option></select>
    </label>
    <button class="btn btn-aksen">Simpan</button>
</form>
<?= $this->endSection() ?>
