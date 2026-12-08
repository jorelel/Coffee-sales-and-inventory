<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Inventory & Purchase Orders</title>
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
        .tab-btn { padding: 9px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; transition: all 0.2s; }
        .tab-btn.active { background: var(--coffee-accent); color: white; box-shadow: 0 4px 12px rgba(199,149,109,0.4); }
        .tab-btn:not(.active) { background: white; color: #7a5c4a; border: 2px solid #ddd0c4; }
        .progress-red { background: linear-gradient(90deg,#ef4444,#dc2626); }
        .progress-amber { background: linear-gradient(90deg,#f59e0b,#d97706); }
        .progress-green { background: linear-gradient(90deg,#10b981,#059669); }
        table tbody tr { transition: all 0.2s; }
        table tbody tr:hover { background: rgba(199,149,109,0.05); }
        .modal { backdrop-filter: blur(10px); }
        .modal-box { background: white; border-radius: 28px; padding: 32px; width: 100%; max-width: 520px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .field-row { margin-bottom: 14px; }
        .field-row label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; color: #7a5c4a; margin-bottom: 5px; }
        .field-row input, .field-row select { width: 100%; border: 2px solid #ddd0c4; border-radius: 10px; padding: 10px 14px; font-size: 14px; font-family: 'Outfit',sans-serif; outline: none; transition: border-color 0.2s; background: white; }
        .field-row input:focus, .field-row select:focus { border-color: var(--coffee-accent); }
        .status-pill { font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; display: inline-block; }
        .pill-pending   { background: #fef3c7; color: #92400e; }
        .pill-partial   { background: #dbeafe; color: #1e40af; }
        .pill-completed { background: #dcfce7; color: #166534; }
        .alert-banner { background: #fff7ed; border: 1px solid #fed7aa; border-radius: 14px; padding: 12px 16px; display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 600; color: #92400e; }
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
            <div id="inv-role-badge" style="margin-bottom:8px;"></div>
            <button onclick="handleLogout()" class="w-full py-2 px-4 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-semibold transition-all text-white border border-white/20">Log Out</button>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8">
        <header class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-5xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">Inventory</h1>
                <p class="text-gray-500 mt-1">Manage stock levels, monitor alerts, handle purchase orders</p>
            </div>
            <div id="last-updated" class="text-sm text-gray-400 font-medium mt-2"></div>
        </header>

        <div id="alerts-banner" class="hidden mb-6 space-y-2"></div>

        <div class="flex gap-3 mb-6">
            <button class="tab-btn active" id="tab-stock"    onclick="switchTab('stock')">📦 Stock Levels</button>
            <button class="tab-btn"        id="tab-menu"     onclick="switchTab('menu')">☕ Menu Items</button>
            <button class="tab-btn"        id="tab-po"       onclick="switchTab('po')">📋 Purchase Orders</button>
        </div>

        <div id="panel-stock">
            <div class="bg-white rounded-t-2xl p-5 border-2 border-gray-100 flex justify-between items-center">
                <div class="flex gap-3">
                    <select id="cat-filter" onchange="renderStock()" class="border-2 border-gray-200 p-2.5 rounded-xl text-sm bg-white outline-none focus:border-amber-500">
                        <option value="all">All Categories</option>
                        <option value="Coffee Beans">Coffee Beans</option>
                        <option value="Dairy">Dairy</option>
                        <option value="Syrups">Syrups</option>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" id="stock-search" oninput="renderStock()" placeholder="Search ingredient..." class="border-2 border-gray-200 p-2.5 rounded-xl text-sm w-64 outline-none focus:border-amber-500">
                </div>
                <div class="flex gap-2">
                    <button onclick="exportCSV()" class="bg-white border-2 border-gray-200 px-4 py-2.5 rounded-xl text-sm font-bold hover:border-amber-300 transition">📤 Export</button>
                    <button onclick="showAddModal()" class="bg-gradient-to-r from-amber-500 to-amber-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg hover:shadow-xl transition">+ Add Ingredient</button>
                </div>
            </div>
            <div class="bg-white rounded-b-2xl shadow-lg border-2 border-t-0 border-gray-100 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-500 text-xs uppercase font-bold">
                        <tr>
                            <th class="p-4 text-left">Ingredient</th>
                            <th class="p-4 text-left">Category</th>
                            <th class="p-4 text-left">Stock</th>
                            <th class="p-4 text-left">Min Stock</th>
                            <th class="p-4 text-left w-48">Level</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="stock-table" class="text-sm divide-y"></tbody>
                </table>
            </div>
        </div>

        <div id="panel-menu" class="hidden">
            <div class="bg-white rounded-t-2xl p-5 border-2 border-gray-100 flex justify-between items-center">
                <p class="text-sm text-gray-500">Manage menu item stock. Items at 0 are auto-disabled in POS.</p>
                <button onclick="showAddMenuModal()" class="bg-gradient-to-r from-amber-500 to-amber-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold">+ Add Menu Item</button>
            </div>
            <div class="bg-white rounded-b-2xl shadow-lg border-2 border-t-0 border-gray-100 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                        <tr>
                            <th class="p-4 text-left">Item</th>
                            <th class="p-4 text-left">Category</th>
                            <th class="p-4 text-left">Price</th>
                            <th class="p-4 text-left">Stock</th>
                            <th class="p-4 text-left">Min Stock</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="menu-table" class="text-sm divide-y"></tbody>
                </table>
            </div>
        </div>

        <div id="panel-po" class="hidden">
            <div class="flex justify-between items-center mb-4">
                <div></div>
                <button onclick="showCreatePOModal()" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition">+ Create Purchase Order</button>
            </div>
            <div id="po-list" class="space-y-4"></div>
        </div>
    </main>

    <div id="ingredient-modal" class="modal hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
        <div class="modal-box">
            <h3 class="text-3xl font-bold mb-5" id="ing-modal-title" style="font-family:'Bebas Neue',sans-serif;">Add Ingredient</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 field-row"><label>Name</label><input type="text" id="ing-name" placeholder="e.g. Arabica Beans"></div>
                <div class="field-row"><label>Category</label>
                    <select id="ing-cat"><option>Coffee Beans</option><option>Dairy</option><option>Syrups</option><option>Other</option></select>
                </div>
                <div class="field-row"><label>Unit</label><input type="text" id="ing-unit" placeholder="kg, L, Btl..."></div>
                <div class="field-row"><label>Current Stock</label><input type="number" id="ing-stock" step="0.1" min="0" placeholder="0"></div>
                <div class="field-row"><label>Max Stock</label><input type="number" id="ing-max" step="0.1" min="1" placeholder="20"></div>
                <div class="col-span-2 field-row"><label>Minimum Stock (Low Alert)</label><input type="number" id="ing-min" step="0.1" min="0" placeholder="e.g. 3"></div>
            </div>
            <div class="flex gap-3 mt-4">
                <button onclick="closeIngModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-200">Cancel</button>
                <button onclick="saveIngredient()" class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 text-white py-3 rounded-xl font-bold hover:shadow-lg">Save</button>
            </div>
        </div>
    </div>

    <div id="menu-modal" class="modal hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
        <div class="modal-box">
            <h3 class="text-3xl font-bold mb-5" id="menu-modal-title" style="font-family:'Bebas Neue',sans-serif;">Add Menu Item</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 field-row"><label>Item Name</label><input type="text" id="m-name" placeholder="e.g. Classic Americano"></div>
                <div class="field-row"><label>Category</label>
                    <select id="m-cat"><option>Coffee</option><option>Cold Drinks</option><option>Specialty</option><option>Food</option></select>
                </div>
                <div class="field-row"><label>Emoji</label><input type="text" id="m-emoji" placeholder="☕"></div>
                <div class="field-row"><label>Price (₱)</label><input type="number" id="m-price" step="0.5" min="0" placeholder="0.00"></div>
                <div class="field-row"><label>Stock</label><input type="number" id="m-stock" step="1" min="0" placeholder="0"></div>
                <div class="col-span-2 field-row"><label>Min Stock (Low Alert)</label><input type="number" id="m-minstk" step="1" min="0" placeholder="5"></div>
                <div class="col-span-2 field-row"><label>Description</label><input type="text" id="m-desc" placeholder="Short description"></div>
            </div>
            <div class="flex gap-3 mt-4">
                <button onclick="closeMenuModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold">Cancel</button>
                <button onclick="saveMenuItem()" class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 text-white py-3 rounded-xl font-bold">Save</button>
            </div>
        </div>
    </div>

    <div id="po-modal" class="modal hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
        <div class="modal-box" style="max-width:560px;">
            <h3 class="text-3xl font-bold mb-5" style="font-family:'Bebas Neue',sans-serif;">Create Purchase Order</h3>
            <div class="field-row">
                <label>Supplier</label>
                <select id="po-supplier" class="w-full border-2 border-gray-200 rounded-xl p-2.5 text-sm bg-white outline-none focus:border-amber-500">
                    <option value="">-- Loading Suppliers... --</option>
                </select>
            </div>
            <div id="po-items-list" class="space-y-3 mb-3"></div>
            <button onclick="addPOItem()" class="w-full py-2 border-2 border-dashed border-gray-300 rounded-xl text-sm font-semibold text-gray-500 hover:border-amber-400 hover:text-amber-600 transition mb-3">+ Add Item</button>
            <div class="flex gap-3">
                <button onclick="closePOModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold">Cancel</button>
                <button onclick="savePO()" class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 rounded-xl font-bold">Create PO</button>
            </div>
        </div>
    </div>

    <div id="receive-modal" class="modal hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
        <div class="modal-box" style="max-width:480px;">
            <h3 class="text-3xl font-bold mb-2" style="font-family:'Bebas Neue',sans-serif;">Record Delivery</h3>
            <p class="text-gray-500 text-sm mb-5" id="receive-po-label"></p>
            <div id="receive-items" class="space-y-3 mb-4"></div>
            <div id="receive-error" style="display:none;background:#fee2e2;border-radius:10px;padding:10px;font-size:13px;color:#b91c1c;margin-bottom:10px;"></div>
            <div class="flex gap-3">
                <button onclick="closeReceiveModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold">Cancel</button>
                <button onclick="confirmReceive()" class="flex-1 bg-green-500 text-white py-3 rounded-xl font-bold hover:bg-green-600">✅ Record Delivery</button>
            </div>
        </div>
    </div>

<script>
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.html';}}

var SESSION = null;
var inventoryData = [];
var menuData = [];
var poData = [];
var suppliersData = [];
var editingIngId = null, editingMenuId = null, receivingPOId = null;
var poItemCount = 0;

(function(){
    SESSION = getSession();
    if(!SESSION){window.location.replace('login.html');return;}
    if(!checkPageAccess(SESSION.role, 'inventory.html')) return;
    document.addEventListener('DOMContentLoaded',function(){
        injectNav(SESSION.role, 'inventory.html');
        document.getElementById('user-label').textContent = SESSION.name||SESSION.email;
        var roleColors = {admin:'rgba(239,68,68,0.2);color:#fca5a5',manager:'rgba(168,85,247,0.2);color:#d8b4fe',inventory_staff:'rgba(34,197,94,0.2);color:#86efac',cashier:'rgba(199,149,109,0.2);color:#c7956d'};
        var roleLabels = {admin:'Admin',manager:'Manager',inventory_staff:'Inventory Staff',cashier:'Cashier'};
        document.getElementById('inv-role-badge').innerHTML = '<span style="background:'+roleColors[SESSION.role]+';font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;">'+roleLabels[SESSION.role]+'</span>';
        init();
    });
})();

async function init(){
    await loadAllData();
    setInterval(loadAllData, 30000); // refresh every 30s
}

async function loadAllData() {
    try {
        const [invRes, menuRes, poRes, supRes] = await Promise.all([
            fetch('api_inventory.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ action: 'get_ingredients' }) }),
            fetch('api_inventory.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ action: 'get_menu' }) }),
            fetch('api_inventory.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ action: 'get_pos' }) }),
            fetch('api_inventory.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ action: 'get_suppliers' }) })
        ]);

        const invJson = await invRes.json();
        const menuJson = await menuRes.json();
        const poJson = await poRes.json();
        const supJson = await supRes.json();

        inventoryData = invJson.success ? invJson.data : [];
        menuData = menuJson.success ? menuJson.data : [];
        poData = poJson.success ? poJson.data : [];
        suppliersData = supJson.success ? supJson.data : [];

        updateLastUpdated();
        renderAlerts();
        renderStock();
        renderMenuTable();
        renderPOList();
    } catch (e) {
        console.error("Failed to load inventory data:", e);
    }
}

function switchTab(tab){
    ['stock','menu','po'].forEach(function(t){
        document.getElementById('panel-'+t).classList.toggle('hidden',t!==tab);
        document.getElementById('tab-'+t).classList.toggle('active',t===tab);
    });
}

function updateLastUpdated(){
    document.getElementById('last-updated').textContent = 'Last updated: '+new Date().toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit'});
}

// ── Alerts ────────────────────────────────────────────────────
function renderAlerts(){
    var low = inventoryData.filter(i => parseFloat(i.stock) <= parseFloat(i.low_stock_threshold))
               .concat(menuData.filter(m => parseFloat(m.stock) <= parseFloat(m.low_stock_threshold)).map(m => ({name: m.name+' (Menu)', stock: m.stock, low_stock_threshold: m.low_stock_threshold, unit: 'units'})));
    var banner = document.getElementById('alerts-banner');
    if(low.length===0){banner.classList.add('hidden');return;}
    banner.classList.remove('hidden');
    banner.innerHTML = low.slice(0,5).map(function(item){
        var zero = item.stock<=0;
        return '<div class="alert-banner">'+(zero?'🔴':'🟡')+'<span><strong>'+item.name+'</strong> — '+(zero?'OUT OF STOCK':'Low stock: '+item.stock+' '+item.unit+' (min: '+item.low_stock_threshold+')')+'</span></div>';
    }).join('');
}

// ── Stock Table ───────────────────────────────────────────────
function renderStock(){
    var cat = document.getElementById('cat-filter').value;
    var q   = document.getElementById('stock-search').value.toLowerCase();
    var filtered = inventoryData.filter(function(i){
        return (cat==='all'||i.category===cat) && (!q||i.name.toLowerCase().includes(q));
    });
    var tbody = document.getElementById('stock-table');
    if(filtered.length===0){tbody.innerHTML='<tr><td colspan="7" class="p-8 text-center text-gray-400">No ingredients found.</td></tr>';return;}
    
    tbody.innerHTML = filtered.map(function(item){
        var stock = parseFloat(item.stock);
        var max = parseFloat(item.max_stock) || 1;
        var min = parseFloat(item.low_stock_threshold);
        var pct = Math.min(100,(stock/max)*100);
        var isLow = stock <= min;
        var isZero = stock <= 0;
        var statusCls = isZero?'bg-red-100 text-red-700':isLow?'bg-amber-100 text-amber-700':'bg-green-100 text-green-700';
        var statusTxt = isZero?'Out of Stock':isLow?'Low Stock':'Optimal';
        var barCls = isZero?'progress-red':isLow?'progress-amber':'progress-green';
        return '<tr class="hover:bg-amber-50/30 transition">'+
            '<td class="p-4 font-bold text-gray-800">'+item.name+'</td>'+
            '<td class="p-4 text-gray-600 text-sm">'+item.category+'</td>'+
            '<td class="p-4 font-semibold">'+stock.toFixed(1)+' <span class="text-gray-400">/ '+max+' '+item.unit+'</span></td>'+
            '<td class="p-4 text-sm text-gray-600">'+min+' '+item.unit+'</td>'+
            '<td class="p-4"><div class="w-full bg-gray-200 rounded-full h-2.5"><div class="'+barCls+' h-2.5 rounded-full" style="width:'+pct+'%"></div></div></td>'+
            '<td class="p-4"><span class="'+statusCls+' px-3 py-1 rounded-full text-xs font-bold uppercase">'+statusTxt+'</span></td>'+
            '<td class="p-4 text-center space-x-2">'+
                '<button onclick="showRestockModal('+item.id+')" class="text-green-600 font-bold text-xs hover:underline">Restock</button>'+
                '<button onclick="editIngredient('+item.id+')" class="text-blue-600 font-bold text-xs hover:underline">Edit</button>'+
                '<button onclick="deleteIngredient('+item.id+')" class="text-red-500 font-bold text-xs hover:underline">Del</button>'+
            '</td></tr>';
    }).join('');
}

// ── Menu Table ────────────────────────────────────────────────
function renderMenuTable(){
    var tbody = document.getElementById('menu-table');
    if(menuData.length===0){tbody.innerHTML='<tr><td colspan="7" class="p-8 text-center text-gray-400">No menu items found.</td></tr>';return;}
    tbody.innerHTML = menuData.map(function(m){
        var stock = parseInt(m.stock);
        var min = parseInt(m.low_stock_threshold);
        var isLow = stock<=min && stock>0;
        var isZero = stock<=0;
        var stsCls = isZero?'bg-red-100 text-red-700':isLow?'bg-amber-100 text-amber-700':'bg-green-100 text-green-700';
        var stsTxt = isZero?'Disabled':isLow?'Low Stock':'Available';
        return '<tr class="hover:bg-amber-50/30 transition">'+
            '<td class="p-4 font-bold text-gray-800">'+m.emoji+' '+m.name+'</td>'+
            '<td class="p-4 text-gray-600 text-sm">'+m.category+'</td>'+
            '<td class="p-4 text-amber-700 font-bold">₱'+parseFloat(m.price).toFixed(2)+'</td>'+
            '<td class="p-4 font-semibold">'+stock+'</td>'+
            '<td class="p-4 text-gray-600 text-sm">'+min+'</td>'+
            '<td class="p-4"><span class="'+stsCls+' px-3 py-1 rounded-full text-xs font-bold">'+stsTxt+'</span></td>'+
            '<td class="p-4 text-center space-x-2">'+
                '<button onclick="editMenuModal('+m.id+')" class="text-blue-600 font-bold text-xs hover:underline">Edit</button>'+
                '<button onclick="deleteMenuItem('+m.id+')" class="text-red-500 font-bold text-xs hover:underline">Del</button>'+
            '</td></tr>';
    }).join('');
}

// ── Ingredient CRUD ───────────────────────────────────────────
function showAddModal(){ 
    editingIngId=null; 
    document.getElementById('ing-modal-title').textContent='Add Ingredient'; 
    ['ing-name','ing-unit','ing-stock','ing-max','ing-min'].forEach(function(id){document.getElementById(id).value='';}); 
    document.getElementById('ingredient-modal').classList.remove('hidden'); 
}
function closeIngModal(){ document.getElementById('ingredient-modal').classList.add('hidden'); editingIngId=null; }

function editIngredient(id){
    var item = inventoryData.find(i => i.id == id);
    if(!item) return;
    editingIngId=id;
    document.getElementById('ing-modal-title').textContent='Edit Ingredient';
    document.getElementById('ing-name').value=item.name;
    document.getElementById('ing-cat').value=item.category;
    document.getElementById('ing-stock').value=item.stock;
    document.getElementById('ing-max').value=item.max_stock;
    document.getElementById('ing-min').value=item.low_stock_threshold||0;
    document.getElementById('ing-unit').value=item.unit;
    document.getElementById('ingredient-modal').classList.remove('hidden');
}

async function saveIngredient(){
    var stockVal=parseFloat(document.getElementById('ing-stock').value);
    var payload = {
        action: 'save_ingredient',
        id: editingIngId,
        name: document.getElementById('ing-name').value.trim(),
        category: document.getElementById('ing-cat').value,
        stock: stockVal,
        max_stock: parseFloat(document.getElementById('ing-max').value)||10,
        low_stock_threshold: parseFloat(document.getElementById('ing-min').value)||0,
        unit: document.getElementById('ing-unit').value.trim()
    };
    if(!payload.name||!payload.unit){alert('Name and unit are required.');return;}
    if(!editingIngId && (isNaN(stockVal)||stockVal<=0)){alert('Quantity must be greater than 0.');return;}
    
    try {
        let res = await fetch('api_inventory.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(payload) });
        let data = await res.json();
        if(data.success) { closeIngModal(); loadAllData(); } else { alert(data.message); }
    } catch(e) { console.error(e); }
}

async function deleteIngredient(id){
    if(!confirm('Delete this ingredient?')) return;
    try {
        await fetch('api_inventory.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify({action: 'delete_ingredient', id: id}) });
        loadAllData();
    } catch(e) { console.error(e); }
}

async function showRestockModal(id){
    var item = inventoryData.find(i => i.id == id);
    if(!item) return;
    var qty = parseFloat(prompt('Restock "'+item.name+'" (current: '+item.stock+' '+item.unit+')\nEnter quantity to add:'));
    if(isNaN(qty)||qty<=0){alert('Quantity must be greater than 0.');return;}
    
    try {
        let res = await fetch('api_inventory.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify({action: 'restock_ingredient', id: id, qty: qty}) });
        let data = await res.json();
        if(data.success) { 
            showToast('Restocked ' + item.name, 'green');
            loadAllData(); 
        }
    } catch(e) { console.error(e); }
}

// ── Menu Item CRUD ────────────────────────────────────────────
function showAddMenuModal(){ 
    editingMenuId=null; 
    document.getElementById('menu-modal-title').textContent='Add Menu Item'; 
    ['m-name','m-emoji','m-price','m-stock','m-minstk','m-desc'].forEach(function(id){document.getElementById(id).value='';}); 
    document.getElementById('menu-modal').classList.remove('hidden'); 
}
function closeMenuModal(){ document.getElementById('menu-modal').classList.add('hidden'); editingMenuId=null; }

function editMenuModal(id){
    var m = menuData.find(x => x.id == id);
    if(!m) return;
    editingMenuId=id;
    document.getElementById('menu-modal-title').textContent='Edit Menu Item';
    document.getElementById('m-name').value=m.name;
    document.getElementById('m-cat').value=m.category;
    document.getElementById('m-emoji').value=m.emoji;
    document.getElementById('m-price').value=m.price;
    document.getElementById('m-stock').value=m.stock;
    document.getElementById('m-minstk').value=m.low_stock_threshold;
    document.getElementById('m-desc').value=m.description||'';
    document.getElementById('menu-modal').classList.remove('hidden');
}

async function saveMenuItem(){
    var stockVal = parseInt(document.getElementById('m-stock').value);
    var payload = {
        action: 'save_menu_item',
        id: editingMenuId,
        name: document.getElementById('m-name').value.trim(),
        category: document.getElementById('m-cat').value,
        emoji: document.getElementById('m-emoji').value||'☕',
        price: parseFloat(document.getElementById('m-price').value)||0,
        stock: stockVal,
        low_stock_threshold: parseInt(document.getElementById('m-minstk').value)||5,
        description: document.getElementById('m-desc').value.trim()
    };

    if(!payload.name){alert('Name is required.');return;}
    if(!editingMenuId && (isNaN(stockVal)||stockVal<=0)){alert('Quantity must be greater than 0.');return;}
    if(editingMenuId && (isNaN(stockVal)||stockVal<0)){alert('Stock cannot be negative.');return;}
    
    try {
        let res = await fetch('api_inventory.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(payload) });
        let data = await res.json();
        if(data.success) { closeMenuModal(); loadAllData(); } else { alert(data.message); }
    } catch(e) { console.error(e); }
}

async function deleteMenuItem(id){
    if(!confirm('Delete this menu item?')) return;
    try {
        await fetch('api_inventory.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify({action: 'delete_menu_item', id: id}) });
        loadAllData();
    } catch(e) { console.error(e); }
}

// ── Purchase Orders ───────────────────────────────────────────
function showCreatePOModal(){
    poItemCount=0;
    
    // Populate suppliers dropdown
    var supSelect = document.getElementById('po-supplier');
    supSelect.innerHTML = '<option value="">-- Choose Supplier --</option>' + 
        suppliersData.map(s => `<option value="${s.id}">${s.name}</option>`).join('');

    document.getElementById('po-items-list').innerHTML='';
    addPOItem();
    document.getElementById('po-modal').classList.remove('hidden');
}
function closePOModal(){ document.getElementById('po-modal').classList.add('hidden'); }

function addPOItem(){
    poItemCount++;
    var ingOptions = inventoryData.map(i => `<option value="${i.id}">${i.name}</option>`).join('');
    var el = document.createElement('div');
    el.id='po-item-'+poItemCount;
    el.className='flex gap-2 items-center';
    el.innerHTML = '<select class="flex-1 border-2 border-gray-200 rounded-xl p-2.5 text-sm font-semibold bg-white outline-none" id="poi-id-'+poItemCount+'"><option value="">-- Select Ingredient --</option>'+ingOptions+'</select>'+
        '<input type="number" id="poi-qty-'+poItemCount+'" placeholder="Qty" min="1" class="w-24 border-2 border-gray-200 rounded-xl p-2.5 text-sm text-center outline-none">'+
        '<button onclick="document.getElementById(\'po-item-'+poItemCount+'\').remove()" class="text-red-400 hover:text-red-600 font-bold px-2">✕</button>';
    document.getElementById('po-items-list').appendChild(el);
}

async function savePO(){
    var supplierId = document.getElementById('po-supplier').value;
    if(!supplierId){alert('Please select a supplier.');return;}
    
    var items=[];
    for(var i=1;i<=poItemCount;i++){
        var idEl = document.getElementById('poi-id-'+i);
        var qtyEl = document.getElementById('poi-qty-'+i);
        if(!idEl||!qtyEl) continue;
        var itemId = idEl.value, qty = parseFloat(qtyEl.value)||0;
        if(itemId && qty>0) items.push({item_id: itemId, qty: qty});
    }
    if(items.length===0){alert('Add at least one item.');return;}
    
    try {
        let res = await fetch('api_inventory.php', { 
            method: 'POST', 
            headers: {'Content-Type':'application/json'}, 
            body: JSON.stringify({action: 'create_po', supplier_id: supplierId, items: items}) 
        });
        let data = await res.json();
        if(data.success) { 
            closePOModal(); 
            loadAllData();
            showToast('Purchase Order created!','green');
        } else {
            alert(data.message);
        }
    } catch(e) { console.error(e); }
}

function renderPOList(){
    var el=document.getElementById('po-list');
    if(poData.length===0){el.innerHTML='<div class="text-center py-16 text-gray-400"><div class="text-6xl mb-3">📋</div><p>No purchase orders yet.</p></div>';return;}
    
    el.innerHTML = poData.map(function(po){
        var pillCls = po.status==='Completed'?'pill-completed':po.status==='Partially Received'?'pill-partial':'pill-pending';
        var itemsHtml = po.items.map(function(it){
            var remaining = parseFloat(it.ordered_qty) - parseFloat(it.received_qty);
            return '<div class="flex items-center gap-3 text-sm py-1.5 border-b border-gray-100 last:border-0">'+
                '<span class="flex-1 font-medium text-gray-700">'+it.name+'</span>'+
                '<span class="text-gray-500 text-xs">Ordered: <strong>'+parseFloat(it.ordered_qty)+'</strong></span>'+
                '<span class="text-blue-600 text-xs">Received: <strong>'+parseFloat(it.received_qty)+'</strong></span>'+
                '<span class="text-amber-600 text-xs">Remaining: <strong>'+remaining+'</strong></span>'+
            '</div>';
        }).join('');
        var canReceive = po.status!=='Completed';
        return '<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">'+
            '<div class="flex justify-between items-start mb-4">'+
                '<div><p class="font-bold text-gray-800 text-lg">'+po.po_number+'</p><p class="text-sm text-gray-500">Supplier: <strong>'+po.supplier_name+'</strong> · Created: '+new Date(po.created_at).toLocaleDateString('en-PH')+'</p><p class="text-xs text-gray-400">by '+po.creator_name+'</p></div>'+
                '<div class="flex items-center gap-3">'+
                    '<span class="status-pill '+pillCls+'">'+po.status+'</span>'+
                    (canReceive?'<button onclick="openReceiveModal('+po.id+')" class="bg-green-500 text-white px-4 py-2 rounded-xl font-bold text-xs hover:bg-green-600 transition">📦 Receive Delivery</button>':'')+
                '</div>'+
            '</div>'+
            '<div>'+itemsHtml+'</div>'+
        '</div>';
    }).join('');
}

// ── Receive Delivery ──────────────────────────────────────────
function openReceiveModal(poId){
    receivingPOId=poId;
    var po = poData.find(p => p.id == poId);
    if(!po) return;
    
    document.getElementById('receive-po-label').textContent = 'PO: '+po.po_number+' | Supplier: '+po.supplier_name;
    document.getElementById('receive-error').style.display='none';
    
    var itemsToReceive = po.items.filter(it => (parseFloat(it.ordered_qty) - parseFloat(it.received_qty)) > 0);
    
    document.getElementById('receive-items').innerHTML = itemsToReceive.map(function(it){
        var remaining = parseFloat(it.ordered_qty) - parseFloat(it.received_qty);
        return '<div class="bg-gray-50 rounded-xl p-3"><div class="flex justify-between mb-2"><span class="font-semibold text-gray-800">'+it.name+'</span><span class="text-xs text-gray-500">Remaining: <strong>'+remaining+'</strong></span></div>'+
            '<div class="field-row mb-0"><label>Qty Received (max '+remaining+')</label><input type="number" id="recv-'+it.id+'" data-itemid="'+it.item_id+'" min="0" max="'+remaining+'" placeholder="0" class="w-full border-2 border-gray-200 rounded-xl p-2.5 text-sm outline-none focus:border-green-500"></div>'+
        '</div>';
    }).join('');
    document.getElementById('receive-modal').classList.remove('hidden');
}
function closeReceiveModal(){ document.getElementById('receive-modal').classList.add('hidden'); receivingPOId=null; }

async function confirmReceive(){
    var po = poData.find(p => p.id == receivingPOId);
    var errEl=document.getElementById('receive-error');
    errEl.style.display='none';
    
    var receivals = [];
    var hasError = false;

    po.items.forEach(function(it){
        var remaining = parseFloat(it.ordered_qty) - parseFloat(it.received_qty);
        if(remaining <= 0) return;
        
        var inputEl = document.getElementById('recv-'+it.id);
        if(!inputEl) return;
        
        var qty = parseFloat(inputEl.value)||0;
        if(qty < 0){errEl.textContent='Quantity cannot be negative.';errEl.style.display='block';hasError=true;return;}
        if(qty > remaining){errEl.textContent='Cannot receive more than remaining ('+remaining+') for "'+it.name+'".';errEl.style.display='block';hasError=true;return;}
        if(qty > 0){
            receivals.push({poi_id: it.id, item_id: inputEl.dataset.itemid, qty: qty});
        }
    });

    if(hasError) return;
    if(receivals.length === 0){errEl.textContent='Enter at least one received quantity.';errEl.style.display='block';return;}

    try {
        let res = await fetch('api_inventory.php', { 
            method: 'POST', 
            headers: {'Content-Type':'application/json'}, 
            body: JSON.stringify({action: 'receive_po', po_id: receivingPOId, receivals: receivals}) 
        });
        let data = await res.json();
        if(data.success) { 
            closeReceiveModal(); 
            loadAllData();
            showToast('Delivery recorded! Inventory updated.', 'green');
        } else {
            errEl.textContent = data.message;
            errEl.style.display='block';
        }
    } catch(e) { console.error(e); }
}

// ── CSV Export ────────────────────────────────────────────────
function exportCSV(){
    var csv=[['Name','Category','Stock','Max','Min Stock','Unit','Status'],...inventoryData.map(function(i){
        var stock = parseFloat(i.stock);
        var min = parseFloat(i.low_stock_threshold);
        var s = stock <= 0 ? 'Out of Stock' : stock <= min ? 'Low Stock' : 'Optimal';
        return [i.name, i.category, stock, i.max_stock, min, i.unit, s];
    })].map(function(r){return r.join(',');}).join('\n');
    var blob=new Blob([csv],{type:'text/csv'});
    var url=URL.createObjectURL(blob);
    var a=document.createElement('a');a.href=url;a.download='inventory_'+new Date().toISOString().split('T')[0]+'.csv';a.click();
    URL.revokeObjectURL(url);
}

function showToast(msg,color){
    var colors={green:'#15803d',amber:'#92400e',red:'#b91c1c',gray:'#374151'};
    var toast=document.createElement('div');
    toast.textContent=msg;
    toast.style.cssText='position:fixed;bottom:24px;right:24px;background:'+colors[color]+';color:white;padding:12px 20px;border-radius:12px;font-weight:600;font-size:13px;z-index:9999;box-shadow:0 8px 24px rgba(0,0,0,0.3);max-width:360px;';
    document.body.appendChild(toast);
    setTimeout(function(){toast.style.opacity='0';toast.style.transition='opacity 0.5s';setTimeout(function(){document.body.removeChild(toast);},500);},3500);
}
</script>
</body>
</html>