<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="form-card">
    <h1>Hubungi Kami</h1>
    <?= view('partials/errors') ?>
    <form action="<?= site_url('contact') ?>" method="post">
        <?= csrf_field() ?>
        <label>Nama <input name="name" value="<?= old('name') ?>" required maxlength="100"></label>
        <label>Email <input type="email" name="email" value="<?= old('email') ?>" required></label>
        <label>No. WhatsApp <input name="whatsapp" value="<?= old('whatsapp') ?>" inputmode="tel" placeholder="08xxxxxxxxxx"></label>
        <label>Topik
            <select name="topic" required>
                <?php foreach (['Pesanan', 'Reservasi', 'Kerja Sama', 'Lainnya'] as $t): ?>
                    <option <?= old('topic') === $t ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach ?>
            </select>
        </label>
        <label>Pesan <textarea name="message" rows="5" required minlength="10"><?= old('message') ?></textarea></label>
        <button class="btn btn-lg" type="submit">Kirim</button>
    </form>
</section>
<?= $this->endSection() ?>
