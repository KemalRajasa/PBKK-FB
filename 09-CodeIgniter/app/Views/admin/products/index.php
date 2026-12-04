<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1>Kelola Produk</h1>
<p><a class="btn" href="<?= site_url('admin/products/new') ?>">+ Tambah Produk</a></p>

<?php if ($products === []): ?>
    <p class="muted">Belum ada produk.</p>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Ikon</th><th>Nama</th><th>Kategori</th><th>Deskripsi</th><th class="num">Harga</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= esc($p['icon']) ?></td>
                        <td><?= esc($p['name']) ?></td>
                        <td><?= esc(\App\Controllers\Pages::CATEGORIES[$p['category']] ?? $p['category']) ?></td>
                        <td><?= esc($p['description']) ?></td>
                        <td class="num">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                        <td>
                            <div class="actions">
                                <a href="<?= site_url('admin/products/' . $p['id'] . '/edit') ?>" aria-label="Ubah <?= esc($p['name'], 'attr') ?>">Ubah</a>
                                <form action="<?= site_url('admin/products/' . $p['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus produk ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-danger" type="submit" aria-label="Hapus <?= esc($p['name'], 'attr') ?>">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
