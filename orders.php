<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Order Management</title>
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
        <header class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-5xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">Order Management</h1>
                <p class="text-gray-500 mt-1">View and manage all orders</p>
            </div>
        </header>

        <!-- Filters -->
        <div class="bg-white rounded-2xl p-5 border-2 border-gray-100 flex justify-between items-center mb-6">
            <div class="flex gap-3">
                <input type="text" id="order-search" oninput="renderOrders()" placeholder="🔍 Search orders..." class="border-2 border-gray-200 p-2.5 rounded-xl text-sm w-64 outline-none focus:border-amber-500">
                <select id="order-filter" onchange="renderOrders()" class="border-2 border-gray-200 p-2.5 rounded-xl text-sm bg-white outline-none focus:border-amber-500">
                    <option value="all">All Orders</option>
                    <option value="Completed">Completed</option>
                    <option value="Pending">Pending</option>
                    <option value="Cancelled">Cancelled</option>
                    <option value="In Transit">In Transit</option>
                </select>
                <select id="order-type-filter" onchange="renderOrders()" class="border-2 border-gray-200 p-2.5 rounded-xl text-sm bg-white outline-none focus:border-amber-500">
                    <option value="all">All Types</option>
                    <option value="Walk-in">Walk-in</option>
                    <option value="Delivery">Online Order</option>
                </select>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-500 text-xs uppercase font-bold">
                    <tr>
                        <th class="p-4 text-left">Date</th>
                        <th class="p-4 text-left">Order ID</th>
                        <th class="p-4 text-left">Customer</th>
                        <th class="p-4 text-left">Items</th>
                        <th class="p-4 text-left">Type</th>
                        <th class="p-4 text-left">Payment</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody id="orders-table" class="text-sm divide-y"></tbody>
            </table>
            <div id="no-orders" class="hidden text-center py-14 text-gray-400"><div class="text-6xl mb-3">📋</div><p>No orders found</p></div>
        </div>
    </main>

<script>
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.html';}}
function getAppData(){return JSON.parse(localStorage.getItem('afterhoursData')||'{}');}

(function(){
    var session=getSession();
    if(!session){window.location.replace('login.html');return;}
    if(!checkPageAccess(session.role, 'orders.html')) return;
    document.addEventListener('DOMContentLoaded',function(){
        injectNav(session.role, 'orders.html');
        document.getElementById('user-label').textContent=session.name||session.email;
        var roleColors={admin:'rgba(239,68,68,0.2);color:#fca5a5',manager:'rgba(168,85,247,0.2);color:#d8b4fe',inventory_staff:'rgba(34,197,94,0.2);color:#86efac'};
        var roleLabels={admin:'Admin',manager:'Manager',inventory_staff:'Inventory Staff'};
        document.getElementById('page-role-badge').innerHTML='<span style="background:'+(roleColors[session.role]||'rgba(199,149,109,0.2);color:#c7956d')+';font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;">'+(roleLabels[session.role]||session.role)+'</span>';
        renderOrders();
    });
})();

function renderOrders(){
    var d=getAppData();
    var tx=(d.transactions||[]).concat((d.orders||[]).filter(function(o){return !d.transactions.find(function(t){return t.id===o.id;});}));
    var q=document.getElementById('order-search').value.toLowerCase();
    var statusF=document.getElementById('order-filter').value;
    var typeF=document.getElementById('order-type-filter').value;

    var filtered=tx.filter(function(t){
        var matchQ=!q||t.id.toString().includes(q)||(t.items||'').toLowerCase().includes(q)||(t.customerName||'').toLowerCase().includes(q);
        var matchS=statusF==='all'||t.status===statusF;
        var matchT=typeF==='all'||t.type===typeF;
        return matchQ&&matchS&&matchT;
    });

    var sorted=[...filtered].sort(function(a,b){return new Date(b.timestamp||b.createdAt||0)-new Date(a.timestamp||a.createdAt||0);});

    var tbody=document.getElementById('orders-table');
    var noOrders=document.getElementById('no-orders');

    if(!sorted.length){tbody.innerHTML='';noOrders.classList.remove('hidden');return;}
    noOrders.classList.add('hidden');

    var mIcons={Cash:'💵',BankTransfer:'🏦',GCash:'📱',Maya:'💜'};
    tbody.innerHTML=sorted.map(function(t){
        var dt=new Date(t.timestamp||t.createdAt);
        var ds=dt.toLocaleDateString('en-PH',{month:'short',day:'2-digit',year:'numeric'});
        var ts=dt.toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit'});
        var sc=t.status==='Completed'?'text-green-600 bg-green-50':t.status==='Cancelled'?'text-red-600 bg-red-50':t.status==='In Transit'?'text-blue-600 bg-blue-50':'text-amber-600 bg-amber-50';
        var mi=mIcons[t.paymentMethod]||'💵';
        var custName=t.customerName||(t.type==='Walk-in'?'Walk-in':'Customer');
        return '<tr class="hover:bg-amber-50/20 transition">'+
            '<td class="p-4 text-gray-500 text-xs">'+ds+'<br>'+ts+'</td>'+
            '<td class="p-4 font-bold text-gray-800">#'+t.id+'</td>'+
            '<td class="p-4 text-gray-700 text-sm">'+custName+'</td>'+
            '<td class="p-4 text-gray-600 text-xs max-w-xs truncate">'+(t.items||'')+'</td>'+
            '<td class="p-4"><span class="px-2 py-1 '+(t.type==='Walk-in'?'bg-gray-100 text-gray-700':'bg-blue-100 text-blue-700')+' rounded-full text-xs font-semibold">'+(t.type||'Walk-in')+'</span></td>'+
            '<td class="p-4 text-gray-700 text-xs font-semibold">'+mi+' '+(t.paymentMethod||'Cash')+'</td>'+
            '<td class="p-4"><span class="'+sc+' px-2 py-1 rounded-full text-xs font-bold">'+t.status+'</span></td>'+
            '<td class="p-4 text-right font-bold text-gray-800">₱'+(t.total||0).toFixed(2)+'</td>'+
        '</tr>';
    }).join('');
}
</script>
</body>
</html>
