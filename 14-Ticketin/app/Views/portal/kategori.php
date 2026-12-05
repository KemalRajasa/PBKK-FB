<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Kategori acara</h1>
<form class="panel d-flex gap-2 mb-3" method="post" action="<?= site_url('portal/kategori') ?>"><?= csrf_field() ?>
    <input name="nama" class="form-control" required maxlength="60" aria-label="Nama kategori baru" placeholder="Kategori baru"><button class="btn btn-aksen">Tambah</button>
</form>
<div class="panel vstack gap-2">
    <?php foreach ($kategori as $k): ?>
        <div class="d-flex gap-2">
            <form class="d-flex gap-2 flex-grow-1" method="post" action="<?= site_url("portal/kategori/{$k['id']}") ?>"><?= csrf_field() ?>
                <input name="nama" class="form-control" required maxlength="60" aria-label="Nama kategori" value="<?= esc($k['nama']) ?>"><button class="btn btn-outline-dark">Simpan</button>
            </form>
            <form method="post" action="<?= site_url("portal/kategori/{$k['id']}/hapus") ?>" onsubmit="return confirm('Hapus kategori ini?')"><?= csrf_field() ?><button class="btn btn-outline-danger">Hapus</button></form>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
