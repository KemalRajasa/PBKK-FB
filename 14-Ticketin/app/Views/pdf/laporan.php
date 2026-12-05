<style>body{font-family:DejaVu Sans,sans-serif;font-size:10px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #999;padding:4px;text-align:left}</style>
<h2>Ticketin - Laporan <?= esc($judul) ?></h2>
<p>Periode: <?= $filter['dari'] ? tgl($filter['dari'], false) : 'awal' ?> sampai <?= $filter['sampai'] ? tgl($filter['sampai'], false) : 'sekarang' ?>. Dicetak <?= tgl(date('Y-m-d H:i:s')) ?>.</p>
<table>
    <tr><?php foreach ($kolom as $k): ?><th><?= esc($k) ?></th><?php endforeach ?></tr>
    <?php foreach ($baris as $b): ?><tr><?php foreach ($b as $v): ?><td><?= esc($v) ?></td><?php endforeach ?></tr><?php endforeach ?>
</table>
