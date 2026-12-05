<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Laporan</h1>
<form method="get" class="panel row g-3 mb-3 align-items-end">
    <label class="col-md-3">Jenis
        <select name="jenis" class="form-select"><?php foreach (\App\Libraries\Laporan::JENIS as $v => $t): ?><option value="<?= $v ?>" <?= $jenis === $v ? 'selected' : '' ?>><?= $t ?></option><?php endforeach ?></select>
    </label>
    <label class="col-md-3">Acara
        <select name="acara" class="form-select"><option value="">Semua</option><?php foreach ($acara as $id => $j): ?><option value="<?= $id ?>" <?= $filter['acara'] == $id ? 'selected' : '' ?>><?= esc($j) ?></option><?php endforeach ?></select>
    </label>
    <label class="col-md-2">Dari <input type="date" name="dari" class="form-control" value="<?= esc($filter['dari']) ?>"></label>
    <label class="col-md-2">Sampai <input type="date" name="sampai" class="form-control" value="<?= esc($filter['sampai']) ?>"></label>
    <div class="col-md-2"><button class="btn btn-aksen w-100">Tampilkan</button></div>
    <div class="col-12">
        <button class="btn btn-outline-dark btn-sm" name="format" value="csv">Ekspor CSV (Excel)</button>
        <button class="btn btn-outline-dark btn-sm" name="format" value="pdf">Ekspor PDF</button>
    </div>
</form>
<div class="panel table-responsive">
    <table class="table mb-0">
        <thead><tr><?php foreach ($kolom as $k): ?><th><?= esc($k) ?></th><?php endforeach ?></tr></thead>
        <tbody>
        <?php foreach ($baris as $b): ?><tr><?php foreach ($b as $v): ?><td><?= esc($v) ?></td><?php endforeach ?></tr><?php endforeach ?>
        <?php if (! $baris): ?><tr><td colspan="<?= count($kolom) ?>">Tidak ada data pada filter ini.</td></tr><?php endif ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
