<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Order Now</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --coffee-dark: #1a0f0a; --coffee-brown: #3d2817; --coffee-accent: #c7956d; --coffee-cream: #f5ebe0; --coffee-light: #e8d5c4; }
        * { font-family: 'Outfit', sans-serif; box-sizing: border-box; }
        body { background: linear-gradient(135deg, #f5ebe0 0%, #e8d5c4 100%); background-attachment: fixed; min-height: 100vh; margin: 0; }

        /* TOPBAR */
        .topbar { background: linear-gradient(90deg, var(--coffee-dark) 0%, var(--coffee-brown) 100%); padding: 0 40px; height: 70px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; box-shadow: 0 4px 20px rgba(0,0,0,0.3); }
        .brand { font-family: 'Bebas Neue', sans-serif; letter-spacing: 4px; font-size: 28px; background: linear-gradient(135deg, var(--coffee-accent), #f5d9b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-links { display: flex; gap: 6px; }
        .nav-link { color: rgba(255,255,255,0.65); font-size: 13px; font-weight: 500; padding: 8px 18px; border-radius: 20px; cursor: pointer; transition: all 0.2s; text-decoration: none; border: none; background: none; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(199,149,109,0.2); }
        .nav-link.active { color: var(--coffee-accent); }
        .user-chip { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--coffee-accent), #f5d9b8); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; color: var(--coffee-dark); }
        .user-name { color: white; font-size: 13px; font-weight: 600; }

        /* HERO */
        .hero { padding: 50px 40px 30px; max-width: 1300px; margin: 0 auto; }
        .hero-title { font-family: 'Bebas Neue', sans-serif; letter-spacing: 2px; font-size: 52px; color: var(--coffee-dark); line-height: 1; }
        .hero-sub { color: #8a6a55; font-size: 16px; margin-top: 6px; }

        /* CATEGORIES */
        .categories { display: flex; gap: 10px; padding: 0 40px 24px; max-width: 1300px; margin: 0 auto; flex-wrap: wrap; }
        .cat-pill { padding: 9px 20px; border-radius: 50px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; border: 2px solid #ddd0c4; background: white; color: #7a5c4a; }
        .cat-pill:hover { border-color: var(--coffee-accent); }
        .cat-pill.active { background: var(--coffee-brown); border-color: var(--coffee-brown); color: white; }

        /* MENU GRID */
        .menu-section { padding: 0 40px; max-width: 1300px; margin: 0 auto; display: flex; gap: 30px; }
        .menu-grid { flex: 1; display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; align-content: start; }

        .menu-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.07); transition: all 0.3s; cursor: pointer; border: 2px solid transparent; }
        .menu-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.13); border-color: var(--coffee-accent); }
        .menu-card-emoji { height: 120px; display: flex; align-items: center; justify-content: center; font-size: 56px; background: linear-gradient(135deg, #fef9f5, var(--coffee-cream)); }
        .menu-card-body { padding: 18px; }
        .menu-card-cat { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--coffee-accent); margin-bottom: 4px; }
        .menu-card-name { font-size: 16px; font-weight: 700; color: var(--coffee-dark); margin-bottom: 4px; }
        .menu-card-desc { font-size: 12px; color: #a08070; line-height: 1.4; margin-bottom: 14px; }
        .menu-card-footer { display: flex; align-items: center; justify-content: space-between; }
        .price { font-size: 18px; font-weight: 700; color: var(--coffee-dark); }
        .add-btn { width: 34px; height: 34px; border-radius: 50%; background: var(--coffee-brown); border: none; color: white; font-size: 20px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; line-height: 1; }
        .add-btn:hover { background: var(--coffee-accent); transform: scale(1.1); }

        /* CART PANEL */
        .cart-panel { width: 320px; flex-shrink: 0; }
        .cart-sticky { position: sticky; top: 90px; background: white; border-radius: 24px; box-shadow: 0 8px 30px rgba(0,0,0,0.1); padding: 28px; }
        .cart-title { font-family: 'Bebas Neue', sans-serif; letter-spacing: 2px; font-size: 26px; color: var(--coffee-dark); margin-bottom: 6px; display: flex; justify-content: space-between; align-items: center; }
        .cart-count { font-size: 13px; color: var(--coffee-accent); font-family: 'Outfit', sans-serif; font-weight: 700; }
        .cart-items { min-height: 80px; max-height: 300px; overflow-y: auto; margin: 16px 0; }
        .cart-item { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f0e8e0; }
        .cart-item-emoji { font-size: 22px; }
        .cart-item-info { flex: 1; }
        .cart-item-name { font-size: 13px; font-weight: 600; color: var(--coffee-dark); }
        .cart-item-price { font-size: 12px; color: #a08070; }
        .qty-ctrl { display: flex; align-items: center; gap: 6px; }
        .qty-btn { width: 24px; height: 24px; border-radius: 50%; border: none; cursor: pointer; font-size: 14px; font-weight: 700; transition: all 0.15s; display: flex; align-items: center; justify-content: center; }
        .qty-minus { background: #f0e8e0; color: #7a5c4a; }
        .qty-minus:hover { background: #fca5a5; color: #b91c1c; }
        .qty-plus { background: var(--coffee-light); color: var(--coffee-dark); }
        .qty-plus:hover { background: var(--coffee-accent); color: white; }
        .qty-num { font-size: 13px; font-weight: 700; color: var(--coffee-dark); min-width: 16px; text-align: center; }
        .empty-cart { text-align: center; padding: 30px 0; color: #bfaa99; font-size: 13px; }
        .empty-cart-icon { font-size: 40px; margin-bottom: 8px; }

        .cart-divider { height: 1px; background: #f0e8e0; margin: 14px 0; }
        .cart-subtotal { display: flex; justify-content: space-between; font-size: 13px; color: #a08070; margin-bottom: 6px; }
        .cart-total { display: flex; justify-content: space-between; font-size: 17px; font-weight: 700; color: var(--coffee-dark); }

        /* ORDER TYPE */
        .order-type-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin: 16px 0; }
        .ot-btn { padding: 10px; border-radius: 12px; border: 2px solid #ddd0c4; background: white; font-size: 12px; font-weight: 600; color: #7a5c4a; cursor: pointer; transition: all 0.2s; text-align: center; }
        .ot-btn.selected { border-color: var(--coffee-brown); background: rgba(61,40,23,0.06); color: var(--coffee-dark); }
        .delivery-address { display: none; }
        .delivery-address.show { display: block; }
        .addr-input { width: 100%; border: 2px solid #ddd0c4; border-radius: 10px; padding: 10px 12px; font-size: 13px; font-family: 'Outfit', sans-serif; outline: none; resize: none; transition: border-color 0.2s; }
        .addr-input:focus { border-color: var(--coffee-accent); }

        .checkout-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, var(--coffee-brown), #5a3a25); border: none; border-radius: 14px; color: white; font-size: 15px; font-weight: 700; cursor: pointer; transition: all 0.25s; margin-top: 14px; font-family: 'Outfit', sans-serif; }
        .checkout-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(61,40,23,0.35); }
        .checkout-btn:disabled { opacity: 0.4; cursor: not-allowed; transform: none; box-shadow: none; }

        /* TOAST */
        .toast { position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%) translateY(20px); background: var(--coffee-dark); color: white; padding: 12px 24px; border-radius: 50px; font-size: 14px; font-weight: 600; opacity: 0; transition: all 0.3s; pointer-events: none; z-index: 999; white-space: nowrap; }
        .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeInUp 0.35s ease-out both; }

        .logout-btn { color: rgba(255,255,255,0.5); font-size: 12px; padding: 6px 14px; border-radius: 20px; cursor: pointer; border: 1px solid rgba(255,255,255,0.2); background: none; font-family: 'Outfit',sans-serif; transition: all 0.2s; }
        .logout-btn:hover { background: rgba(255,255,255,0.1); color: white; }
    </style>
</head>
<body>

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="brand">AFTERHOURS</div>
        <nav class="nav-links">
            <a class="nav-link active" href="customer-dashboard.html">☕ Menu</a>
            <a class="nav-link" href="customer-orders.html">📋 My Orders</a>
        </nav>
        <div class="user-chip">
            <div class="avatar" id="user-avatar">?</div>
            <div class="user-name" id="user-name-label">Loading...</div>
            <button class="logout-btn" onclick="handleLogout()">Log Out</button>
        </div>
    </header>

    <!-- HERO -->
    <div class="hero">
        <div class="hero-title">What are you<br>having today?</div>
        <div class="hero-sub">Fresh coffee and bites, ready for pickup or delivery ☕</div>
    </div>

    <!-- CATEGORY PILLS -->
    <div class="categories" id="categories-row">
        <div class="cat-pill active" onclick="filterCat('All')">All</div>
    </div>

    <!-- MENU + CART -->
    <div class="menu-section" style="padding-bottom: 60px;">
        <div class="menu-grid" id="menu-grid"></div>

        <div class="cart-panel">
            <div class="cart-sticky">
                <div class="cart-title">Your Cart <span class="cart-count" id="cart-count-badge">0 items</span></div>

                <div class="order-type-row">
                    <div class="ot-btn selected" id="ot-pickup" onclick="selectOrderType('pickup')">🏪 Pick Up</div>
                    <div class="ot-btn" id="ot-delivery" onclick="selectOrderType('delivery')">🚚 Delivery</div>
                </div>

                <div class="delivery-address" id="delivery-address-block">
                    <textarea id="delivery-addr" class="addr-input" rows="2" placeholder="Enter your delivery address..."></textarea>
                </div>

                <div id="cart-items-list" class="cart-items">
                    <div class="empty-cart"><div class="empty-cart-icon">🛒</div>Add items to get started</div>
                </div>

                <div class="cart-divider"></div>
                <div class="cart-subtotal"><span>Subtotal</span><span id="cart-subtotal">₱ 0.00</span></div>
                <div class="cart-subtotal" id="delivery-fee-row" style="display:none;"><span>Delivery fee</span><span>₱ 49.00</span></div>
                <div class="cart-total"><span>Total</span><span id="cart-total">₱ 0.00</span></div>
                <button class="checkout-btn" id="checkout-btn" onclick="placeOrder()" disabled>Place Order</button>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div class="toast" id="toast"></div>

<script>
    // ─── AUTH GUARD ────────────────────────────────────────────────────────────────
    const session = (function(){
        var s = JSON.parse(sessionStorage.getItem('afterhoursSession') || 'null');
        if (!s) { window.location.replace('login.html'); return null; }
        if (s.role !== 'customer') {
            // Redirect non-customers to their correct page
            if (s.role === 'cashier') window.location.replace('cashier.html');
            else window.location.replace('index.html');
            return null;
        }
        return s;
    })();

    // ─── STATE ─────────────────────────────────────────────────────────────────────
    let cart = [], orderType = 'pickup', activeCategory = 'All';

    // ─── HELPERS ──────────────────────────────────────────────────────────────────
    function getAppData() { return JSON.parse(localStorage.getItem('afterhoursData') || '{}'); }
    function saveAppData(d) { localStorage.setItem('afterhoursData', JSON.stringify(d)); }

    function showToast(msg) {
        const t = document.getElementById('toast');
        t.textContent = msg; t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 2200);
    }

    // ─── INIT ──────────────────────────────────────────────────────────────────────
    function init() {
        if (!session) return;

        // User name + avatar
        const nameEl = document.getElementById('user-name-label');
        const avatarEl = document.getElementById('user-avatar');
        if (nameEl) nameEl.textContent = session.name || session.email || 'Customer';
        if (avatarEl) avatarEl.textContent = (session.name || session.email || 'C').charAt(0).toUpperCase();

        // ── Role chip in topbar ──────────────────────────────
        const userChip = document.querySelector('.user-chip');
        if (userChip && !document.getElementById('_cust_role_chip')) {
            const chip = document.createElement('span');
            chip.id = '_cust_role_chip';
            chip.style.cssText = 'background:rgba(34,197,94,0.2);color:#86efac;font-size:10px;font-weight:700;letter-spacing:1px;padding:4px 10px;border-radius:20px;font-family:Outfit,sans-serif;text-transform:uppercase;';
            chip.textContent = 'Customer';
            const logoutBtn = userChip.querySelector('button');
            if (logoutBtn) userChip.insertBefore(chip, logoutBtn);
            else userChip.appendChild(chip);
        }

        buildCategories();
        renderMenu();
    }

    // ─── MENU ─────────────────────────────────────────────────────────────────────
    function buildCategories() {
        const data = getAppData();
        const menu = data.menu || [];
        const cats = ['All', ...new Set(menu.map(i => i.category))];
        const row = document.getElementById('categories-row');
        row.innerHTML = cats.map(c => `<div class="cat-pill ${c === activeCategory ? 'active' : ''}" onclick="filterCat('${c}')">${c}</div>`).join('');
    }

    function filterCat(cat) {
        activeCategory = cat;
        buildCategories();
        renderMenu();
    }

    function renderMenu() {
        const data = getAppData();
        const menu = (data.menu || []).filter(i => i.available && (activeCategory === 'All' || i.category === activeCategory));
        const grid = document.getElementById('menu-grid');
        if (!menu.length) { grid.innerHTML = '<div style="color:#a08070;padding:40px;text-align:center;">No items available in this category.</div>'; return; }
        grid.innerHTML = menu.map((item, idx) => `
            <div class="menu-card fade-in" style="animation-delay:${idx * 0.05}s">
                <div class="menu-card-emoji">${item.emoji}</div>
                <div class="menu-card-body">
                    <div class="menu-card-cat">${item.category}</div>
                    <div class="menu-card-name">${item.name}</div>
                    <div class="menu-card-desc">${item.description}</div>
                    <div class="menu-card-footer">
                        <span class="price">₱ ${item.price}</span>
                        <button class="add-btn" onclick="addToCart(${item.id})" title="Add to cart">+</button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    // ─── CART ─────────────────────────────────────────────────────────────────────
    function addToCart(itemId) {
        const data = getAppData();
        const item = (data.menu || []).find(i => i.id === itemId);
        if (!item) return;
        const existing = cart.find(c => c.id === itemId);
        if (existing) existing.qty++;
        else cart.push({ ...item, qty: 1 });
        renderCart();
        showToast(`${item.emoji} ${item.name} added!`);
    }

    function changeQty(itemId, delta) {
        const idx = cart.findIndex(c => c.id === itemId);
        if (idx === -1) return;
        cart[idx].qty += delta;
        if (cart[idx].qty <= 0) cart.splice(idx, 1);
        renderCart();
    }

    function renderCart() {
        const list = document.getElementById('cart-items-list');
        const subtotalEl = document.getElementById('cart-subtotal');
        const totalEl = document.getElementById('cart-total');
        const badge = document.getElementById('cart-count-badge');
        const btn = document.getElementById('checkout-btn');

        if (!cart.length) {
            list.innerHTML = '<div class="empty-cart"><div class="empty-cart-icon">🛒</div>Add items to get started</div>';
            subtotalEl.textContent = '₱ 0.00'; totalEl.textContent = '₱ 0.00';
            badge.textContent = '0 items'; btn.disabled = true; return;
        }

        const subtotal = cart.reduce((s, c) => s + c.price * c.qty, 0);
        const deliveryFee = orderType === 'delivery' ? 49 : 0;
        const total = subtotal + deliveryFee;

        list.innerHTML = cart.map(c => `
            <div class="cart-item">
                <span class="cart-item-emoji">${c.emoji}</span>
                <div class="cart-item-info">
                    <div class="cart-item-name">${c.name}</div>
                    <div class="cart-item-price">₱ ${(c.price * c.qty).toFixed(2)}</div>
                </div>
                <div class="qty-ctrl">
                    <button class="qty-btn qty-minus" onclick="changeQty(${c.id}, -1)">−</button>
                    <span class="qty-num">${c.qty}</span>
                    <button class="qty-btn qty-plus" onclick="changeQty(${c.id}, 1)">+</button>
                </div>
            </div>
        `).join('');

        const totalItems = cart.reduce((s, c) => s + c.qty, 0);
        badge.textContent = `${totalItems} item${totalItems !== 1 ? 's' : ''}`;
        subtotalEl.textContent = `₱ ${subtotal.toFixed(2)}`;
        totalEl.textContent = `₱ ${total.toFixed(2)}`;
        btn.disabled = false;
    }

    // ─── ORDER TYPE ───────────────────────────────────────────────────────────────
    function selectOrderType(type) {
        orderType = type;
        document.getElementById('ot-pickup').classList.toggle('selected', type === 'pickup');
        document.getElementById('ot-delivery').classList.toggle('selected', type === 'delivery');
        const addrBlock = document.getElementById('delivery-address-block');
        const feeRow = document.getElementById('delivery-fee-row');
        addrBlock.classList.toggle('show', type === 'delivery');
        feeRow.style.display = type === 'delivery' ? 'flex' : 'none';
        renderCart();
    }

    // ─── PLACE ORDER ──────────────────────────────────────────────────────────────
    function placeOrder() {
        if (!cart.length) return;
        if (orderType === 'delivery') {
            const addr = document.getElementById('delivery-addr').value.trim();
            if (!addr) { showToast('⚠️ Please enter a delivery address'); return; }
        }

        const data = getAppData();
        const subtotal = cart.reduce((s, c) => s + c.price * c.qty, 0);
        const deliveryFee = orderType === 'delivery' ? 49 : 0;
        const total = subtotal + deliveryFee;
        const orderId = Math.floor(Math.random() * 9000) + 1000;

        const itemsSummary = cart.map(c => `${c.qty}x ${c.name}`).join(', ');

        // Shared order object for admin delivery/cashier views
        const newOrder = {
            id: orderId,
            customerId: session.id,
            customerName: session.name,
            items: itemsSummary,
            itemDetails: cart.map(c => ({ id: c.id, name: c.name, qty: c.qty, price: c.price })),
            type: orderType === 'delivery' ? 'Delivery' : 'Walk-in',
            status: orderType === 'delivery' ? 'Pending' : 'Completed',
            address: orderType === 'delivery' ? document.getElementById('delivery-addr').value.trim() : 'In-Store Pickup',
            rider: null,
            total,
            timestamp: new Date().toISOString(),
            createdAt: new Date().toISOString(),
            source: 'customer'
        };

        // Push to shared orders array (visible in admin delivery & cashier)
        if (!data.orders) data.orders = [];
        data.orders.push(newOrder);

        // Also add a transaction record
        if (!data.transactions) data.transactions = [];
        data.transactions.push({
            id: orderId,
            type: newOrder.type,
            items: itemsSummary,
            status: newOrder.status,
            total,
            timestamp: new Date().toISOString()
        });

        // Attach order ID to customer record
        const customers = data.customers || [];
        const cust = customers.find(c => c.id === session.id);
        if (cust) { if (!cust.orders) cust.orders = []; cust.orders.push(orderId); data.customers = customers; }

        saveAppData(data);
        cart = [];
        renderCart();
        document.getElementById('delivery-addr').value = '';

        showToast(`✅ Order #${orderId} placed successfully!`);
        setTimeout(() => window.location.href = 'customer-orders.html', 1500);
    }

    // ─── LOGOUT ───────────────────────────────────────────────────────────────────
    function handleLogout() {
        sessionStorage.removeItem('afterhoursSession');
        window.location.href = 'login.html';
    }

    document.addEventListener('DOMContentLoaded', init);
</script>
</body>
</html>
