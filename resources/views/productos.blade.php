<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<h1 class="titulo">Carrito de <span>compras</span></h1>

<div class="layout">

    {{-- PANEL IZQUIERDO: PRODUCTOS --}}
    <div class="productos-panel">
        <p class="productos-label">Productos disponibles</p>

        @if($products->isEmpty())
            <div class="empty-productos">
                <p>No hay productos disponibles.</p>
            </div>
        @else
            <div class="productos">
                @foreach ($products as $product)
                    <div class="card-producto">
                        <div class="img-container">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTkmUUGH23E8mIL0t2HyqXVC0lSWmXjsK7Rbw&s" alt="{{ $product->name }}">
                        </div>
                        <div class="card-info">
                            <h3>{{ $product->name }}</h3>
                            <p class="precio">${{ number_format($product->price, 2) }}</p>
                            <button onclick='agregarAlCarrito(@json($product))'>+ Añadir</button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- PANEL DERECHO: CARRITO --}}
    <div class="carrito-panel">
        <div class="carrito-header">
            <div class="carrito-label">Tu carrito</div>
            <div class="carrito-count" id="carrito-count">0 productos</div>
        </div>

        <div id="carrito"></div>

        <div id="total-panel">
            <div class="total-row">
                <span class="total-label">Total</span>
                <span class="total-amount" id="total-amount">$0.00</span>
            </div>
            <a href="/checkout" class="btn-checkout">Continuar al pago →</a>
        </div>
    </div>

</div>

<style>
*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: #0d0d0f;
    color: #e8e6e1;
    min-height: 100vh;
}

/* ── HEADER ── */
.titulo {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 22px;
    letter-spacing: -0.5px;
    text-align: center;
    padding: 24px 20px 20px;
    color: #f0ede8;
    border-bottom: 1px solid #1e1e22;
    background: #0d0d0f;
}

.titulo span {
    color: #e8783a;
}

/* ── LAYOUT GRID ── */
.layout {
    display: grid;
    grid-template-columns: 1fr 320px;
    min-height: calc(100vh - 65px);
}

@media (max-width: 768px) {
    .layout {
        grid-template-columns: 1fr;
    }
    .carrito-panel {
        border-right: none;
        border-top: 1px solid #1e1e22;
    }
}

/* ── PANEL PRODUCTOS ── */
.productos-panel {
    padding: 20px;
    border-right: 1px solid #1e1e22;
}

.productos-label {
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #5a5a6a;
    margin-bottom: 16px;
}

.empty-productos {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 200px;
    color: #3a3a46;
    font-size: 14px;
}

.productos {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 12px;
}

/* ── CARD PRODUCTO ── */
.card-producto {
    background: #141418;
    border: 1px solid #1e1e26;
    border-radius: 12px;
    overflow: hidden;
    transition: border-color 0.2s, transform 0.2s;
}

.card-producto:hover {
    border-color: rgba(232, 120, 58, 0.3);
    transform: translateY(-2px);
}

.img-container {
    width: 100%;
    height: 130px;
    background: #1a1a20;
    overflow: hidden;
}

.img-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.9);
    transition: filter 0.2s;
}

.card-producto:hover .img-container img {
    filter: brightness(1.05);
}

.card-info {
    padding: 10px 12px 12px;
}

.card-producto h3 {
    font-family: 'Syne', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: #c8c5bf;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.precio {
    font-size: 15px;
    font-weight: 500;
    color: #e8783a;
    margin-bottom: 10px;
}

.card-producto button {
    width: 100%;
    background: transparent;
    border: 1px solid #2a2a34;
    color: #9d9ba6;
    padding: 7px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    letter-spacing: 0.3px;
    transition: background 0.2s, border-color 0.2s, color 0.2s;
}

.card-producto button:hover {
    background: #e8783a;
    border-color: #e8783a;
    color: #fff;
}

/* ── PANEL CARRITO ── */
.carrito-panel {
    background: #0f0f13;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
}

.carrito-header {
    padding: 20px 20px 14px;
    border-bottom: 1px solid #1e1e22;
}

.carrito-label {
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #5a5a6a;
    margin-bottom: 4px;
}

.carrito-count {
    font-family: 'Syne', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: #f0ede8;
}

#carrito {
    flex: 1;
    padding: 12px 16px;
    overflow-y: auto;
}

/* ── CARD ÍTEM EN CARRITO ── */
.card {
    background: #141418;
    border: 1px solid #1e1e26;
    border-radius: 10px;
    padding: 12px;
    margin-bottom: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.card-left {
    flex: 1;
    min-width: 0;
}

.nombre {
    font-size: 13px;
    font-weight: 500;
    color: #c8c5bf;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 2px;
}

.card .precio {
    font-size: 12px;
    color: #5a5a6a;
    margin-bottom: 2px;
    font-weight: 400;
}

.subtotal {
    font-size: 13px;
    font-weight: 500;
    color: #e8783a;
}

/* ── CONTROLES ── */
.controls {
    display: flex;
    align-items: center;
    gap: 5px;
    flex-shrink: 0;
}

.controls span {
    font-size: 14px;
    font-weight: 600;
    min-width: 18px;
    text-align: center;
    color: #f0ede8;
}

.btn-ctrl {
    width: 26px;
    height: 26px;
    border: 1px solid #2a2a34;
    background: transparent;
    color: #9d9ba6;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: border-color 0.15s, color 0.15s, background 0.15s;
    font-family: 'DM Sans', sans-serif;
    line-height: 1;
}

.btn-ctrl:hover {
    border-color: #e8783a;
    color: #e8783a;
}

.btn-del {
    border-color: #2a1a1a;
    color: #6a3a3a;
}

.btn-del:hover {
    border-color: #e85050;
    color: #e85050;
    background: #1a0d0d;
}

/* ── ESTADO VACÍO ── */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 200px;
    color: #3a3a46;
    gap: 8px;
}

.empty-icon { font-size: 28px; }
.empty-text { font-size: 13px; }

/* ── PANEL TOTAL ── */
#total-panel {
    padding: 16px;
    border-top: 1px solid #1e1e22;
    background: #0f0f13;
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 14px;
}

.total-label {
    font-size: 11px;
    color: #5a5a6a;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.total-amount {
    font-family: 'Syne', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: #f0ede8;
}

/* ── BOTÓN CHECKOUT ── */
.btn-checkout {
    display: block;
    width: 100%;
    background: #e8783a;
    color: #fff;
    border: none;
    padding: 13px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    font-family: 'Syne', sans-serif;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    letter-spacing: 0.3px;
    transition: background 0.2s, transform 0.1s;
}

.btn-checkout:hover { background: #d4662a; }
.btn-checkout:active { transform: scale(0.98); }
</style>

<script>
let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

mostrarCarrito();

function agregarAlCarrito(product) {
    let pos = carrito.findIndex(item => Number(item.id) === Number(product.id));
    if (pos === -1) {
        product.cantidad = 1;
        carrito.push(product);
    } else {
        carrito[pos].cantidad++;
    }
    guardar();
}

function sumar(id) {
    let item = carrito.find(p => Number(p.id) === Number(id));
    if (item) { item.cantidad++; guardar(); }
}

function restar(id) {
    let index = carrito.findIndex(p => Number(p.id) === Number(id));
    if (index !== -1) {
        carrito[index].cantidad--;
        if (carrito[index].cantidad <= 0) carrito.splice(index, 1);
        guardar();
    }
}

function eliminar(id) {
    carrito = carrito.filter(p => Number(p.id) !== Number(id));
    guardar();
}

function guardar() {
    localStorage.setItem('carrito', JSON.stringify(carrito));
    mostrarCarrito();
}

function mostrarCarrito() {
    const div = document.getElementById('carrito');
    let total = 0;
    let html = '';

    if (carrito.length === 0) {
        html = `
            <div class="empty-state">
                <div class="empty-icon">○</div>
                <div class="empty-text">Tu carrito está vacío</div>
            </div>`;
    } else {
        carrito.forEach(item => {
            const subtotal = item.price * item.cantidad;
            total += subtotal;
            html += `
                <div class="card">
                    <div class="card-left">
                        <div class="nombre">${item.name}</div>
                        <div class="precio">$${parseFloat(item.price).toFixed(2)} c/u</div>
                        <div class="subtotal">$${subtotal.toFixed(2)}</div>
                    </div>
                    <div class="controls">
                        <button class="btn-ctrl btn-del" onclick="eliminar(${item.id})">✕</button>
                        <button class="btn-ctrl" onclick="restar(${item.id})">−</button>
                        <span>${item.cantidad}</span>
                        <button class="btn-ctrl" onclick="sumar(${item.id})">+</button>
                    </div>
                </div>`;
        });
    }

    div.innerHTML = html;

    document.getElementById('total-amount').textContent = '$' + total.toFixed(2);

    const totalItems = carrito.reduce((acc, i) => acc + i.cantidad, 0);
    document.getElementById('carrito-count').textContent =
        totalItems + (totalItems === 1 ? ' producto' : ' productos');
}
</script>