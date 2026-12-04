<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1>Keranjang</h1>
<div id="cart-items" class="cart"></div>
<p class="cart-total">Total: <strong id="cart-total">Rp 0</strong></p>
<button id="cart-clear" class="btn btn-ghost" type="button">Kosongkan</button>
<?= $this->endSection() ?>
