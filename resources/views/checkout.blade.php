<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<div class="checkout-wrapper">

    <a href="/carrito" class="back-link">← Volver al carrito</a>

    <p class="page-label">Resumen de compra</p>
    <h1 class="page-title"> <span>CHECKOUT🛒</span></h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card-checkout">
        <div class="card-header">
            <div class="card-header-label">Productos en tu pedido</div>
        </div>
        <div class="product-list" id="product-list">
        </div>
    </div>

    <div class="total-card" id="total-card" style="display:none">
        <div class="total-row">
            <span class="total-row-label">Subtotal</span>
            <span class="total-row-val" id="subtotal-val">$0.00</span>
        </div>
        <div class="total-row">
            <span class="total-row-label">Envío</span>
            <span class="total-row-val" style="color:#4caf7a">Gratis</span>
        </div>
        <hr class="divider">
        <div class="total-row">
            <span class="grand-label">Total a pagar</span>
            <span class="grand-amount" id="grand-val">$0.00</span>
        </div>
    </div>

    <form action="/checkout" method="post" id="checkout-form">
        @csrf
        <div id="hidden-inputs"></div>
        <button type="submit" class="btn-checkout">Realizar pedido →</button>
    </form>

    <div class="security-note">
        <svg class="lock-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="11" width="18" height="11" rx="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        Pago seguro · Datos encriptados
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
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 20px;
}

.checkout-wrapper {
    width: 100%;
    max-width: 520px;
}

/* ── BACK LINK ── */
.back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #5a5a6a;
    text-decoration: none;
    margin-bottom: 24px;
    letter-spacing: 0.5px;
    transition: color 0.2s;
}

.back-link:hover {
    color: #e8783a;
}

/* ── ENCABEZADO ── */
.page-label {
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #5a5a6a;
    margin-bottom: 6px;
}

.page-title {
    font-family: 'Syne', sans-serif;
    font-size: 28px;
    font-weight: 700;
    color: #f0ede8;
    margin-bottom: 28px;
    letter-spacing: -0.5px;
}

.page-title span {
    color: #e8783a;
}

/* ── ALERTAS ── */
.alert {
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #0a1f14;
    border: 1px solid #1a4a2a;
    color: #4caf7a;
}

.alert-error {
    background: #1f0a0a;
    border: 1px solid #4a1a1a;
    color: #e85050;
}

/* ── CARD PRODUCTOS ── */
.card-checkout {
    background: #141418;
    border: 1px solid #1e1e26;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 16px;
}

.card-header {
    padding: 16px 20px;
    border-bottom: 1px solid #1e1e22;
}

.card-header-label {
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #5a5a6a;
}

.product-list {
    padding: 8px 0;
}

.product-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 20px;
    border-bottom: 1px solid #1a1a22;
}

.product-item:last-child {
    border-bottom: none;
}

.product-left {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
    min-width: 0;
}

.product-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #e8783a;
    flex-shrink: 0;
}

.product-name {
    font-size: 14px;
    font-weight: 500;
    color: #c8c5bf;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.product-qty {
    font-size: 11px;
    color: #5a5a6a;
    margin-top: 2px;
}

.product-price {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 600;
    color: #f0ede8;
    flex-shrink: 0;
}

/* ── ESTADO VACÍO ── */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 48px 20px;
    gap: 10px;
    color: #3a3a46;
}

.empty-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: 1px solid #2a2a36;
    display: flex;
    align-items: center;
    justify-content: center;
}

.empty-circle svg {
    width: 20px;
    height: 20px;
    stroke: #3a3a46;
    fill: none;
    stroke-width: 1.5;
}

.empty-text {
    font-size: 13px;
}

/* ── CARD TOTAL ── */
.total-card {
    background: #141418;
    border: 1px solid #1e1e26;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 16px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.total-row-label {
    font-size: 13px;
    color: #5a5a6a;
}

.total-row-val {
    font-size: 13px;
    color: #9d9ba6;
}

.divider {
    border: none;
    border-top: 1px solid #1e1e22;
    margin: 14px 0;
}

.grand-label {
    font-size: 13px;
    font-weight: 500;
    color: #f0ede8;
}

.grand-amount {
    font-family: 'Syne', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: #e8783a;
}

/* ── BOTÓN ── */
.btn-checkout {
    display: block;
    width: 100%;
    background: #e8783a;
    color: #fff;
    border: none;
    padding: 15px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 700;
    font-family: 'Syne', sans-serif;
    cursor: pointer;
    text-align: center;
    letter-spacing: 0.3px;
    transition: background 0.2s, transform 0.1s;
}

.btn-checkout:hover { background: #d4662a; }
.btn-checkout:active { transform: scale(0.98); }

/* ── NOTA DE SEGURIDAD ── */
.security-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 14px;
    font-size: 11px;
    color: #3a3a46;
    letter-spacing: 0.5px;
}

.lock-icon {
    width: 12px;
    height: 12px;
    stroke: #3a3a46;
    fill: none;
    stroke-width: 2;
}
</style>

<script>
let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
const list = document.getElementById('product-list');
const totalCard = document.getElementById('total-card');
const subtotalVal = document.getElementById('subtotal-val');
const grandVal = document.getElementById('grand-val');
const hiddenInputs = document.getElementById('hidden-inputs');

if (!carrito || carrito.length === 0) {
    list.innerHTML = `
        <div class="empty-state">
            <div class="empty-circle">
                <svg viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            </div>
            <div class="empty-text">No hay productos en el carrito</div>
        </div>`;
} else {
    let total = 0;

    carrito.forEach(product => {
        const subtotal = product.cantidad * product.price;
        total += subtotal;

        list.innerHTML += `
            <div class="product-item">
                <div class="product-left">
                    <div class="product-dot"></div>
                    <div>
                        <div class="product-name">${product.name}</div>
                        <div class="product-qty">x${product.cantidad} unidad${product.cantidad > 1 ? 'es' : ''}</div>
                    </div>
                </div>
                <div class="product-price">$${subtotal.toFixed(2)}</div>
            </div>`;

        hiddenInputs.innerHTML += `
            <input type="hidden" name="product_id[]" value="${product.id}">
            <input type="hidden" name="price[]" value="${product.price}">
            <input type="hidden" name="cantidad[]" value="${product.cantidad}">`;
    });

    totalCard.style.display = 'block';
    subtotalVal.textContent = '$' + total.toFixed(2);
    grandVal.textContent = '$' + total.toFixed(2);
}
</script>