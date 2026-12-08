<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Suppliers</title>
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
        .field-row input, .field-row select { width: 100%; border: 2px solid #ddd0c4; border-radius: 10px; padding: 10px 14px; font-size: 14px; font-family: 'Outfit',sans-serif; outline: none; transition: border-color 0.2s; background: white; }
        .field-row input:focus, .field-row select:focus { border-color: var(--coffee-accent); }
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
                <h1 class="text-5xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">Suppliers</h1>
                <p class="text-gray-500 mt-1">Manage ingredient suppliers</p>
            </div>
        </header>

        <div class="bg-white rounded-t-2xl p-5 border-2 border-gray-100 flex justify-between items-center">
            <div class="flex gap-3">
                <input type="text" id="sup-search" oninput="renderSuppliers()" placeholder="🔍 Search suppliers..." class="border-2 border-gray-200 p-2.5 rounded-xl text-sm w-64 outline-none focus:border-amber-500">
                <select id="sup-cat-filter" onchange="renderSuppliers()" class="border-2 border-gray-200 p-2.5 rounded-xl text-sm bg-white outline-none focus:border-amber-500">
                    <option value="all">All Categories</option>
                    <option value="Coffee Beans">Coffee Beans</option>
                    <option value="Dairy">Dairy (Milk)</option>
                    <option value="Syrups">Syrups</option>
                    <option value="Other">Other (Powder)</option>
                </select>
            </div>
            <button onclick="showAddSupplier()" class="bg-gradient-to-r from-amber-500 to-amber-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg hover:shadow-xl transition">+ Add Supplier</button>
        </div>

        <div class="bg-white rounded-b-2xl shadow-lg border-2 border-t-0 border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-500 text-xs uppercase font-bold">
                    <tr>
                        <th class="p-4 text-left">Supplier</th>
                        <th class="p-4 text-left">Contact Person</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Phone</th>
                        <th class="p-4 text-left">Categories</th>
                        <th class="p-4 text-left">Address</th>
                        <th class="p-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="sup-table" class="text-sm divide-y"></tbody>
            </table>
            <div id="no-sup" class="hidden text-center py-14 text-gray-400"><div class="text-6xl mb-3">🏭</div><p>No suppliers found</p></div>
        </div>
    </main>

    <!-- Add/Edit Supplier Modal -->
    <div id="sup-modal" class="modal hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
        <div class="modal-box">
            <h3 class="text-3xl font-bold mb-5" id="sup-modal-title" style="font-family:'Bebas Neue',sans-serif;">Add Supplier</h3>
            <div class="field-row"><label>Supplier Name</label><input type="text" id="s-name" placeholder="Company name"></div>
            <div class="field-row"><label>Contact Person</label><input type="text" id="s-contact" placeholder="Full name"></div>
            <div class="field-row"><label>Email</label><input type="email" id="s-email" placeholder="email@company.com"></div>
            <div class="field-row"><label>Phone</label><input type="tel" id="s-phone" placeholder="09XX XXX XXXX"></div>
            <div class="field-row"><label>Address</label><input type="text" id="s-address" placeholder="Full address"></div>
            <div class="field-row"><label>Product Categories (comma-separated)</label><input type="text" id="s-cats" placeholder="Coffee Beans, Dairy, Syrups"></div>
            <div class="flex gap-3 mt-4">
                <button onclick="closeSupModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold">Cancel</button>
                <button onclick="saveSupplier()" class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 text-white py-3 rounded-xl font-bold">Save</button>
            </div>
        </div>
    </div>

<script>
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.html';}}
function getAppData(){return JSON.parse(localStorage.getItem('afterhoursData')||'{}');}
function saveAppData(d){localStorage.setItem('afterhoursData',JSON.stringify(d));}

var editingSupId=null;

(function(){
    var session=getSession();
    if(!session){window.location.replace('login.html');return;}
    if(!checkPageAccess(session.role, 'suppliers.html')) return;
    document.addEventListener('DOMContentLoaded',function(){
        injectNav(session.role, 'suppliers.html');
        document.getElementById('user-label').textContent=session.name||session.email;
        document.getElementById('page-role-badge').innerHTML='<span style="background:rgba(168,85,247,0.2);color:#d8b4fe;font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;">'+(session.role==='admin'?'Admin':'Manager')+'</span>';
        renderSuppliers();
    });
})();

function renderSuppliers(){
    var d=getAppData();
    var sups=d.suppliers||[];
    var q=document.getElementById('sup-search').value.toLowerCase();
    var catF=document.getElementById('sup-cat-filter').value;
    var filtered=sups.filter(function(s){
        var matchQ=!q||s.name.toLowerCase().includes(q)||(s.contactPerson||'').toLowerCase().includes(q)||(s.email||'').toLowerCase().includes(q);
        var matchC=catF==='all'||(s.categories||[]).some(function(c){return c===catF;});
        return matchQ&&matchC;
    });
    var tbody=document.getElementById('sup-table');
    var noSup=document.getElementById('no-sup');
    if(!filtered.length){tbody.innerHTML='';noSup.classList.remove('hidden');return;}
    noSup.classList.add('hidden');
    tbody.innerHTML=filtered.map(function(s){
        return '<tr class="hover:bg-amber-50/20 transition">'+
            '<td class="p-4 font-bold text-gray-800">'+s.name+'</td>'+
            '<td class="p-4 text-gray-700 text-sm">'+(s.contactPerson||'—')+'</td>'+
            '<td class="p-4 text-gray-600 text-sm">'+(s.email||'—')+'</td>'+
            '<td class="p-4 text-gray-600 text-sm">'+(s.phone||'—')+'</td>'+
            '<td class="p-4">'+(s.categories||[]).map(function(c){return '<span class="bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full text-xs font-semibold mr-1">'+c+'</span>';}).join('')+'</td>'+
            '<td class="p-4 text-gray-500 text-xs">'+(s.address||'—')+'</td>'+
            '<td class="p-4 text-center space-x-2">'+
                '<button onclick="editSupplier('+s.id+')" class="text-blue-600 font-bold text-xs hover:underline">Edit</button>'+
                '<button onclick="deleteSupplier('+s.id+')" class="text-red-500 font-bold text-xs hover:underline">Delete</button>'+
            '</td></tr>';
    }).join('');
}

function showAddSupplier(){
    editingSupId=null;
    document.getElementById('sup-modal-title').textContent='Add Supplier';
    ['s-name','s-contact','s-email','s-phone','s-address','s-cats'].forEach(function(id){document.getElementById(id).value='';});
    document.getElementById('sup-modal').classList.remove('hidden');
}

function closeSupModal(){document.getElementById('sup-modal').classList.add('hidden');editingSupId=null;}

function editSupplier(id){
    var d=getAppData();
    var s=(d.suppliers||[]).find(function(x){return x.id===id;});
    if(!s) return;
    editingSupId=id;
    document.getElementById('sup-modal-title').textContent='Edit Supplier';
    document.getElementById('s-name').value=s.name;
    document.getElementById('s-contact').value=s.contactPerson||'';
    document.getElementById('s-email').value=s.email||'';
    document.getElementById('s-phone').value=s.phone||'';
    document.getElementById('s-address').value=s.address||'';
    document.getElementById('s-cats').value=(s.categories||[]).join(', ');
    document.getElementById('sup-modal').classList.remove('hidden');
}

function saveSupplier(){
    var d=getAppData();
    var sups=d.suppliers||[];
    var item={
        name:document.getElementById('s-name').value.trim(),
        contactPerson:document.getElementById('s-contact').value.trim(),
        email:document.getElementById('s-email').value.trim(),
        phone:document.getElementById('s-phone').value.trim(),
        address:document.getElementById('s-address').value.trim(),
        categories:document.getElementById('s-cats').value.split(',').map(function(c){return c.trim();}).filter(function(c){return c;})
    };
    if(!item.name){alert('Supplier name is required.');return;}
    if(editingSupId){
        Object.assign(sups.find(function(s){return s.id===editingSupId;}),item);
    } else {
        var nextId=Math.max(0,...sups.map(function(s){return s.id;}))+1;
        sups.push(Object.assign({id:nextId},item));
    }
    d.suppliers=sups;
    saveAppData(d);
    closeSupModal();
    renderSuppliers();
}

function deleteSupplier(id){
    if(!confirm('Delete this supplier?')) return;
    var d=getAppData();
    d.suppliers=(d.suppliers||[]).filter(function(s){return s.id!==id;});
    saveAppData(d);
    renderSuppliers();
}
</script>
</body>
</html>
