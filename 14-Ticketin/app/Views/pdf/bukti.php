<style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1b1f3b}table{width:100%;border-collapse:collapse}td,th{border:1px solid #999;padding:6px;text-align:left}</style>
<h2>Ticketin - Bukti Transaksi</h2>
<p>Kode: <strong><?= esc($p['kode']) ?></strong><br>
Acara: <?= esc($p['judul']) ?> (<?= tgl($p['mulai']) ?>)<br>
Pemesan: <?= esc($p['nama']) ?>, <?= esc($p['email']) ?>, <?= esc($p['hp']) ?><br>
Metode: <?= \App\Libraries\Pemesanan::METODE[$p['metode']] ?><br>
Dibayar: <?= tgl($p['dibayar_at']) ?></p>
<table>
    <tr><th>Peserta</th><th>Tiket</th><th>Harga</th></tr>
    <?php foreach ($peserta as $e): ?><tr><td><?= esc($e['peserta']) ?></td><td><?= esc($e['nama_tiket']) ?></td><td><?= rupiah($e['harga']) ?></td></tr><?php endforeach ?>
    <tr><td colspan="2">Biaya layanan</td><td><?= rupiah($p['biaya_layanan']) ?></td></tr>
    <tr><th colspan="2">Total</th><th><?= rupiah($p['total']) ?></th></tr>
</table>
