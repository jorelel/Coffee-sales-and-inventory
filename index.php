<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Manager Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="rbac.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --coffee-dark: #1a0f0a; --coffee-brown: #3d2817; --coffee-accent: #c7956d; --coffee-light: #e8d5c4; --coffee-cream: #f5ebe0; }
        * { font-family: 'Outfit', sans-serif; }
        body { background: linear-gradient(135deg, #f5ebe0 0%, #e8d5c4 100%); background-attachment: fixed; }
        .sidebar { background: linear-gradient(180deg, var(--coffee-dark) 0%, var(--coffee-brown) 100%); box-shadow: 4px 0 20px rgba(0,0,0,0.2); }
        .brand-title { font-family: 'Bebas Neue', sans-serif; letter-spacing: 3px; font-size: 28px; background: linear-gradient(135deg, var(--coffee-accent), #f5d9b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-item { position: relative; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); }
        .nav-item::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 0; height: 60%; background: var(--coffee-accent); transition: width 0.3s; border-radius: 0 4px 4px 0; }
        .nav-item:hover::before, .nav-item.active::before { width: 4px; }
        .nav-item.active { background: rgba(199,149,109,0.15); }
        .stat-card { background: white; border-radius: 20px; padding: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s; border-left: 5px solid; position: relative; overflow: hidden; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 30px rgba(0,0,0,0.15); }
        .content-card { background: white; border-radius: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; }
        .progress-bar { height: 8px; background: #e5e7eb; border-radius: 10px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 10px; transition: width 1s cubic-bezier(0.4,0,0.2,1); }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        .badge { backdrop-filter: blur(10px); border: 1px solid rgba(199,149,109,0.3); }
        table tbody tr { transition: all 0.2s; }
        table tbody tr:hover { background: rgba(199,149,109,0.05); }
        .payment-bar { height: 10px; border-radius: 5px; transition: width 0.8s ease; }
        .alert-item { background: #fff7ed; border: 1px solid #fed7aa; border-radius: 12px; padding: 10px 14px; display: flex; align-items: center; gap: 10px; font-size: 13px; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <aside class="sidebar w-72 text-white flex-shrink-0 flex flex-col">
        <div class="p-8 border-b border-gray-700/50">
            <div class="brand-title mb-2">AFTERHOURS</div>
            <div class="text-xs text-gray-400 tracking-wider">COFFEE MANAGEMENT</div>
        </div>
        <nav id="sidebar-nav" class="flex-1 p-6 space-y-2 overflow-y-auto"></nav>
        <div class="p-6 border-t border-gray-700/50">
            <div id="role-badge"></div>
            <div class="text-xs text-gray-400 mt-3">Logged in as</div>
            <div class="text-sm font-semibold mb-3" id="user-label">Loading...</div>
            <button onclick="handleLogout()" class="w-full py-2 px-4 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-semibold transition-all text-white border border-white/20">Log Out</button>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8">
        <header class="flex justify-between items-start mb-8 fade-in-up">
            <div>
                <h1 class="text-5xl font-bold text-gray-800 mb-1" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">Manager Dashboard</h1>
                <p class="text-gray-500">Real-time overview of your coffee business</p>
            </div>
            <div class="flex items-center gap-4">
                <span class="badge bg-amber-100/80 text-amber-800 px-4 py-2 rounded-full text-sm font-semibold">🟢 Shift: Active</span>
                <div class="text-right"><p id="current-date" class="text-sm text-gray-500 font-medium"></p><p class="text-xs text-gray-400">Live data</p></div>
            </div>
        </header>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
            <div class="stat-card fade-in-up border-green-500" style="animation-delay:0.1s">
                <div class="flex justify-between items-start mb-2"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Today's Sales</p><span class="text-xl">💰</span></div>
                <h3 id="today-sales" class="text-3xl font-bold text-gray-800">₱ 0.00</h3>
                <p id="today-count" class="text-xs text-green-600 mt-1">0 transactions</p>
            </div>
            <div class="stat-card fade-in-up border-blue-500" style="animation-delay:0.15s">
                <div class="flex justify-between items-start mb-2"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Total Revenue</p><span class="text-xl">📊</span></div>
                <h3 id="total-revenue" class="text-3xl font-bold text-gray-800">₱ 0.00</h3>
                <p class="text-xs text-blue-600 mt-1">All-time</p>
            </div>
            <div class="stat-card fade-in-up border-orange-500" style="animation-delay:0.2s">
                <div class="flex justify-between items-start mb-2"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Cancelled Today</p><span class="text-xl">❌</span></div>
                <h3 id="cancelled-count" class="text-3xl font-bold text-gray-800">0</h3>
                <p id="cancelled-amount" class="text-xs text-orange-600 mt-1">₱0.00 voided</p>
            </div>
            <div class="stat-card fade-in-up border-red-500" style="animation-delay:0.25s">
                <div class="flex justify-between items-start mb-2"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Low Stock Alerts</p><span class="text-xl">⚠️</span></div>
                <h3 id="low-stock" class="text-3xl font-bold text-red-600">0</h3>
                <p class="text-xs text-red-500 mt-1">Items need restocking</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="content-card p-6 fade-in-up" style="animation-delay:0.3s">
                <h2 class="text-lg font-bold text-gray-800 mb-5">💳 Payment Breakdown</h2>
                <div id="payment-breakdown" class="space-y-4"></div>
            </div>

            <div class="content-card p-6 fade-in-up" style="animation-delay:0.35s">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-800">📋 Purchase Orders</h2>
                    <a href="inventory.php" class="text-xs text-amber-600 font-bold hover:underline">Manage →</a>
                </div>
                <div id="po-summary" class="space-y-3"></div>
            </div>

            <div class="content-card p-6 fade-in-up" style="animation-delay:0.4s">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-800">🔴 Low Stock Items</h2>
                    <a href="inventory.php" class="text-xs text-amber-600 font-bold hover:underline">View All →</a>
                </div>
                <div id="low-stock-list" class="space-y-2"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 content-card p-6 fade-in-up" style="animation-delay:0.45s">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-xl font-bold text-gray-800">📦 Inventory</h2>
                    <span class="text-2xl">📦</span>
                </div>
                <div id="inventory-list" class="space-y-5"></div>
                <button onclick="window.location.href='inventory.php'" class="w-full mt-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all text-sm">
                    Full Inventory →
                </button>
            </div>

            <div class="lg:col-span-2 content-card p-6 fade-in-up" style="animation-delay:0.5s">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-xl font-bold text-gray-800">📝 Recent Transactions</h2>
                    <a href="reports.php" class="text-xs text-amber-600 font-bold hover:underline">View All →</a>
                </div>
                <div class="overflow-hidden rounded-xl border border-gray-100">
                    <table class="w-full text-sm">
                        <thead><tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b">
                            <th class="py-3 pl-5 text-left">Order ID</th>
                            <th class="py-3 text-left">Type</th>
                            <th class="py-3 text-left">Method</th>
                            <th class="py-3 text-left">Status</th>
                            <th class="py-3 pr-5 text-right">Total</th>
                        </tr></thead>
                        <tbody id="transactions-table"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

<script>
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.php';}}

(function(){
    var session = getSession();
    if(!session){window.location.replace('login.php');return;}
    if(!['admin','manager'].includes(session.role)){
        if(session.role==='cashier') window.location.replace('cashier.php');
        else if(session.role==='inventory_staff') window.location.replace('inventory.php');
        else window.location.replace('customer-dashboard.php');
        return;
    }
    document.addEventListener('DOMContentLoaded', function(){
        injectNav(session.role, 'index.php');
        var lbl = document.getElementById('user-label');
        if(lbl) lbl.textContent = session.name || session.email;
        var bdg = document.getElementById('role-badge');
        if(bdg) bdg.innerHTML = '<span style="background:rgba(168,85,247,0.2);color:#d8b4fe;font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;margin-bottom:4px;">'+(session.role==='admin'?'Admin':'Manager')+' View</span>';
        
        document.getElementById('current-date').textContent = new Date().toLocaleDateString('en-PH',{weekday:'short',year:'numeric',month:'long',day:'numeric'});
        
        loadDashboardData();
        setInterval(loadDashboardData, 30000); // Fetch live data every 30 seconds
    });
})();

async function loadDashboardData() {
    try {
        const response = await fetch('api_dashboard.php');
        const res = await response.json();
        
        if (!res.success) {
            console.error("Dashboard Error:", res.message);
            return;
        }
        
        const d = res.data;

        // Key Stats
        document.getElementById('today-sales').textContent = '₱ ' + parseFloat(d.today.total_amount).toFixed(2);
        document.getElementById('today-count').textContent = d.today.total_count + ' transaction(s)';
        
        document.getElementById('total-revenue').textContent = '₱ ' + parseFloat(d.total_revenue).toFixed(2);
        
        document.getElementById('cancelled-count').textContent = d.cancelled.total_count;
        document.getElementById('cancelled-amount').textContent = '₱' + parseFloat(d.cancelled.total_amount).toFixed(2) + ' voided';
        
        document.getElementById('low-stock').textContent = d.low_stock.length;

        // Payment Breakdown
        var methods = ['Cash','BankTransfer','GCash','Maya'];
        var methodLabels = {Cash:'💵 Cash', BankTransfer:'🏦 Bank Transfer', GCash:'📱 GCash', Maya:'💜 Maya'};
        var methodColors = {Cash:'bg-gray-400', BankTransfer:'bg-blue-500', GCash:'bg-sky-500', Maya:'bg-purple-500'};
        
        var grandTotal = Object.values(d.payments).reduce((a,b) => parseFloat(a) + parseFloat(b), 0);
        var pbEl = document.getElementById('payment-breakdown');
        
        if(grandTotal === 0){
            pbEl.innerHTML = '<p class="text-gray-400 text-sm text-center py-4">No transactions today</p>';
        } else {
            pbEl.innerHTML = methods.map(function(m){
                var amount = parseFloat(d.payments[m] || 0);
                var pct = grandTotal > 0 ? (amount/grandTotal*100) : 0;
                return '<div><div class="flex justify-between text-xs font-bold mb-1 text-gray-700"><span>'+methodLabels[m]+'</span><span>₱'+amount.toFixed(0)+' ('+pct.toFixed(0)+'%)</span></div><div class="w-full bg-gray-100 h-2.5 rounded-full"><div class="'+methodColors[m]+' h-2.5 rounded-full payment-bar" style="width:'+pct+'%"></div></div></div>';
            }).join('');
        }

        // Purchase Orders Summary
        var pending = d.po_summary['Pending'] || 0;
        var partial = d.po_summary['Partially Received'] || 0;
        var completed = d.po_summary['Completed'] || 0;
        
        document.getElementById('po-summary').innerHTML =
            '<div class="flex justify-between items-center py-2 border-b border-gray-100"><span class="text-sm text-gray-600">Pending</span><span class="font-bold text-amber-600 bg-amber-50 px-3 py-1 rounded-full text-xs">'+pending+'</span></div>'+
            '<div class="flex justify-between items-center py-2 border-b border-gray-100"><span class="text-sm text-gray-600">Partially Received</span><span class="font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full text-xs">'+partial+'</span></div>'+
            '<div class="flex justify-between items-center py-2"><span class="text-sm text-gray-600">Completed</span><span class="font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full text-xs">'+completed+'</span></div>'+
            '<a href="inventory.php" class="block mt-3 text-center text-xs text-amber-700 font-bold hover:underline">Create Purchase Order →</a>';

        // Low Stock List
        var lowList = document.getElementById('low-stock-list');
        if(d.low_stock.length === 0){
            lowList.innerHTML = '<p class="text-green-600 text-sm font-semibold text-center py-4">✅ All items well stocked</p>';
        } else {
            lowList.innerHTML = d.low_stock.slice(0,6).map(function(item){
                var zero = parseFloat(item.stock) <= 0;
                var unit = item.type === 'menu' ? 'units' : item.unit;
                return '<div class="alert-item">'+(zero?'🔴':'🟡')+'<div class="flex-1"><p class="font-semibold text-gray-800 text-xs">'+item.name+'</p><p class="text-gray-500" style="font-size:10px;">'+parseFloat(item.stock)+' '+unit+' left (min: '+item.minStock+')</p></div>'+(zero?'<span class="text-red-600 font-bold" style="font-size:10px;">OUT</span>':'')+'</div>';
            }).join('');
        }

        // Inventory Monitor
        var invEl = document.getElementById('inventory-list');
        if(d.inventory_monitor.length === 0) {
             invEl.innerHTML = '<p class="text-gray-400 text-sm">No inventory items found.</p>';
        } else {
            invEl.innerHTML = d.inventory_monitor.map(function(item){
                var stock = parseFloat(item.stock);
                var max = parseFloat(item.max) || 1; // prevent div by zero
                var pct = Math.min(100,(stock/max)*100);
                var colorClass = pct < 30 ? 'bg-gradient-to-r from-red-500 to-red-600' : pct < 60 ? 'bg-gradient-to-r from-amber-500 to-amber-600' : 'bg-gradient-to-r from-green-500 to-green-600';
                var textColor = pct < 30 ? 'text-red-600' : pct < 60 ? 'text-amber-600' : 'text-green-600';
                return '<div><div class="flex justify-between mb-1"><span class="text-sm font-semibold text-gray-700">'+item.name+'</span><span class="text-sm font-bold '+textColor+'">'+pct.toFixed(0)+'%</span></div><div class="progress-bar"><div class="'+colorClass+' progress-fill" style="width:'+pct+'%"></div></div><p class="text-xs text-gray-400 mt-1">'+stock+' / '+max+' '+item.unit+'</p></div>';
            }).join('');
        }

        // Recent Transactions
        var txEl = document.getElementById('transactions-table');
        if(d.recent_transactions.length === 0){
            txEl.innerHTML = '<tr><td colspan="5" class="py-10 text-center text-gray-400"><div class="text-4xl mb-2">📭</div>No transactions yet</td></tr>';
        } else {
            var methodIcons = {Cash:'💵',BankTransfer:'🏦',GCash:'📱',Maya:'💜'};
            txEl.innerHTML = d.recent_transactions.map(function(t){
                var statusClass = t.status==='Completed'?'text-green-600':t.status==='Cancelled'?'text-red-500':t.status==='In Transit'?'text-blue-600':'text-amber-600';
                var icon = methodIcons[t.paymentMethod]||'💵';
                return '<tr class="border-b border-gray-100 last:border-0 hover:bg-amber-50/30 transition">'+
                    '<td class="py-3 pl-5 font-bold text-gray-800">#'+t.id+'</td>'+
                    '<td class="py-3"><span class="px-2 py-1 '+(t.type==='Walk-in'?'bg-gray-100 text-gray-700':'bg-blue-100 text-blue-700')+' rounded-full text-xs font-semibold">'+t.type+'</span></td>'+
                    '<td class="py-3 text-gray-600 text-xs">'+icon+' '+(t.paymentMethod||'Cash')+'</td>'+
                    '<td class="py-3 '+statusClass+' font-semibold text-xs">'+t.status+'</td>'+
                    '<td class="py-3 pr-5 text-right font-bold text-gray-800">₱'+parseFloat(t.total).toFixed(2)+'</td>'+
                    '</tr>';
            }).join('');
        }

    } catch (e) {
        console.error("Fetch failed:", e);
    }
}
</script>
</body>
</html>