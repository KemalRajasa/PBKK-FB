// Client-side cart in localStorage (same approach as the reference post; nothing is stored on the server).
const KEY = 'kopikita-cart';
const rupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');

function load() {
    try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch { return []; }
}

function save(items) {
    localStorage.setItem(KEY, JSON.stringify(items));
    render();
}

function changeQty(id, delta) {
    save(load()
        .map((it) => (it.id === id ? { ...it, qty: it.qty + delta } : it))
        .filter((it) => it.qty > 0));
}

function render() {
    const items = load();
    document.getElementById('cart-count').textContent = items.reduce((s, it) => s + it.qty, 0);

    const list = document.getElementById('cart-items');
    if (!list) return;

    list.replaceChildren(...items.map((it) => {
        const row = document.createElement('div');
        row.className = 'cart-row';
        const name = document.createElement('span');
        name.textContent = it.name;
        const minus = Object.assign(document.createElement('button'), { textContent: '−', ariaLabel: 'Kurangi ' + it.name });
        minus.onclick = () => changeQty(it.id, -1);
        const plus = Object.assign(document.createElement('button'), { textContent: '+', ariaLabel: 'Tambah ' + it.name });
        plus.onclick = () => changeQty(it.id, 1);
        const qty = document.createElement('span');
        qty.textContent = `${it.qty} × ${rupiah(it.price)}`;
        row.append(name, minus, qty, plus);
        return row;
    }));
    if (items.length === 0) list.textContent = 'Keranjang masih kosong.';

    document.getElementById('cart-total').textContent = rupiah(items.reduce((s, it) => s + it.price * it.qty, 0));
}

document.querySelectorAll('.add-to-cart').forEach((btn) => btn.addEventListener('click', () => {
    const { id, name, price } = btn.dataset;
    const items = load();
    if (items.some((it) => it.id === id)) {
        changeQty(id, 1);
    } else {
        save([...items, { id, name, price: Number(price), qty: 1 }]);
    }
    btn.textContent = '✓ Ditambahkan';
    setTimeout(() => { btn.textContent = '+ Keranjang'; }, 1000);
}));

document.getElementById('cart-clear')?.addEventListener('click', () => save([]));

render();
