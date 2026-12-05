<style>body{font-family:DejaVu Sans,sans-serif;text-align:center;color:#1b1f3b}.kotak{border:2px dashed #1b1f3b;padding:24px;margin:0 90px}</style>
<div class="kotak">
    <h2>Ticketin - E-Ticket</h2>
    <h3><?= esc($t['judul']) ?></h3>
    <p><?= tgl($t['mulai']) ?><br><?= esc($t['lokasi']) ?>, <?= esc($t['kota']) ?></p>
    <img src="<?= qr($t['kode']) ?>" width="220" height="220">
    <h3><?= esc($t['kode']) ?></h3>
    <p><?= esc($t['peserta']) ?><br><?= esc($t['nama_tiket']) ?><br>Pesanan <?= esc($t['kode_pesanan']) ?></p>
</div>
