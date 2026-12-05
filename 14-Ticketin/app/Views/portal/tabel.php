<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1><?= esc($judul) ?></h1>
<?php if (empty($tanpaCari)): ?>
    <form method="get" class="d-flex gap-2 mb-3" role="search"><input type="search" name="q" class="form-control w-auto" aria-label="Cari" value="<?= esc((string) service('request')->getGet('q')) ?>"><button class="btn btn-aksen">Cari</button></form>
<?php endif ?>
<div class="panel table-responsive">
    <?php if (! $baris): ?>
        <p class="mb-0">Belum ada data.</p>
    <?php else: ?>
        <table class="table align-middle mb-0">
            <thead><tr><?php foreach (array_keys($baris[0]) as $k): ?><th><?= esc(ucwords(str_replace('_', ' ', $k))) ?></th><?php endforeach ?></tr></thead>
            <tbody>
            <?php foreach ($baris as $b): ?>
                <tr><?php foreach ($b as $k => $v): ?><td><?= match ($k) {
                    'status'                       => lencana($v),
                    'total'                        => rupiah($v),
                    'dipesan', 'waktu', 'check_in' => tgl($v),
                    default                        => esc($v),
                } ?></td><?php endforeach ?></tr>
            <?php endforeach ?>
            </tbody>
        </table>
    <?php endif ?>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
