<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | My Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --coffee-dark: #1a0f0a; --coffee-brown: #3d2817; --coffee-accent: #c7956d; --coffee-cream: #f5ebe0; --coffee-light: #e8d5c4; }
        * { font-family: 'Outfit', sans-serif; box-sizing: border-box; }
        body { background: linear-gradient(135deg, #f5ebe0 0%, #e8d5c4 100%); background-attachment: fixed; min-height: 100vh; margin: 0; }

        .topbar { background: linear-gradient(90deg, var(--coffee-dark) 0%, var(--coffee-brown) 100%); padding: 0 40px; height: 70px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; box-shadow: 0 4px 20px rgba(0,0,0,0.3); }
        .brand { font-family: 'Bebas Neue', sans-serif; letter-spacing: 4px; font-size: 28px; background: linear-gradient(135deg, var(--coffee-accent), #f5d9b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-links { display: flex; gap: 6px; }
        .nav-link { color: rgba(255,255,255,0.65); font-size: 13px; font-weight: 500; padding: 8px 18px; border-radius: 20px; cursor: pointer; transition: all 0.2s; text-decoration: none; border: none; background: none; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(199,149,109,0.2); }
        .nav-link.active { color: var(--coffee-accent); }
        .user-chip { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--coffee-accent), #f5d9b8); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; color: var(--coffee-dark); }
        .user-name { color: white; font-size: 13px; font-weight: 600; }
        .logout-btn { color: rgba(255,255,255,0.5); font-size: 12px; padding: 6px 14px; border-radius: 20px; cursor: pointer; border: 1px solid rgba(255,255,255,0.2); background: none; font-family: 'Outfit',sans-serif; transition: all 0.2s; }
        .logout-btn:hover { background: rgba(255,255,255,0.1); color: white; }

        .page-content { max-width: 900px; margin: 0 auto; padding: 50px 40px; }

        .order-card { background: white; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.07); margin-bottom: 18px; overflow: hidden; border-left: 5px solid var(--coffee-accent); transition: all 0.3s; }
        .order-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
        .order-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px 14px; }
        .order-id { font-family: 'Bebas Neue', sans-serif; letter-spacing: 1px; font-size: 22px; color: var(--coffee-dark); }
        .order-date { font-size: 12px; color: #a08070; margin-top: 2px; }
        .order-body { padding: 0 24px 20px; }
        .order-items { font-size: 14px; color: #5c4033; margin-bottom: 12px; line-height: 1.5; }
        .order-meta { display: flex; gap: 16px; flex-wrap: wrap; }
        .meta-chip { font-size: 11px; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
        .chip-type { background: #f0e8e0; color: #7a5c4a; }
        .chip-status-pending   { background: #fef3c7; color: #92400e; }
        .chip-status-completed { background: #dcfce7; color: #166534; }
        .chip-status-transit   { background: #dbeafe; color: #1e40af; }
        .chip-status-cancelled { background: #fee2e2; color: #991b1b; }
        .order-total { font-size: 17px; font-weight: 700; color: var(--coffee-dark); white-space: nowrap; }

        .empty-state { text-align: center; padding: 80px 20px; color: #a08070; }
        .empty-state-icon { font-size: 64px; margin-bottom: 16px; }
        .empty-state-title { font-family: 'Bebas Neue', sans-serif; letter-spacing: 2px; font-size: 32px; color: var(--coffee-dark); margin-bottom: 8px; }
        .empty-state-sub { font-size: 15px; color: #a08070; margin-bottom: 28px; }
        .go-order-btn { display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, var(--coffee-brown), #5a3a25); color: white; border-radius: 14px; font-weight: 700; font-size: 15px; text-decoration: none; transition: all 0.25s; }
        .go-order-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(61,40,23,0.35); }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeInUp 0.35s ease-out both; }

        .summary-bar { display: flex; gap: 16px; margin-bottom: 32px; flex-wrap: wrap; }
        .summary-card { background: white; border-radius: 16px; padding: 18px 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.07); flex: 1; min-width: 140px; border-top: 4px solid; }
        .summary-card.green { border-color: #22c55e; }
        .summary-card.blue  { border-color: #3b82f6; }
        .summary-card.amber { border-color: #f59e0b; }
        .summary-val { font-size: 26px; font-weight: 800; color: var(--coffee-dark); }
        .summary-lbl { font-size: 12px; color: #a08070; margin-top: 2px; }
    </style>
</head>
<body>

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="brand">AFTERHOURS</div>
        <nav class="nav-links">
            <a class="nav-link" href="customer-dashboard.html">☕ Menu</a>
            <a class="nav-link active" href="customer-orders.html">📋 My Orders</a>
        </nav>
        <div class="user-chip">
            <div class="avatar" id="user-avatar">?</div>
            <div class="user-name" id="user-name-label">Loading...</div>
            <span id="_cust_role_chip" style="background:rgba(34,197,94,0.2);color:#86efac;font-size:10px;font-weight:700;letter-spacing:1px;padding:4px 10px;border-radius:20px;font-family:Outfit,sans-serif;text-transform:uppercase;">Customer</span>
            <button class="logout-btn" onclick="handleLogout()">Log Out</button>
        </div>
    </header>

    <div class="page-content">
        <div style="margin-bottom:32px;">
            <h1 style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;font-size:52px;color:var(--coffee-dark);line-height:1;">My Orders</h1>
            <p style="color:#8a6a55;font-size:16px;margin-top:6px;">Track all your AfterHours orders</p>
        </div>

        <!-- Summary Cards -->
        <div class="summary-bar" id="summary-bar">
            <div class="summary-card green">
                <div class="summary-val" id="summary-total-orders">0</div>
                <div class="summary-lbl">Total Orders</div>
            </div>
            <div class="summary-card blue">
                <div class="summary-val" id="summary-active">0</div>
                <div class="summary-lbl">Active / In Progress</div>
            </div>
            <div class="summary-card amber">
                <div class="summary-val" id="summary-spent">₱0</div>
                <div class="summary-lbl">Total Spent</div>
            </div>
        </div>

        <!-- Filter tabs -->
        <div style="display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap;" id="filter-row">
            <button onclick="setFilter('all')"       id="f-all"       class="meta-chip" style="padding:8px 18px;cursor:pointer;border:2px solid var(--coffee-accent);background:var(--coffee-accent);color:white;border-radius:50px;font-size:13px;font-weight:600;">All</button>
            <button onclick="setFilter('Pending')"   id="f-Pending"   class="meta-chip" style="padding:8px 18px;cursor:pointer;border:2px solid #ddd0c4;background:white;color:#7a5c4a;border-radius:50px;font-size:13px;font-weight:600;">Pending</button>
            <button onclick="setFilter('In Transit')"id="f-In Transit" class="meta-chip" style="padding:8px 18px;cursor:pointer;border:2px solid #ddd0c4;background:white;color:#7a5c4a;border-radius:50px;font-size:13px;font-weight:600;">In Transit</button>
            <button onclick="setFilter('Completed')" id="f-Completed"  class="meta-chip" style="padding:8px 18px;cursor:pointer;border:2px solid #ddd0c4;background:white;color:#7a5c4a;border-radius:50px;font-size:13px;font-weight:600;">Completed</button>
        </div>

        <div id="orders-container"></div>
    </div>

<script>
    // ── Auth Guard ────────────────────────────────────────────
    const session = (function(){
        var s = JSON.parse(sessionStorage.getItem('afterhoursSession') || 'null');
        if (!s) { window.location.replace('login.html'); return null; }
        if (s.role !== 'customer') {
            if (s.role === 'cashier') window.location.replace('cashier.html');
            else window.location.replace('index.html');
            return null;
        }
        return s;
    })();

    function handleLogout() {
        if (confirm('Are you sure you want to log out?')) {
            sessionStorage.removeItem('afterhoursSession');
            window.location.href = 'login.html';
        }
    }

    let currentFilter = 'all';
    let myOrders = [];

    function getAppData() { return JSON.parse(localStorage.getItem('afterhoursData') || '{}'); }

    // ── CRITICAL: Only return THIS customer's orders ──────────
    function getMyOrders() {
        if (!session) return [];
        const data = getAppData();
        const all = data.orders || [];
        return all.filter(o => o.customerId === session.id);
    }

    function setFilter(filter) {
        currentFilter = filter;
        // Update button styles
        ['all','Pending','In Transit','Completed'].forEach(f => {
            const btn = document.getElementById('f-' + f);
            if (!btn) return;
            if (f === filter) {
                btn.style.background = 'var(--coffee-accent)';
                btn.style.borderColor = 'var(--coffee-accent)';
                btn.style.color = 'white';
            } else {
                btn.style.background = 'white';
                btn.style.borderColor = '#ddd0c4';
                btn.style.color = '#7a5c4a';
            }
        });
        renderOrders();
    }

    function statusChipClass(status) {
        if (status === 'Completed') return 'chip-status-completed';
        if (status === 'In Transit') return 'chip-status-transit';
        if (status === 'Cancelled') return 'chip-status-cancelled';
        return 'chip-status-pending';
    }

    function formatDate(iso) {
        if (!iso) return '';
        const d = new Date(iso);
        return d.toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    }

    function renderOrders() {
        const container = document.getElementById('orders-container');
        let filtered = myOrders;
        if (currentFilter !== 'all') {
            filtered = myOrders.filter(o => o.status === currentFilter);
        }

        if (!filtered.length) {
            if (myOrders.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon">☕</div>
                        <div class="empty-state-title">No Orders Yet</div>
                        <div class="empty-state-sub">You haven't placed any orders. Let's fix that!</div>
                        <a href="customer-dashboard.html" class="go-order-btn">Browse the Menu →</a>
                    </div>`;
            } else {
                container.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon">🔍</div>
                        <div class="empty-state-title">No ${currentFilter} Orders</div>
                        <div class="empty-state-sub">No orders with this status found.</div>
                    </div>`;
            }
            return;
        }

        // Sort newest first
        const sorted = [...filtered].sort((a,b) => new Date(b.timestamp||b.createdAt||0) - new Date(a.timestamp||a.createdAt||0));

        container.innerHTML = sorted.map((o, i) => `
            <div class="order-card fade-in" style="animation-delay:${i*0.05}s">
                <div class="order-header">
                    <div>
                        <div class="order-id">Order #${o.id}</div>
                        <div class="order-date">${formatDate(o.timestamp || o.createdAt)}</div>
                    </div>
                    <div class="order-total">₱ ${(o.total||0).toFixed(2)}</div>
                </div>
                <div class="order-body">
                    <div class="order-items">🛒 ${o.items || 'No items listed'}</div>
                    <div class="order-meta">
                        <span class="meta-chip chip-type">${o.type === 'Delivery' ? '🚚 Delivery' : '🏪 Pick Up'}</span>
                        <span class="meta-chip ${statusChipClass(o.status)}">${o.status || 'Pending'}</span>
                        ${o.type === 'Delivery' && o.address ? `<span class="meta-chip" style="background:#f1f5f9;color:#475569;">📍 ${o.address}</span>` : ''}
                        ${o.rider ? `<span class="meta-chip" style="background:#f0fdf4;color:#166534;">🏍️ Rider: ${o.rider}</span>` : ''}
                    </div>
                </div>
            </div>
        `).join('');
    }

    function updateSummary() {
        const total = myOrders.length;
        const active = myOrders.filter(o => !['Completed','Cancelled'].includes(o.status)).length;
        const spent = myOrders.reduce((s, o) => s + (o.total||0), 0);
        document.getElementById('summary-total-orders').textContent = total;
        document.getElementById('summary-active').textContent = active;
        document.getElementById('summary-spent').textContent = '₱' + spent.toFixed(0);
    }

    function init() {
        if (!session) return;

        // Topbar user info
        const nameEl = document.getElementById('user-name-label');
        const avatarEl = document.getElementById('user-avatar');
        if (nameEl) nameEl.textContent = session.name || session.email || 'Customer';
        if (avatarEl) avatarEl.textContent = (session.name || session.email || 'C').charAt(0).toUpperCase();

        // Load ONLY this customer's orders
        myOrders = getMyOrders();

        updateSummary();
        renderOrders();

        // Auto-refresh every 15s for live status updates
        setInterval(() => {
            myOrders = getMyOrders();
            updateSummary();
            renderOrders();
        }, 15000);
    }

    document.addEventListener('DOMContentLoaded', init);
</script>
</body>
</html>
