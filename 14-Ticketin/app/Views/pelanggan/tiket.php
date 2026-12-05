<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<div class="mx-auto" style="max-width:420px">
    <div class="tiket text-center">
        <div class="badan">
            <h1 class="h4"><?= esc($t['judul']) ?></h1>
            <p><?= tgl($t['mulai']) ?><br><?= esc($t['lokasi']) ?>, <?= esc($t['kota']) ?></p>
            <img class="qr" src="<?= qr($t['kode']) ?>" alt="QR Code e-ticket <?= esc($t['kode'], 'attr') ?>">
            <p class="angka fs-5"><?= esc($t['kode']) ?></p>
        </div>
        <div class="sobek"><span><?= esc($t['peserta']) ?> · <?= esc($t['nama_tiket']) ?></span><?= lencana($t['status']) ?></div>
    </div>
    <a class="btn btn-aksen w-100 mt-3" href="<?= site_url("tiket/{$t['kode']}/pdf") ?>">Unduh PDF</a>
</div>
<?= $this->endSection() ?>
