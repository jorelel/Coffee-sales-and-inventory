<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Sales</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="rbac.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --coffee-dark: #1a0f0a; --coffee-brown: #3d2817; --coffee-accent: #c7956d; }
        * { font-family: 'Outfit', sans-serif; box-sizing: border-box; }
        body { background: linear-gradient(135deg, #f5ebe0 0%, #e8d5c4 100%); background-attachment: fixed; }
        .sidebar { background: linear-gradient(180deg, var(--coffee-dark) 0%, var(--coffee-brown) 100%); box-shadow: 4px 0 20px rgba(0,0,0,0.2); }
        .brand-title { font-family: 'Bebas Neue', sans-serif; letter-spacing: 3px; font-size: 28px; background: linear-gradient(135deg, var(--coffee-accent), #f5d9b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-item { position: relative; transition: all 0.3s; }
        .nav-item::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 0; height: 60%; background: var(--coffee-accent); transition: width 0.3s; border-radius: 0 4px 4px 0; }
        .nav-item:hover::before, .nav-item.active::before { width: 4px; }
        .nav-item.active { background: rgba(199,149,109,0.15); }
        .stat-card { background: white; border-radius: 20px; padding: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s; border-left: 5px solid; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 30px rgba(0,0,0,0.15); }
        table tbody tr { transition: all 0.2s; }
        table tbody tr:hover { background: rgba(199,149,109,0.05); }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <aside class="sidebar w-64 text-white flex-shrink-0 flex flex-col">
        <div class="p-6 border-b border-gray-700/50">
            <div class="brand-title mb-1">AFTERHOURS</div>
            <div class="text-xs text-gray-400 tracking-wider">COFFEE MANAGEMENT</div>
        </div>
        <nav id="sidebar-nav" class="flex-1 p-5 space-y-2 overflow-y-auto"></nav>
        <div class="p-5 border-t border-gray-700/50">
            <div class="text-xs text-gray-400">Logged in as</div>
            <div class="text-sm font-semibold mb-2" id="user-label">Loading...</div>
            <div id="page-role-badge" style="margin-bottom:8px;"></div>
            <button onclick="handleLogout()" class="w-full py-2 px-4 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-semibold transition-all text-white border border-white/20">Log Out</button>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8">
        <header class="mb-8">
            <h1 class="text-5xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">Sales Overview</h1>
            <p class="text-gray-500 mt-1">Quick view of sales performance</p>
        </header>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-7">
            <div class="stat-card border-green-500"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">This Month's Sales</p><h3 id="month-sales" class="text-3xl font-bold text-gray-800">₱ 0</h3></div>
            <div class="stat-card border-blue-500"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">Total Revenue</p><h3 id="total-rev" class="text-3xl font-bold text-gray-800">₱ 0</h3></div>
            <div class="stat-card border-amber-500"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">This Month Orders</p><h3 id="month-orders" class="text-3xl font-bold text-gray-800">0</h3></div>
            <div class="stat-card border-purple-500"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">Avg Order Value</p><h3 id="avg-order" class="text-3xl font-bold text-gray-800">₱ 0</h3></div>
        </div>

        <!-- Most Purchased + Top Customers -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-7">
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="font-bold text-lg text-gray-700 mb-4">🏆 Most Purchased Products</h3>
                <div id="top-products" class="space-y-3"></div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="font-bold text-lg text-gray-700 mb-4">👑 Top Customers</h3>
                <div id="top-customers" class="space-y-3"></div>
            </div>
        </div>

        <!-- Sales History -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-5 border-b bg-gray-50"><h3 class="font-bold text-lg">📊 Sales History</h3></div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b">
                        <tr><th class="p-4 text-left">Date</th><th class="p-4 text-left">Order</th><th class="p-4 text-left">Items</th><th class="p-4 text-left">Method</th><th class="p-4 text-left">Status</th><th class="p-4 text-right">Total</th></tr>
                    </thead>
                    <tbody id="sales-table" class="divide-y text-sm"></tbody>
                </table>
            </div>
        </div>
    </main>

<script>
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.html';}}
function getAppData(){return JSON.parse(localStorage.getItem('afterhoursData')||'{}');}

(function(){
    var session=getSession();
    if(!session){window.location.replace('login.html');return;}
    if(!checkPageAccess(session.role, 'sales.html')) return;
    document.addEventListener('DOMContentLoaded',function(){
        injectNav(session.role, 'sales.html');
        document.getElementById('user-label').textContent=session.name||session.email;
        document.getElementById('page-role-badge').innerHTML='<span style="background:rgba(168,85,247,0.2);color:#d8b4fe;font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;">'+(session.role==='admin'?'Admin':'Manager')+' View</span>';
        initSales();
    });
})();

function initSales(){
    var d=getAppData();
    var tx=(d.transactions||[]).filter(function(t){return t.status!=='Cancelled';});
    var now=new Date();
    var monthStart=new Date(now.getFullYear(),now.getMonth(),1);
    var monthTx=tx.filter(function(t){return new Date(t.timestamp)>=monthStart;});

    // Summary
    var monthSales=monthTx.reduce(function(s,t){return s+t.total;},0);
    var totalRev=tx.reduce(function(s,t){return s+t.total;},0);
    var avg=monthTx.length?monthSales/monthTx.length:0;
    document.getElementById('month-sales').textContent='₱ '+monthSales.toFixed(0);
    document.getElementById('total-rev').textContent='₱ '+totalRev.toFixed(0);
    document.getElementById('month-orders').textContent=monthTx.length;
    document.getElementById('avg-order').textContent='₱ '+avg.toFixed(0);

    // Top products
    var counts={};
    tx.forEach(function(t){
        (t.items||'').split(',').forEach(function(part){
            var m=part.trim().match(/^(\d+)x (.+)$/);
            if(m){var k=m[2].trim();counts[k]=(counts[k]||0)+parseInt(m[1]);}
        });
    });
    var topP=Object.entries(counts).sort(function(a,b){return b[1]-a[1];}).slice(0,6);
    var maxC=topP.length?topP[0][1]:1;
    var tpEl=document.getElementById('top-products');
    tpEl.innerHTML=topP.length?topP.map(function(e,i){
        var pct=(e[1]/maxC)*100;
        return '<div class="flex items-center gap-3"><span class="text-xs font-bold text-gray-400 w-4">'+(i+1)+'</span><div class="flex-1"><div class="flex justify-between text-xs mb-1"><span class="font-semibold text-gray-700">'+e[0]+'</span><span class="text-gray-500">'+e[1]+' sold</span></div><div class="w-full bg-gray-100 h-2 rounded-full"><div class="bg-amber-500 h-2 rounded-full" style="width:'+pct+'%"></div></div></div></div>';
    }).join(''):'<p class="text-gray-400 text-sm">No data yet.</p>';

    // Top customers
    var custSpend={};
    tx.forEach(function(t){
        var name=t.customerName||(t.processedBy?'Walk-in ('+t.processedBy+')':'Walk-in');
        custSpend[name]=(custSpend[name]||0)+t.total;
    });
    var topC=Object.entries(custSpend).sort(function(a,b){return b[1]-a[1];}).slice(0,5);
    var tcEl=document.getElementById('top-customers');
    tcEl.innerHTML=topC.length?topC.map(function(e,i){
        return '<div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0"><div class="flex items-center gap-3"><span class="text-xs font-bold text-gray-400">'+(i+1)+'</span><span class="font-semibold text-gray-700 text-sm">'+e[0]+'</span></div><span class="font-bold text-amber-700 text-sm">₱'+e[1].toFixed(0)+'</span></div>';
    }).join(''):'<p class="text-gray-400 text-sm">No data yet.</p>';

    // Sales history
    var recent=[...tx].sort(function(a,b){return new Date(b.timestamp)-new Date(a.timestamp);}).slice(0,30);
    var mIcons={Cash:'💵',BankTransfer:'🏦',GCash:'📱',Maya:'💜'};
    document.getElementById('sales-table').innerHTML=recent.map(function(t){
        var dt=new Date(t.timestamp);
        return '<tr class="hover:bg-amber-50/20 transition"><td class="p-4 text-gray-500 text-xs">'+dt.toLocaleDateString('en-PH',{month:'short',day:'2-digit'})+'</td><td class="p-4 font-bold text-gray-800">#'+t.id+'</td><td class="p-4 text-gray-600 text-xs max-w-xs truncate">'+t.items+'</td><td class="p-4 text-xs font-semibold">'+(mIcons[t.paymentMethod]||'💵')+' '+(t.paymentMethod||'Cash')+'</td><td class="p-4"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-full text-xs font-bold">'+t.status+'</span></td><td class="p-4 text-right font-bold text-gray-800">₱'+t.total.toFixed(2)+'</td></tr>';
    }).join('')||'<tr><td colspan="6" class="p-8 text-center text-gray-400">No sales data.</td></tr>';
}
</script>
</body>
</html>
