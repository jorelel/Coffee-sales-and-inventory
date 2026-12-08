<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Sales Reports</title>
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
        .chart-bar { transition: height 0.6s cubic-bezier(0.4,0,0.2,1); }
        .filter-btn { padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 12px; border: none; cursor: pointer; transition: all 0.2s; }
        .filter-btn.active { background: var(--coffee-accent); color: white; }
        .filter-btn:not(.active) { background: white; color: #7a5c4a; border: 2px solid #ddd0c4; }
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
            <div id="rep-role-badge" style="margin-bottom:8px;"></div>
            <button onclick="handleLogout()" class="w-full py-2 px-4 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-semibold transition-all text-white border border-white/20">Log Out</button>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8">
        <header class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-5xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">Sales Reports</h1>
                <p class="text-gray-500 mt-1">Revenue analysis · Payment breakdown · Transaction history</p>
            </div>
            <div class="flex gap-3 items-center flex-wrap">
                <div class="flex gap-2 items-center">
                    <label class="text-xs font-bold text-gray-500">From:</label>
                    <input type="date" id="date-from" onchange="updateReports()" class="border-2 border-gray-200 p-2 rounded-xl text-sm outline-none focus:border-amber-500">
                    <label class="text-xs font-bold text-gray-500">To:</label>
                    <input type="date" id="date-to" onchange="updateReports()" class="border-2 border-gray-200 p-2 rounded-xl text-sm outline-none focus:border-amber-500">
                </div>
                <div class="flex gap-2">
                    <button class="filter-btn active" id="fr-today"  onclick="setRange('today')">Today</button>
                    <button class="filter-btn"        id="fr-week"   onclick="setRange('week')">Week</button>
                    <button class="filter-btn"        id="fr-month"  onclick="setRange('month')">Month</button>
                    <button class="filter-btn"        id="fr-all"    onclick="setRange('all')">All Time</button>
                </div>
                <button onclick="printReport()" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition">🖨️ Print Report</button>
                <button onclick="exportCSV()" class="bg-gradient-to-r from-amber-500 to-amber-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition">📊 Export CSV</button>
            </div>
        </header>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-7">
            <div class="stat-card border-green-500"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">Revenue</p><h3 id="r-revenue" class="text-3xl font-bold text-gray-800">₱ 0</h3></div>
            <div class="stat-card border-blue-500"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">Transactions</p><h3 id="r-orders" class="text-3xl font-bold text-gray-800">0</h3></div>
            <div class="stat-card border-amber-500"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">Avg. Order</p><h3 id="r-avg" class="text-3xl font-bold text-gray-800">₱ 0</h3></div>
            <div class="stat-card border-red-500"><p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">Cancelled</p><h3 id="r-cancelled" class="text-3xl font-bold text-red-600">0</h3></div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-7">
            <!-- Daily Sales Chart -->
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="font-bold text-lg text-gray-700 mb-5">📅 Daily Sales (₱)</h3>
                <div class="flex items-end justify-between h-44 px-2 gap-2" id="sales-chart"></div>
            </div>

            <!-- Payment Method Breakdown -->
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="font-bold text-lg text-gray-700 mb-5">💳 Payment Methods</h3>
                <div id="payment-chart" class="space-y-4"></div>
            </div>
        </div>

        <!-- Channel breakdown -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-7">
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="font-bold text-lg text-gray-700 mb-4">🏪 Order Channels</h3>
                <div id="channels-chart" class="space-y-4"></div>
            </div>
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="font-bold text-lg text-gray-700 mb-4">🏆 Top Selling Items</h3>
                <div id="top-items" class="space-y-3"></div>
            </div>
        </div>

        <!-- Transaction Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-5 border-b bg-gray-50 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <h3 class="font-bold text-lg">Transaction History</h3>
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" id="show-cancelled" onchange="updateReports()" class="w-4 h-4 accent-amber-500">
                        <span class="text-gray-600 font-medium">Show Cancelled</span>
                    </label>
                </div>
                <input type="text" id="tx-search" oninput="filterTxTable()" placeholder="🔍 Search..." class="border-2 border-gray-200 p-2 rounded-xl text-sm outline-none focus:border-amber-500 w-60">
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b">
                        <tr>
                            <th class="p-4 text-left">Date/Time</th>
                            <th class="p-4 text-left">Order ID</th>
                            <th class="p-4 text-left">Items</th>
                            <th class="p-4 text-left">Type</th>
                            <th class="p-4 text-left">Method</th>
                            <th class="p-4 text-left">Processed By</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody id="tx-table" class="divide-y text-sm"></tbody>
                </table>
            </div>
            <div id="no-tx" class="hidden text-center py-14 text-gray-400"><div class="text-6xl mb-3">📊</div><p>No transactions found</p></div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
            <a href="sales.html" class="bg-white p-5 rounded-2xl shadow-lg text-center hover:shadow-xl transition cursor-pointer block" style="text-decoration:none;">
                <div class="text-3xl mb-2">💰</div>
                <div class="text-sm font-bold text-gray-700">Monthly Sales</div>
            </a>
            <a href="orders.html" class="bg-white p-5 rounded-2xl shadow-lg text-center hover:shadow-xl transition cursor-pointer block" style="text-decoration:none;">
                <div class="text-3xl mb-2">📚</div>
                <div class="text-sm font-bold text-gray-700">Monthly Orders</div>
            </a>
            <a href="inventory.html" class="bg-white p-5 rounded-2xl shadow-lg text-center hover:shadow-xl transition cursor-pointer block" style="text-decoration:none;">
                <div class="text-3xl mb-2">🔄</div>
                <div class="text-sm font-bold text-gray-700">Stock History</div>
            </a>
            <a href="delivery.html" class="bg-white p-5 rounded-2xl shadow-lg text-center hover:shadow-xl transition cursor-pointer block" style="text-decoration:none;">
                <div class="text-3xl mb-2">📦</div>
                <div class="text-sm font-bold text-gray-700">Stock Returns</div>
            </a>
        </div>
    </main>

<script>
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.html';}}
function getAppData(){return JSON.parse(localStorage.getItem('afterhoursData')||'{}');}

(function(){
    var session=getSession();
    if(!session){window.location.replace('login.html');return;}
    if(!checkPageAccess(session.role, 'reports.html')) return;
    document.addEventListener('DOMContentLoaded',function(){
        injectNav(session.role, 'reports.html');
        document.getElementById('user-label').textContent=session.name||session.email;
        var c=session.role==='manager'?'rgba(168,85,247,0.2);color:#d8b4fe':'rgba(239,68,68,0.2);color:#fca5a5';
        document.getElementById('rep-role-badge').innerHTML='<span style="background:'+c+';font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;">'+(session.role==='manager'?'Manager':'Admin')+' View</span>';
        currentRange='today';
        updateReports();
        setInterval(updateReports,30000);
    });
})();

var currentRange='today';
var allTx=[], filteredTx=[];
var days=['SUN','MON','TUE','WED','THU','FRI','SAT'];

function setRange(r){
    currentRange=r;
    ['today','week','month','all'].forEach(function(x){
        document.getElementById('fr-'+x).classList.toggle('active',x===r);
    });
    updateReports();
}

function isToday(d){var t=new Date();return d.getDate()===t.getDate()&&d.getMonth()===t.getMonth()&&d.getFullYear()===t.getFullYear();}
function filterByRange(tx, range){
    var now=new Date(); var today=new Date(now.getFullYear(),now.getMonth(),now.getDate());
    var fromVal=document.getElementById('date-from').value;
    var toVal=document.getElementById('date-to').value;
    if(fromVal && toVal){
        var from=new Date(fromVal); var to=new Date(toVal); to.setHours(23,59,59,999);
        return tx.filter(function(t){ var d=new Date(t.timestamp); return d>=from && d<=to; });
    }
    return tx.filter(function(t){
        var d=new Date(t.timestamp);
        if(range==='today') return d>=today;
        if(range==='week'){var w=new Date(today);w.setDate(w.getDate()-7);return d>=w;}
        if(range==='month'){var m=new Date(today);m.setMonth(m.getMonth()-1);return d>=m;}
        return true;
    });
}

function updateReports(){
    var d=getAppData();
    allTx=d.transactions||[];
    var showCancelled=document.getElementById('show-cancelled').checked;
    var range=filterByRange(allTx,currentRange);
    filteredTx=showCancelled?range:range.filter(function(t){return t.status!=='Cancelled';});

    // Summary cards
    var revenue=filteredTx.reduce(function(s,t){return s+t.total;},0);
    var cancelled=range.filter(function(t){return t.status==='Cancelled';}).length;
    var nonCanc=filteredTx.filter(function(t){return t.status!=='Cancelled';});
    var avg=nonCanc.length?revenue/nonCanc.length:0;
    document.getElementById('r-revenue').textContent='₱'+revenue.toFixed(0);
    document.getElementById('r-orders').textContent=nonCanc.length;
    document.getElementById('r-avg').textContent='₱'+avg.toFixed(0);
    document.getElementById('r-cancelled').textContent=cancelled;

    renderSalesChart(filteredTx);
    renderPaymentChart(filteredTx);
    renderChannels(filteredTx);
    renderTopItems(filteredTx);
    renderTxTable(filteredTx);
}

function renderSalesChart(tx){
    var container=document.getElementById('sales-chart');
    var salesByDay={};
    for(var i=0;i<7;i++){var d2=new Date();d2.setDate(d2.getDate()-(6-i));salesByDay[days[d2.getDay()]]=0;}
    tx.filter(function(t){return t.status!=='Cancelled';}).forEach(function(t){var d3=new Date(t.timestamp);var k=days[d3.getDay()];if(salesByDay[k]!==undefined)salesByDay[k]+=t.total;});
    var vals=Object.values(salesByDay);
    var maxV=Math.max.apply(null,vals.concat([1]));
    container.innerHTML=Object.entries(salesByDay).map(function(entry){
        var day=entry[0],val=entry[1];
        var h=Math.max(2,(val/maxV)*100);
        return '<div class="flex flex-col items-center flex-1">' +
            '<div class="bg-gradient-to-t from-amber-500 to-amber-300 w-full rounded-t-lg chart-bar relative group" style="height:'+h+'%">' +
                '<div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap">₱'+val.toFixed(0)+'</div>' +
            '</div>' +
            '<span class="text-xs mt-2 text-gray-500 font-bold">'+day+'</span></div>';
    }).join('');
}

function renderPaymentChart(tx){
    var methods=['Cash','BankTransfer','GCash','Maya'];
    var icons={Cash:'💵',BankTransfer:'🏦',GCash:'📱',Maya:'💜'};
    var colors={Cash:'bg-gray-400',BankTransfer:'bg-blue-500',GCash:'bg-sky-400',Maya:'bg-purple-500'};
    var totals={Cash:0,BankTransfer:0,GCash:0,Maya:0};
    tx.filter(function(t){return t.status!=='Cancelled';}).forEach(function(t){
        var m=t.paymentMethod||'Cash';
        if(totals[m]!==undefined) totals[m]+=t.total; else totals['Cash']+=t.total;
    });
    var grand=Object.values(totals).reduce(function(a,b){return a+b;},0);
    var el=document.getElementById('payment-chart');
    if(grand===0){el.innerHTML='<p class="text-gray-400 text-sm text-center py-4">No data for selected period</p>';return;}
    el.innerHTML=methods.map(function(m){
        var pct=grand>0?(totals[m]/grand*100):0;
        return '<div><div class="flex justify-between text-xs font-semibold mb-1 text-gray-700"><span>'+icons[m]+' '+m+'</span><span>₱'+totals[m].toFixed(0)+' ('+pct.toFixed(0)+'%)</span></div>'+
            '<div class="w-full bg-gray-100 h-2.5 rounded-full"><div class="'+colors[m]+' h-2.5 rounded-full transition-all duration-700" style="width:'+pct+'%"></div></div></div>';
    }).join('');
}

function renderChannels(tx){
    var nonCanc=tx.filter(function(t){return t.status!=='Cancelled';});
    var walkin=nonCanc.filter(function(t){return t.type==='Walk-in';}).reduce(function(s,t){return s+t.total;},0);
    var delivery=nonCanc.filter(function(t){return t.type==='Delivery';}).reduce(function(s,t){return s+t.total;},0);
    var total=walkin+delivery||1;
    document.getElementById('channels-chart').innerHTML=
        '<div><div class="flex justify-between text-sm font-bold mb-1 text-gray-700"><span>🏪 Walk-in ('+(walkin/total*100).toFixed(0)+'%)</span><span>₱'+walkin.toFixed(0)+'</span></div><div class="w-full bg-gray-100 h-3 rounded-full"><div class="bg-amber-500 h-3 rounded-full" style="width:'+(walkin/total*100)+'%"></div></div></div>'+
        '<div><div class="flex justify-between text-sm font-bold mb-1 text-gray-700"><span>🚚 Delivery ('+(delivery/total*100).toFixed(0)+'%)</span><span>₱'+delivery.toFixed(0)+'</span></div><div class="w-full bg-gray-100 h-3 rounded-full"><div class="bg-blue-500 h-3 rounded-full" style="width:'+(delivery/total*100)+'%"></div></div></div>';
}

function renderTopItems(tx){
    var counts={};
    tx.filter(function(t){return t.status!=='Cancelled';}).forEach(function(t){
        t.items.split(',').forEach(function(part){
            var m=part.trim().match(/^(\d+)x (.+)$/);
            if(m){var k=m[2].trim();counts[k]=(counts[k]||0)+parseInt(m[1]);}
        });
    });
    var sorted=Object.entries(counts).sort(function(a,b){return b[1]-a[1];}).slice(0,6);
    var maxC=sorted.length?sorted[0][1]:1;
    var el=document.getElementById('top-items');
    if(!sorted.length){el.innerHTML='<p class="text-gray-400 text-sm">No sales data available.</p>';return;}
    el.innerHTML=sorted.map(function(entry,i){
        var name=entry[0],cnt=entry[1];
        var pct=(cnt/maxC)*100;
        return '<div class="flex items-center gap-3"><span class="text-xs font-bold text-gray-400 w-4">'+(i+1)+'</span>'+
            '<div class="flex-1"><div class="flex justify-between text-xs mb-1"><span class="font-semibold text-gray-700">'+name+'</span><span class="text-gray-500">'+cnt+' sold</span></div>'+
            '<div class="w-full bg-gray-100 h-2 rounded-full"><div class="bg-amber-500 h-2 rounded-full" style="width:'+pct+'%"></div></div></div></div>';
    }).join('');
}

function renderTxTable(tx){
    var tbody=document.getElementById('tx-table');
    var noTx=document.getElementById('no-tx');
    var sorted=[...tx].sort(function(a,b){return new Date(b.timestamp)-new Date(a.timestamp);});
    if(!sorted.length){tbody.innerHTML='';noTx.classList.remove('hidden');return;}
    noTx.classList.add('hidden');
    var mIcons={Cash:'💵',BankTransfer:'🏦',GCash:'📱',Maya:'💜'};
    tbody.innerHTML=sorted.map(function(t){
        var dt=new Date(t.timestamp);
        var ds=dt.toLocaleDateString('en-PH',{month:'short',day:'2-digit'});
        var ts=dt.toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit'});
        var sc=t.status==='Completed'?'text-green-600 bg-green-50':t.status==='Cancelled'?'text-red-600 bg-red-50':t.status==='In Transit'?'text-blue-600 bg-blue-50':'text-amber-600 bg-amber-50';
        var mi=mIcons[t.paymentMethod]||'💵';
        return '<tr class="hover:bg-amber-50/20 transition '+(t.status==='Cancelled'?'opacity-60':'')+'">'+
            '<td class="p-4 text-gray-500 text-xs">'+ds+'<br>'+ts+'</td>'+
            '<td class="p-4 font-bold text-gray-800">#'+t.id+'</td>'+
            '<td class="p-4 text-gray-600 text-xs max-w-xs truncate">'+t.items+'</td>'+
            '<td class="p-4"><span class="px-2 py-1 '+(t.type==='Walk-in'?'bg-gray-100 text-gray-700':'bg-blue-100 text-blue-700')+' rounded-full text-xs font-semibold">'+t.type+'</span></td>'+
            '<td class="p-4 text-gray-700 text-xs font-semibold">'+mi+' '+(t.paymentMethod||'Cash')+'</td>'+
            '<td class="p-4 text-gray-500 text-xs">'+(t.processedBy||'—')+'</td>'+
            '<td class="p-4"><span class="'+sc+' px-2 py-1 rounded-full text-xs font-bold">'+t.status+'</span>'+
                (t.status==='Cancelled'&&t.voidReason?'<br><span class="text-gray-400 text-xs">'+t.voidReason+'</span>':'')+
            '</td>'+
            '<td class="p-4 text-right font-bold '+(t.status==='Cancelled'?'text-red-500 line-through':'text-gray-800')+'">₱'+t.total.toFixed(2)+'</td>'+
        '</tr>';
    }).join('');
}

function filterTxTable(){
    var q=document.getElementById('tx-search').value.toLowerCase();
    var filtered=filteredTx.filter(function(t){
        return t.id.toString().includes(q)||t.items.toLowerCase().includes(q)||t.type.toLowerCase().includes(q)||(t.processedBy||'').toLowerCase().includes(q)||(t.paymentMethod||'').toLowerCase().includes(q);
    });
    renderTxTable(filtered);
}

function exportCSV(){
    var d=getAppData(); var tx=d.transactions||[];
    var csv=[['Date','Order ID','Items','Type','Payment Method','Ref No.','Processed By','Status','Total'],
        ...tx.map(function(t){
            var ref=(t.paymentDetails&&t.paymentDetails.ref)||'';
            return [new Date(t.timestamp).toLocaleString(),t.id,'"'+t.items+'"',t.type,t.paymentMethod||'Cash',ref,t.processedBy||'',t.status,'₱'+t.total.toFixed(2)];
        })].map(function(r){return r.join(',');}).join('\n');
    var blob=new Blob([csv],{type:'text/csv'});
    var url=URL.createObjectURL(blob);
    var a=document.createElement('a');a.href=url;a.download='transactions_'+new Date().toISOString().split('T')[0]+'.csv';a.click();
    URL.revokeObjectURL(url);
}

function printReport(){
    var w = window.open('','_blank','width=900,height=700');
    var rev = document.getElementById('r-revenue').textContent;
    var orders = document.getElementById('r-orders').textContent;
    var avg = document.getElementById('r-avg').textContent;
    var cancelled = document.getElementById('r-cancelled').textContent;
    var txTable = document.querySelector('#tx-table').parentElement.outerHTML;
    w.document.write('<html><head><title>AfterHours Report</title><style>body{font-family:Outfit,sans-serif;padding:30px;}table{width:100%;border-collapse:collapse;}th,td{border:1px solid #ddd;padding:8px;text-align:left;font-size:12px;}th{background:#f5f5f5;}.summary{display:flex;gap:20px;margin-bottom:20px;}.summary div{flex:1;padding:16px;border:2px solid #ddd;border-radius:10px;text-align:center;}.summary h3{font-size:24px;margin:0;}.summary p{font-size:11px;color:#888;margin:4px 0 0;}</style></head><body>');
    w.document.write('<h1 style="font-size:28px;margin-bottom:4px;">AFTERHOURS — Sales Report</h1>');
    w.document.write('<p style="color:#888;margin-bottom:20px;">Generated: '+new Date().toLocaleString('en-PH')+'</p>');
    w.document.write('<div class="summary"><div><h3>'+rev+'</h3><p>Revenue</p></div><div><h3>'+orders+'</h3><p>Transactions</p></div><div><h3>'+avg+'</h3><p>Avg Order</p></div><div><h3>'+cancelled+'</h3><p>Cancelled</p></div></div>');
    w.document.write(txTable);
    w.document.write('</body></html>');
    w.document.close();
    w.print();
}
</script>
</body>
</html>
