<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Customers</title>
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
        .modal { backdrop-filter: blur(10px); }
        .modal-box { background: white; border-radius: 28px; padding: 32px; width: 100%; max-width: 520px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .field-row { margin-bottom: 14px; }
        .field-row label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; color: #7a5c4a; margin-bottom: 5px; }
        .field-row input { width: 100%; border: 2px solid #ddd0c4; border-radius: 10px; padding: 10px 14px; font-size: 14px; font-family: 'Outfit',sans-serif; outline: none; transition: border-color 0.2s; }
        .field-row input:focus { border-color: var(--coffee-accent); }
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
                <h1 class="text-5xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">Customers</h1>
                <p class="text-gray-500 mt-1">Manage customer accounts and order history</p>
            </div>
        </header>

        <div class="bg-white rounded-t-2xl p-5 border-2 border-gray-100 flex justify-between items-center">
            <input type="text" id="cust-search" oninput="renderCustomers()" placeholder="🔍 Search customers..." class="border-2 border-gray-200 p-2.5 rounded-xl text-sm w-64 outline-none focus:border-amber-500">
        </div>

        <div class="bg-white rounded-b-2xl shadow-lg border-2 border-t-0 border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-500 text-xs uppercase font-bold">
                    <tr>
                        <th class="p-4 text-left">Name</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Phone</th>
                        <th class="p-4 text-left">Orders</th>
                        <th class="p-4 text-left">Joined</th>
                        <th class="p-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="cust-table" class="text-sm divide-y"></tbody>
            </table>
            <div id="no-cust" class="hidden text-center py-14 text-gray-400"><div class="text-6xl mb-3">👥</div><p>No customers found</p></div>
        </div>
    </main>

    <!-- View Orders Modal -->
    <div id="orders-modal" class="modal hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
        <div class="modal-box" style="max-width:600px;max-height:80vh;overflow-y:auto;">
            <h3 class="text-3xl font-bold mb-4" id="orders-modal-title" style="font-family:'Bebas Neue',sans-serif;">Order History</h3>
            <div id="orders-modal-content" class="space-y-3"></div>
            <button onclick="document.getElementById('orders-modal').classList.add('hidden')" class="w-full mt-4 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-200">Close</button>
        </div>
    </div>

    <!-- Edit Customer Modal -->
    <div id="edit-modal" class="modal hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
        <div class="modal-box">
            <h3 class="text-3xl font-bold mb-5" style="font-family:'Bebas Neue',sans-serif;">Edit Customer</h3>
            <div class="field-row"><label>Name</label><input type="text" id="edit-name"></div>
            <div class="field-row"><label>Email</label><input type="email" id="edit-email"></div>
            <div class="field-row"><label>Phone</label><input type="tel" id="edit-phone"></div>
            <div class="flex gap-3 mt-4">
                <button onclick="document.getElementById('edit-modal').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold">Cancel</button>
                <button onclick="saveCustomer()" class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 text-white py-3 rounded-xl font-bold">Save</button>
            </div>
        </div>
    </div>

<script>
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.html';}}
function getAppData(){return JSON.parse(localStorage.getItem('afterhoursData')||'{}');}
function saveAppData(d){localStorage.setItem('afterhoursData',JSON.stringify(d));}

var editingCustId=null;

(function(){
    var session=getSession();
    if(!session){window.location.replace('login.html');return;}
    if(!checkPageAccess(session.role, 'customers.html')) return;
    document.addEventListener('DOMContentLoaded',function(){
        injectNav(session.role, 'customers.html');
        document.getElementById('user-label').textContent=session.name||session.email;
        document.getElementById('page-role-badge').innerHTML='<span style="background:rgba(168,85,247,0.2);color:#d8b4fe;font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;">'+(session.role==='admin'?'Admin':'Manager')+'</span>';
        renderCustomers();
    });
})();

function renderCustomers(){
    var d=getAppData();
    var custs=d.customers||[];
    var q=document.getElementById('cust-search').value.toLowerCase();
    var filtered=custs.filter(function(c){
        return !q||c.name.toLowerCase().includes(q)||c.email.toLowerCase().includes(q)||(c.phone||'').includes(q);
    });
    var tbody=document.getElementById('cust-table');
    var noCust=document.getElementById('no-cust');
    if(!filtered.length){tbody.innerHTML='';noCust.classList.remove('hidden');return;}
    noCust.classList.add('hidden');
    var orders=d.orders||[];
    tbody.innerHTML=filtered.map(function(c){
        var custOrders=orders.filter(function(o){return o.customerId===c.id;});
        return '<tr class="hover:bg-amber-50/20 transition">'+
            '<td class="p-4 font-bold text-gray-800">'+c.name+'</td>'+
            '<td class="p-4 text-gray-600 text-sm">'+c.email+'</td>'+
            '<td class="p-4 text-gray-600 text-sm">'+(c.phone||'—')+'</td>'+
            '<td class="p-4"><span class="bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs font-bold">'+custOrders.length+' orders</span></td>'+
            '<td class="p-4 text-gray-500 text-xs">'+(c.createdAt?new Date(c.createdAt).toLocaleDateString('en-PH'):'—')+'</td>'+
            '<td class="p-4 text-center space-x-2">'+
                '<button onclick="viewOrders('+c.id+')" class="text-blue-600 font-bold text-xs hover:underline">View</button>'+
                '<button onclick="editCustomer('+c.id+')" class="text-amber-600 font-bold text-xs hover:underline">Edit</button>'+
                '<button onclick="deleteCustomer('+c.id+')" class="text-red-500 font-bold text-xs hover:underline">Delete</button>'+
            '</td></tr>';
    }).join('');
}

function viewOrders(custId){
    var d=getAppData();
    var c=(d.customers||[]).find(function(x){return x.id===custId;});
    var orders=(d.orders||[]).filter(function(o){return o.customerId===custId;});
    document.getElementById('orders-modal-title').textContent='Orders — '+(c?c.name:'Customer');
    var el=document.getElementById('orders-modal-content');
    if(!orders.length){el.innerHTML='<p class="text-gray-400 text-sm text-center py-4">No orders found.</p>';}
    else {
        el.innerHTML=orders.sort(function(a,b){return new Date(b.timestamp||0)-new Date(a.timestamp||0);}).map(function(o){
            var sc=o.status==='Completed'?'bg-green-100 text-green-700':o.status==='Cancelled'?'bg-red-100 text-red-700':'bg-amber-100 text-amber-700';
            return '<div class="bg-gray-50 rounded-xl p-4"><div class="flex justify-between mb-1"><span class="font-bold text-gray-800">#'+o.id+'</span><span class="'+sc+' px-2 py-0.5 rounded-full text-xs font-bold">'+o.status+'</span></div><p class="text-sm text-gray-600">'+o.items+'</p><div class="flex justify-between mt-2 text-xs text-gray-400"><span>'+new Date(o.timestamp||o.createdAt).toLocaleDateString('en-PH')+'</span><span class="font-bold text-amber-700">₱'+(o.total||0).toFixed(2)+'</span></div></div>';
        }).join('');
    }
    document.getElementById('orders-modal').classList.remove('hidden');
}

function editCustomer(id){
    var d=getAppData();
    var c=(d.customers||[]).find(function(x){return x.id===id;});
    if(!c) return;
    editingCustId=id;
    document.getElementById('edit-name').value=c.name;
    document.getElementById('edit-email').value=c.email;
    document.getElementById('edit-phone').value=c.phone||'';
    document.getElementById('edit-modal').classList.remove('hidden');
}

function saveCustomer(){
    if(!editingCustId) return;
    var d=getAppData();
    var c=(d.customers||[]).find(function(x){return x.id===editingCustId;});
    if(!c) return;
    c.name=document.getElementById('edit-name').value.trim();
    c.email=document.getElementById('edit-email').value.trim();
    c.phone=document.getElementById('edit-phone').value.trim();
    if(!c.name||!c.email){alert('Name and email are required.');return;}
    saveAppData(d);
    document.getElementById('edit-modal').classList.add('hidden');
    editingCustId=null;
    renderCustomers();
}

function deleteCustomer(id){
    if(!confirm('Delete this customer? This cannot be undone.')) return;
    var d=getAppData();
    d.customers=(d.customers||[]).filter(function(c){return c.id!==id;});
    saveAppData(d);
    renderCustomers();
}
</script>
</body>
</html>
