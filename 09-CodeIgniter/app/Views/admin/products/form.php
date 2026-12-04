<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="form-card">
    <h1><?= esc($title) ?></h1>
    <?= view('partials/errors') ?>
    <form action="<?= site_url(isset($product) ? 'admin/products/' . $product['id'] : 'admin/products') ?>" method="post">
        <?= csrf_field() ?>
        <label>Kategori
            <select name="category" required>
                <?php foreach (\App\Controllers\Pages::CATEGORIES as $slug => $label): ?>
                    <option value="<?= esc($slug, 'attr') ?>" <?= old('category', $product['category'] ?? '', false) === $slug ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach ?>
            </select>
        </label>
        <label>Nama <input name="name" value="<?= old('name', $product['name'] ?? '') ?>" required maxlength="100"></label>
        <label>Deskripsi <input name="description" value="<?= old('description', $product['description'] ?? '') ?>" required maxlength="255"></label>
        <label>Harga (Rp) <input type="number" name="price" value="<?= old('price', $product['price'] ?? '') ?>" required min="1" max="10000000" step="1"></label>
        <label>Ikon (emoji) <input name="icon" value="<?= old('icon', $product['icon'] ?? '') ?>" required maxlength="10" placeholder="☕"></label>
        <button class="btn btn-lg" type="submit">Simpan</button>
    </form>
    <p><a href="<?= site_url('admin/products') ?>">← Kembali ke daftar</a></p>
</section>
<?= $this->endSection() ?>
