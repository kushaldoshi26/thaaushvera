@extends('layouts.app')

@section('title', 'Shopping Cart — AUSHVERA')

@push('styles')
<style>
    .cart-page {
        min-height: 100vh;
        padding: 10rem 3rem 6rem;
        background: var(--cream);
    }
    .cart-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .cart-title {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        color: var(--navy-deep);
        margin-bottom: 3rem;
        text-align: center;
    }
    .cart-empty {
        text-align: center;
        padding: 4rem 2rem;
    }
    .cart-empty p {
        font-size: 1.2rem;
        color: var(--navy-deep);
        opacity: 0.7;
        margin-bottom: 2rem;
    }
    .cart-empty .btn-outline {
        display: inline-block;
        padding: 12px 30px;
        border: 1px solid var(--gold);
        color: var(--navy-deep);
        text-decoration: none;
        transition: all 0.3s;
    }
    .cart-empty .btn-outline:hover {
        background: var(--gold);
        color: white;
    }
    .cart-items {
        background: white;
        border: 1px solid rgba(198, 167, 94, 0.2);
        padding: 2rem;
        margin-bottom: 2rem;
    }
    .cart-item-row {
        display: grid;
        grid-template-columns: 100px 1fr 150px 150px 100px;
        gap: 2rem;
        align-items: center;
        padding: 2rem 0;
        border-bottom: 1px solid rgba(198, 167, 94, 0.1);
    }
    .cart-item-row:last-child {
        border-bottom: none;
    }
    .cart-item-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border: 1px solid rgba(198, 167, 94, 0.2);
    }
    .cart-item-info h3 {
        font-size: 1.2rem;
        color: var(--navy-deep);
        margin-bottom: 0.5rem;
    }
    .cart-item-info p {
        color: var(--gold);
        font-size: 0.9rem;
    }
    .cart-qty {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .cart-qty button {
        width: 32px;
        height: 32px;
        border: 1px solid var(--gold);
        background: transparent;
        color: var(--gold);
        cursor: pointer;
        transition: all 0.3s;
    }
    .cart-qty button:hover {
        background: var(--gold);
        color: var(--navy-deep);
    }
    .cart-qty span {
        color: var(--navy-deep);
        font-weight: 500;
    }
    .cart-price {
        font-size: 1.2rem;
        color: var(--navy-deep);
        font-weight: 500;
    }
    .cart-remove {
        background: none;
        border: none;
        color: var(--navy-deep);
        opacity: 0.5;
        cursor: pointer;
        font-size: 1.5rem;
        transition: opacity 0.3s;
    }
    .cart-remove:hover {
        opacity: 1;
    }
    .cart-summary {
        background: white; /* fallback beige is defined in styles usually but white looks cleaner */
        padding: 2rem;
        border: 1px solid rgba(198, 167, 94, 0.2);
    }
    .cart-summary-row {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid rgba(198, 167, 94, 0.1);
    }
    .cart-summary-row:last-child {
        border-bottom: none;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--navy-deep);
    }
    .cart-actions {
        display: flex;
        gap: 2rem;
        margin-top: 2rem;
    }
    .cart-actions .btn-outline {
        flex: 1;
        padding: 15px;
        text-align: center;
        border: 1px solid var(--gold);
        color: var(--navy-deep);
        text-decoration: none;
        transition: all 0.3s;
    }
    .cart-actions .btn-outline:hover {
        background: var(--gold);
        color: white;
    }
    .cart-actions .btn-gold {
        flex: 1;
        padding: 15px;
        background: var(--gold);
        color: white;
        border: none;
        font-size: 1rem;
        cursor: pointer;
        transition: background 0.3s;
    }
    .cart-actions .btn-gold:hover {
        background: #a68a4a;
    }
    @media (max-width: 768px) {
        .cart-item-row {
            grid-template-columns: 80px 1fr;
            grid-template-rows: auto auto auto;
            gap: 1rem;
        }
        .cart-item-img {
            width: 80px;
            height: 80px;
            grid-row: span 3;
        }
        .cart-remove {
            justify-self: end;
        }
        .cart-price, .cart-qty {
            justify-self: start;
        }
        .cart-actions {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>
@endpush

@section('content')
<section class="cart-page">
    <div class="cart-container">
        <h1 class="cart-title">Shopping Cart</h1>
        <div id="cart-content">
            <!-- Cart dynamically loaded here by script -->
        </div>
        @if(config('app.storefront_orders_enabled') && is_numeric(config('app.storefront_india_shipping')))
            <form id="checkout-address" class="editorial-form" hidden>
                <h2>Delivery Address in India</h2>
                <label>Recipient name <input name="name" autocomplete="shipping name" required maxlength="100"></label>
                <label>Street address <input name="line" autocomplete="shipping street-address" required maxlength="250"></label>
                <label>City <input name="city" autocomplete="shipping address-level2" required maxlength="100"></label>
                <label>State <input name="state" autocomplete="shipping address-level1" required maxlength="100"></label>
                <label>PIN code <input name="pincode" autocomplete="shipping postal-code" inputmode="numeric" pattern="[0-9]{6}" required></label>
                <label>Phone <input name="phone" type="tel" autocomplete="shipping tel" required maxlength="20"></label>
                <button type="submit" class="btn-gold">Proceed to Payment</button>
            </form>
        @else
            <p>Online ordering is currently unavailable. <a href="{{ route('contact') }}">Ask about availability</a>.</p>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('api-config.js') }}"></script>
<script>
    const productsRoute = "{{ route('products') }}";
    const shipping = @json(config('app.storefront_india_shipping'));
    const checkoutForm = document.getElementById('checkout-address');
    const formatInr = value => new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(value);
    const escapeHtml = value => String(value).replace(/[&<>"']/g, character =>
        ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[character]);
    
    // Load cart from localStorage
    function renderCart() {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        const cartContent = document.getElementById('cart-content');
        if (checkoutForm) checkoutForm.hidden = cart.length === 0;
        
        if (cart.length === 0) {
            cartContent.innerHTML = '<div class="cart-empty"><p>Your cart is empty</p><a href="' + productsRoute + '" class="btn-outline">Shop Now</a></div>';
            return;
        }
        
        let itemsHTML = '<div class="cart-items">';
        let subtotal = 0;
        
        cart.forEach((item, index) => {
            const itemTotal = item.price * (item.quantity || 1);
            subtotal += itemTotal;
            const imgPath = item.image ? item.image : "{{ asset('assets/img/product.jpeg') }}";
            
            itemsHTML += `
                <div class="cart-item-row">
                    <img src="${escapeHtml(imgPath)}" alt="${escapeHtml(item.name)}" class="cart-item-img">
                    <div class="cart-item-info">
                        <h3>${escapeHtml(item.name)}</h3>
                        <p>${escapeHtml(item.description || 'Botanical wellness')}</p>
                    </div>
                    <div class="cart-qty">
                        <button onclick="updateQuantity(${index}, -1)">−</button>
                        <span>${Number(item.quantity) || 1}</span>
                        <button onclick="updateQuantity(${index}, 1)">+</button>
                    </div>
                    <div class="cart-price">₹${itemTotal.toFixed(2)}</div>
                    <button class="cart-remove" onclick="removeItem(${index})">×</button>
                </div>
            `;
        });
        
        itemsHTML += '</div>';
        
        const total = subtotal + Number(shipping ?? 0);
        
        itemsHTML += `
            <div class="cart-summary">
                <div class="cart-summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal">${formatInr(subtotal)}</span>
                </div>
                <div class="cart-summary-row">
                    <span>Shipping</span>
                    <span>${shipping == null ? 'Unavailable' : formatInr(shipping)}</span>
                </div>
                <div class="cart-summary-row">
                    <span>Estimated Total</span>
                    <span id="totalAmount">${shipping == null ? 'Unavailable' : formatInr(total)}</span>
                </div>
            </div>
            <div class="cart-actions">
                <a href="${productsRoute}" class="btn-outline">Continue Shopping</a>
            </div>
        `;
        
        cartContent.innerHTML = itemsHTML;
        
    }
    
    function updateQuantity(index, change) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart[index].quantity = (cart[index].quantity || 1) + change;
        if (cart[index].quantity < 1) {
            removeItem(index);
            return;
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        window.dispatchEvent(new Event('cart-updated'));
        renderCart();
    }
    
    function removeItem(index) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        window.dispatchEvent(new Event('cart-updated'));
        renderCart();
    }
    
    async function proceedToCheckout(event) {
        event.preventDefault();
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        if (cart.length === 0) {
            alert('Your cart is empty');
            return;
        }

        // Must be logged in
        if (typeof api === 'undefined' || !api.getToken || !api.getToken()) {
            alert('Please sign in to proceed to checkout.');
            window.location.href = '/login';
            return;
        }

        const btn = checkoutForm.querySelector('button[type="submit"]');
        const oldText = btn.textContent;
        btn.textContent = 'Processing...';
        btn.disabled = true;

        try {
            // First, sync local cart to server (clear old cart then add items)
            await api.clearCart();
            
            for (const item of cart) {
                await api.addToCart(item.id, item.quantity || 1);
            }

            // Create Order
            const response = await api.checkout(Object.fromEntries(new FormData(checkoutForm)));
            
            if (response.success && response.data && response.data.id) {
                localStorage.removeItem('cart');
                window.location.href = `/payment?id=${encodeURIComponent(response.data.id)}`;
            } else {
                alert(response.message || 'Failed to create order');
            }
        } catch (err) {
            console.error(err);
            alert(err.message || 'Checkout error. Please try again.');
        } finally {
            btn.textContent = oldText;
            btn.disabled = false;
        }
    }

    // Initial render
    checkoutForm?.addEventListener('submit', proceedToCheckout);
    renderCart();
</script>
@endpush
