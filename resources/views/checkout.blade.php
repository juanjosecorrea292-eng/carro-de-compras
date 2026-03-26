<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', sans-serif;
    }

    body {
        background: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 40px;
        width: 100%;
        max-width: 600px;
    }

    h1 {
        font-size: 28px;
        color: #1a1a2e;
        margin-bottom: 24px;
        border-bottom: 2px solid #f0f2f5;
        padding-bottom: 16px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .product-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
        border-bottom: 1px solid #f0f2f5;
        color: #333;
        font-size: 15px;
    }

    .product-name {
        font-weight: 600;
        color: #1a1a2e;
    }

    .product-cantidad {
        background: #e8f4fd;
        color: #2980b9;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .product-price {
        color: #27ae60;
        font-weight: 700;
        font-size: 16px;
    }

    .empty-cart {
        text-align: center;
        padding: 40px 0;
        color: #999;
        font-size: 16px;
    }

    .empty-cart span {
        font-size: 48px;
        display: block;
        margin-bottom: 12px;
    }

    .btn-submit {
        width: 100%;
        padding: 16px;
        background: #1a1a2e;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 24px;
        transition: background 0.3s;
        letter-spacing: 0.5px;
    }

    .btn-submit:hover {
        background: #16213e;
    }

    .total-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 2px solid #1a1a2e;
    }

    .total-label {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
    }

    .total-amount {
        font-size: 22px;
        font-weight: 700;
        color: #27ae60;
    }
</style>

<div class="container">
    <h1>🛒 Checkout</h1>

    @if(session('success'))
        <div class="alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="resumen">
        <form action="/checkout" method="post">
            <div id="products"></div>
            <div class="total-section" id="total-section" style="display:none!important">
                <span class="total-label">Total:</span>
                <span class="total-amount" id="total-amount">$0</span>
            </div>
            <button type="submit" class="btn-submit">   Realizar Pedido</button>
            @csrf
        </form>
    </div>
</div>

<script>
    let carrito = JSON.parse(localStorage.getItem('carrito'))
    let divProducts = document.getElementById('products')
    let totalSection = document.getElementById('total-section')
    let totalAmount = document.getElementById('total-amount')

    if (!carrito || carrito.length === 0) {
        divProducts.innerHTML = `
            <div class="empty-cart">
                <span>es gay</span>
                No hay productos en el carrito.
            </div>`
    } else {
        let total = 0

        carrito.map(product => {
            let subtotal = product.cantidad * product.price
            total += subtotal

            divProducts.innerHTML += `
                <div class="product-item">
                    <span class="product-name">${product.name}</span>
                    <span class="product-cantidad">x${product.cantidad}</span>
                    <span class="product-price">$${subtotal.toFixed(2)}</span>
                </div>
                <input type='hidden' name='product_id[]' value='${product.id}'>
                <input type='hidden' name='price[]' value='${product.price}'>
                <input type='hidden' name='cantidad[]' value='${product.cantidad}'>
            `
        })

        totalSection.style.display = 'flex'
        totalAmount.innerText = '$' + total.toFixed(2)
    }
</script>