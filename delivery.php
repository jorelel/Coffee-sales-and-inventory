<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Delivery Management</title>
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
        .order-card { background: white; border-radius: 20px; padding: 22px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s; border-left: 6px solid; }
        .order-card:hover { transform: translateX(5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        @keyframes fadeInUp { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
        .fade-in { animation: fadeInUp 0.4s ease-out; }
        .modal-bg { position:fixed;inset:0;background:rgba(0,0,0,0.6);backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;z-index:100; }
        .modal-box { background:white;border-radius:28px;padding:32px;width:100%;max-width:460px;box-shadow:0 20px 60px rgba(0,0,0,0.3); }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <aside class="sidebar w-64 text-white flex-shrink-0 flex flex-col">
        <div class="p-6 border-b border-gray-700/50">
            <div class="brand-title mb-1">AFTERHOURS</div>
            <div class="text-xs text-gray-400 tracking-wider">COFFEE MANAGEMENT</div>
        </div>
        <nav id="sidebar-nav" class="flex-1 p-5 space-y-2"></nav>
        <div class="p-5 border-t border-gray-700/50">
            <div class="text-xs text-gray-400">Logged in as</div>
            <div class="text-sm font-semibold mb-2" id="user-label">Loading...</div>
            <div id="del-role-badge" style="margin-bottom:8px;"></div>
            <button onclick="handleLogout()" class="w-full py-2 px-4 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-semibold transition-all text-white border border-white/20">Log Out</button>
        </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        <header class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-5xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">Delivery Orders</h1>
                <p class="text-gray-500 mt-1">Track, assign riders, and update delivery status</p>
            </div>
            <div class="flex gap-4">
                <div class="bg-white px-5 py-4 rounded-2xl shadow-md border-l-4 border-amber-500">
                    <span class="text-xs text-gray-500 block uppercase font-bold tracking-wider">Pending</span>
                    <span id="pending-count" class="text-2xl font-bold text-amber-600">0</span>
                </div>
                <div class="bg-white px-5 py-4 rounded-2xl shadow-md border-l-4 border-blue-500">
                    <span class="text-xs text-gray-500 block uppercase font-bold tracking-wider">In Transit</span>
                    <span id="transit-count" class="text-2xl font-bold text-blue-600">0</span>
                </div>
                <div class="bg-white px-5 py-4 rounded-2xl shadow-md border-l-4 border-green-500">
                    <span class="text-xs text-gray-500 block uppercase font-bold tracking-wider">Delivered Today</span>
                    <span id="delivered-count" class="text-2xl font-bold text-green-600">0</span>
                </div>
            </div>
        </header>

        <div class="flex gap-3 mb-6">
            <button id="tab-active"    onclick="switchTab('active')"    class="px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-amber-500 to-amber-600 text-white shadow-md">Active Orders</button>
            <button id="tab-completed" onclick="switchTab('completed')" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-white border-2 border-gray-200 text-gray-700 hover:border-amber-300 transition">Completed Today</button>
            <button id="tab-all"       onclick="switchTab('all')"       class="px-5 py-2.5 rounded-xl text-sm font-bold bg-white border-2 border-gray-200 text-gray-700 hover:border-amber-300 transition">All Orders</button>
        </div>

        <div id="orders-container" class="space-y-5"></div>
        <div id="empty-state" class="hidden text-center py-20 text-gray-400">
            <div class="text-7xl mb-4">📦</div>
            <h3 class="text-2xl font-bold mb-2">No Orders Found</h3>
            <p>No delivery orders for this filter.</p>
        </div>
    </main>

    <!-- Rider Modal -->
    <div id="rider-modal" class="modal-bg hidden">
        <div class="modal-box">
            <h3 class="text-3xl font-bold mb-5" style="font-family:'Bebas Neue',sans-serif;">Assign Rider</h3>
            <div style="margin-bottom:14px;"><label style="display:block;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.7px;color:#7a5c4a;margin-bottom:5px;">Order</label><input type="text" id="assign-order-label" readonly class="w-full border-2 border-gray-200 rounded-xl p-3 bg-gray-50 text-sm"></div>
            <div style="margin-bottom:14px;"><label style="display:block;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.7px;color:#7a5c4a;margin-bottom:5px;">Select Rider</label>
                <select id="assign-rider" class="w-full border-2 border-gray-200 rounded-xl p-3 text-sm bg-white outline-none">
                    <option value="">-- Choose Rider --</option>
                    <option>Juan Dela Cruz</option><option>Maria Santos</option><option>Pedro Reyes</option><option>Ana Garcia</option><option>Carlos Bautista</option>
                </select>
            </div>
            <div class="flex gap-3 mt-4">
                <button onclick="closeRiderModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold">Cancel</button>
                <button onclick="confirmAssignRider()" class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 text-white py-3 rounded-xl font-bold">Assign →</button>
            </div>
        </div>
    </div>

<script>
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.html';}}
function getAppData(){return JSON.parse(localStorage.getItem('afterhoursData')||'{}');}
function saveAppData(d){localStorage.setItem('afterhoursData',JSON.stringify(d));}

(function(){
    var session=getSession();
    if(!session){window.location.replace('login.html');return;}
    if(!checkPageAccess(session.role, 'delivery.html')) return;
    document.addEventListener('DOMContentLoaded',function(){
        injectNav(session.role, 'delivery.html');
        document.getElementById('user-label').textContent=session.name||session.email;
        var roleColors={admin:'rgba(239,68,68,0.2);color:#fca5a5',manager:'rgba(168,85,247,0.2);color:#d8b4fe',inventory_staff:'rgba(34,197,94,0.2);color:#86efac'};
        var roleLabels={admin:'Admin',manager:'Manager',inventory_staff:'Inventory Staff'};
        document.getElementById('del-role-badge').innerHTML='<span style="background:'+roleColors[session.role]+';font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;">'+roleLabels[session.role]+'</span>';
        init();
    });
})();

var currentTab='active', assigningOrderId=null;

function isToday(d){var t=new Date();return new Date(d).toDateString()===t.toDateString();}

function init(){ renderOrders(); updateStats(); setInterval(function(){updateStats();renderOrders();},10000); }

function updateStats(){
    var d=getAppData(); var orders=d.orders||[];
    document.getElementById('pending-count').textContent=orders.filter(function(o){return o.status==='Pending';}).length;
    document.getElementById('transit-count').textContent=orders.filter(function(o){return o.status==='In Transit';}).length;
    document.getElementById('delivered-count').textContent=orders.filter(function(o){return o.status==='Delivered'&&isToday(o.completedAt);}).length;
}

function renderOrders(){
    var d=getAppData(); var orders=d.orders||[];
    var container=document.getElementById('orders-container');
    var empty=document.getElementById('empty-state');
    var filtered;
    if(currentTab==='active') filtered=orders.filter(function(o){return o.status!=='Delivered'&&o.status!=='Cancelled';});
    else if(currentTab==='completed') filtered=orders.filter(function(o){return (o.status==='Delivered'||o.status==='Cancelled')&&isToday(o.completedAt||o.timestamp);});
    else filtered=orders;

    if(!filtered.length){container.classList.add('hidden');empty.classList.remove('hidden');return;}
    container.classList.remove('hidden');empty.classList.add('hidden');

    var sorted=[...filtered].sort(function(a,b){return new Date(b.timestamp||0)-new Date(a.timestamp||0);});
    container.innerHTML=sorted.map(function(order){
        var borderC=order.status==='In Transit'?'border-blue-500':order.status==='Pending'?'border-amber-500':order.status==='Delivered'?'border-green-500':'border-red-400';
        var statusBadgeCls=order.status==='In Transit'?'bg-blue-100 text-blue-700':order.status==='Pending'?'bg-amber-100 text-amber-700':order.status==='Delivered'?'bg-green-100 text-green-700':'bg-red-100 text-red-700';
        var emoji=order.status==='In Transit'?'🛵':order.status==='Pending'?'🥡':order.status==='Delivered'?'✅':'❌';
        return '<div class="order-card fade-in '+borderC+'">'+
            '<div class="flex justify-between items-start">'+
                '<div class="flex items-start gap-5">'+
                    '<div class="text-4xl mt-1">'+emoji+'</div>'+
                    '<div>'+
                        '<div class="flex items-center gap-3 mb-1">'+
                            '<p class="font-bold text-xl text-gray-800">Order #'+order.id+'</p>'+
                            '<span class="'+statusBadgeCls+' px-3 py-1 rounded-full text-xs font-bold uppercase">'+order.status+'</span>'+
                        '</div>'+
                        '<p class="text-gray-600 font-medium text-sm mb-1">'+order.items+'</p>'+
                        '<p class="text-sm text-gray-500">📍 '+(order.address||'Not specified')+'</p>'+
                        (order.total?'<p class="text-sm font-bold text-amber-700 mt-1">₱'+order.total.toFixed(2)+'</p>':'')+
                        (order.completedAt?'<p class="text-xs text-gray-400 mt-1">Completed: '+new Date(order.completedAt).toLocaleString('en-PH')+'</p>':'')+
                    '</div>'+
                '</div>'+
                '<div class="flex items-center gap-4 flex-shrink-0">'+
                    '<div class="text-right">'+
                        '<p class="text-xs text-gray-400 uppercase font-bold mb-1">Rider</p>'+
                        '<p class="'+(order.rider?'font-semibold text-gray-800':'text-gray-400 italic text-sm')+'">'+(order.rider||'Unassigned')+'</p>'+
                        (!order.rider&&order.status==='Pending'?'<button onclick="showRiderModal('+order.id+')" class="text-xs text-blue-600 hover:underline font-bold mt-1">Assign Rider</button>':'')+
                    '</div>'+
                    '<select onchange="updateStatus('+order.id+',this.value)" class="border-2 border-gray-200 p-2.5 rounded-xl text-sm bg-white font-semibold focus:border-amber-500 outline-none">'+
                        '<option value="Pending" '+(order.status==='Pending'?'selected':'')+'>Pending</option>'+
                        '<option value="In Transit" '+(order.status==='In Transit'?'selected':'')+'>In Transit</option>'+
                        '<option value="Delivered" '+(order.status==='Delivered'?'selected':'')+'>Delivered</option>'+
                        '<option value="Cancelled" '+(order.status==='Cancelled'?'selected':'')+'>Cancelled</option>'+
                    '</select>'+
                '</div>'+
            '</div>'+
        '</div>';
    }).join('');
}

function updateStatus(orderId, newStatus){
    var d=getAppData(); var orders=d.orders||[];
    var order=orders.find(function(o){return o.id===orderId;});
    if(!order) return;
    if(newStatus==='In Transit'&&!order.rider){
        alert('Please assign a rider before marking as In Transit!');
        renderOrders(); return;
    }
    order.status=newStatus;
    if(newStatus==='Delivered'||newStatus==='Cancelled') order.completedAt=new Date().toISOString();

    // Sync transaction status
    var tx=(d.transactions||[]).find(function(t){return t.id===orderId;});
    if(tx){
        if(newStatus==='Delivered') tx.status='Completed';
        else if(newStatus==='Cancelled') tx.status='Cancelled';
    }

    saveAppData(d); updateStats(); renderOrders();
}

function switchTab(tab){
    currentTab=tab;
    var tabs=['active','completed','all'];
    tabs.forEach(function(t){
        var btn=document.getElementById('tab-'+t);
        if(t===tab){btn.className='px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-amber-500 to-amber-600 text-white shadow-md';}
        else{btn.className='px-5 py-2.5 rounded-xl text-sm font-bold bg-white border-2 border-gray-200 text-gray-700 hover:border-amber-300 transition';}
    });
    renderOrders();
}

function showRiderModal(orderId){
    assigningOrderId=orderId;
    var d=getAppData();
    var order=(d.orders||[]).find(function(o){return o.id===orderId;});
    document.getElementById('assign-order-label').value='#'+orderId+(order?' — '+order.items.split(',')[0]:'');
    document.getElementById('assign-rider').value='';
    document.getElementById('rider-modal').classList.remove('hidden');
}
function closeRiderModal(){document.getElementById('rider-modal').classList.add('hidden');assigningOrderId=null;}
function confirmAssignRider(){
    var rider=document.getElementById('assign-rider').value;
    if(!rider){alert('Please select a rider.');return;}
    var d=getAppData();
    var order=(d.orders||[]).find(function(o){return o.id===assigningOrderId;});
    if(order){order.rider=rider;order.status='In Transit';saveAppData(d);updateStats();renderOrders();}
    closeRiderModal();
}
</script>
</body>
</html>
