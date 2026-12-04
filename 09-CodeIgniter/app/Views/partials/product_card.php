<article class="card">
    <div class="card-icon" aria-hidden="true"><?= esc($p['icon']) ?></div>
    <h3><?= esc($p['name']) ?></h3>
    <p class="muted"><?= esc($p['description']) ?></p>
    <div class="card-foot">
        <strong>Rp <?= number_format($p['price'], 0, ',', '.') ?></strong>
        <button class="btn add-to-cart" type="button"
                data-id="<?= esc($p['id'], 'attr') ?>"
                data-name="<?= esc($p['name'], 'attr') ?>"
                data-price="<?= esc($p['price'], 'attr') ?>">+ Keranjang</button>
    </div>
</article>
