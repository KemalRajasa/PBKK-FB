<?= $this->extend('layout') ?>
<?= $this->section('isi') ?>
<h1>Check-in</h1>
<p><?= esc($acara['judul']) ?> · hadir <strong id="rekap"><?= $rekap['hadir'] ?> / <?= $rekap['terbit'] ?></strong></p>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="panel">
            <div id="kamera"></div>
            <button type="button" id="mulai" class="btn btn-outline-dark mb-3">Nyalakan kamera</button>
            <form id="form" class="d-flex gap-2"><?= csrf_field() ?>
                <input name="kode" class="form-control" required maxlength="64" placeholder="ETK-XXXX-XXXX-XXXX-XXXX" aria-label="Kode e-ticket" autocomplete="off"><button class="btn btn-aksen">Periksa</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div id="hasil" class="alert d-none" role="alert" aria-live="assertive"></div>
        <div class="panel">
            <h2 class="h5">Riwayat pindai</h2>
            <ul id="riwayat" class="list-unstyled mb-0">
                <?php foreach ($riwayat as $r): ?><li><?= date('H.i', strtotime($r['created_at'])) ?> · <?= esc($r['kode']) ?> <?= lencana($r['hasil']) ?></li><?php endforeach ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const form = document.getElementById('form');
    const kotak = document.getElementById('hasil');
    let sibuk = false;

    async function periksa(kode) {
        if (sibuk) return;
        sibuk = true;
        const data = new FormData(form);
        data.set('kode', kode);
        try {
            const res = await fetch(location.href, { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(res.status);
            const h = await res.json();
            form.csrf_test_name.value = h.csrf;
            kotak.className = 'alert alert-' + (h.hasil === 'berhasil' ? 'success' : 'danger');
            kotak.textContent = h.label + (h.peserta ? ': ' + h.peserta : '');
            document.getElementById('rekap').textContent = h.rekap.hadir + ' / ' + h.rekap.terbit;
            const li = document.createElement('li');
            li.textContent = kode + ' · ' + h.label;
            document.getElementById('riwayat').prepend(li);
            form.kode.value = '';
        } catch (e) {
            kotak.className = 'alert alert-warning';
            kotak.textContent = 'Gagal memeriksa tiket. Muat ulang halaman lalu coba lagi.';
        }
        // jeda agar kamera tidak mengirim QR yang sama berkali-kali
        setTimeout(() => sibuk = false, 2000);
    }

    form.addEventListener('submit', e => { e.preventDefault(); periksa(form.kode.value.trim()); });
    document.getElementById('mulai').addEventListener('click', e => {
        e.target.remove();
        new Html5QrcodeScanner('kamera', { fps: 8, qrbox: 220 }).render(periksa);
    });
</script>
<?= $this->endSection() ?>
