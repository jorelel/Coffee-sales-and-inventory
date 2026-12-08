<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | POS / Cashier</title>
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
        .item-card { background: white; border-radius: 20px; padding: 18px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s; cursor: pointer; border: 2px solid transparent; }
        .item-card:hover:not(.disabled-card) { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); border-color: var(--coffee-accent); }
        .item-card.disabled-card { opacity: 0.5; cursor: not-allowed; }
        .receipt-panel { background: white; border-radius: 24px 0 0 24px; box-shadow: -4px 0 20px rgba(0,0,0,0.15); }
        .cart-item { background: #f9fafb; border-radius: 12px; padding: 14px; border-left: 3px solid var(--coffee-accent); }
        .modal-bg { position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; z-index: 100; }
        .modal-box { background: white; border-radius: 28px; padding: 36px; width: 100%; max-width: 500px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .method-btn { padding: 10px 16px; border-radius: 12px; font-weight: 700; font-size: 13px; border: 2px solid #ddd0c4; cursor: pointer; transition: all 0.2s; background: white; }
        .method-btn.active { background: var(--coffee-accent); border-color: var(--coffee-accent); color: white; }
        .field-row { margin-bottom: 14px; }
        .field-row label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; color: #7a5c4a; margin-bottom: 5px; }
        .field-row input { width: 100%; border: 2px solid #ddd0c4; border-radius: 10px; padding: 10px 14px; font-size: 14px; font-family: 'Outfit',sans-serif; outline: none; transition: border-color 0.2s; }
        .field-row input:focus { border-color: var(--coffee-accent); }
        @keyframes slideIn { from { opacity:0; transform:translateX(20px); } to { opacity:1; transform:translateX(0); } }
        .slide-in { animation: slideIn 0.25s ease-out; }
        .low-stock-badge { background: #fef3c7; color: #92400e; font-size: 9px; font-weight: 700; padding: 2px 6px; border-radius: 8px; }
        .qty-input { width: 56px; text-align: center; border: 2px solid #e5e7eb; border-radius: 8px; padding: 4px 6px; font-size: 14px; font-weight: 700; font-family: 'Outfit', sans-serif; outline: none; }
        .qty-input:focus { border-color: var(--coffee-accent); }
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
            <div class="text-sm font-semibold mb-3" id="user-label">Loading...</div>
            <div id="cashier-role-badge" style="margin-bottom:8px;"></div>
            <button onclick="handleLogout()" class="w-full py-2 px-4 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-semibold transition-all text-white border border-white/20">Log Out</button>
        </div>
    </aside>

    <main class="flex-1 flex overflow-hidden">
        <section class="flex-1 p-7 overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">Order Processing</h1>
                    <p class="text-gray-500 text-sm mt-1">Select items • Validate stock • Process payment</p>
                </div>
                <input type="text" id="search-input" placeholder="🔍 Search items..." class="w-64 pl-4 pr-4 py-2.5 rounded-xl border-2 border-gray-200 focus:border-amber-500 outline-none transition text-sm">
            </div>

            <div class="flex gap-2 mb-6 flex-wrap" id="category-filters"></div>

            <div id="menu-items" class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4"></div>

            <div id="my-tx-section" class="hidden mt-10">
                <h2 class="text-2xl font-bold text-gray-700 mb-4" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">My Transactions</h2>
                <div id="my-tx-list" class="space-y-3"></div>
            </div>
        </section>

        <aside class="receipt-panel w-[400px] p-6 flex flex-col">
            <div class="mb-5">
                <h2 class="text-3xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;">Current Receipt</h2>
            </div>

            <div class="flex bg-gray-100 p-1 rounded-xl mb-4">
                <button id="btn-walkin" onclick="setType('Walk-in')" class="flex-1 py-2.5 text-sm font-bold rounded-lg bg-white shadow-md">🏪 Walk-in</button>
                <button id="btn-delivery" onclick="setType('Delivery')" class="flex-1 py-2.5 text-sm font-bold rounded-lg text-gray-500">🚚 Delivery</button>
            </div>

            <div id="cart-items" class="flex-1 overflow-y-auto space-y-2 mb-4">
                <div class="text-center text-gray-400 mt-16"><div class="text-5xl mb-3">🛒</div><p class="text-sm">Cart is empty</p></div>
            </div>

            <div class="border-t-2 border-gray-100 pt-4 space-y-2">
                <div class="flex justify-between text-sm text-gray-600"><span>Subtotal</span><span id="subtotal" class="font-semibold">₱ 0.00</span></div>
                <div id="delivery-fee-section" class="hidden flex justify-between text-sm text-gray-600"><span>Delivery Fee</span><span class="font-semibold">₱ 50.00</span></div>
                <div class="flex justify-between text-2xl font-black text-gray-900 pt-2 border-t-2">
                    <span>TOTAL</span>
                    <span id="total">₱ 0.00</span>
                </div>

                <button onclick="openPaymentModal()" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 text-white py-3.5 rounded-xl font-bold text-base hover:shadow-xl transition-all hover:scale-105 mt-2">
                    💳 PROCESS PAYMENT
                </button>
                <button onclick="cancelOrder()" class="w-full bg-gray-100 text-gray-600 py-2.5 rounded-xl font-semibold text-sm hover:bg-gray-200 transition">
                    Cancel / Clear Cart
                </button>
            </div>
        </aside>
    </main>

    <div id="payment-modal" class="modal-bg hidden">
        <div class="modal-box">
            <h3 class="text-3xl font-bold mb-1" style="font-family:'Bebas Neue',sans-serif;">Select Payment</h3>
            <p id="pay-order-total" class="text-gray-500 mb-5 text-sm"></p>

            <div class="flex gap-2 mb-5 flex-wrap">
                <button class="method-btn active" id="pm-Cash"         onclick="selectPayMethod('Cash')">💵 Cash</button>
                <button class="method-btn"         id="pm-BankTransfer" onclick="selectPayMethod('BankTransfer')">🏦 Bank</button>
                <button class="method-btn"         id="pm-GCash"        onclick="selectPayMethod('GCash')">📱 GCash</button>
                <button class="method-btn"         id="pm-Maya"         onclick="selectPayMethod('Maya')">💜 Maya</button>
            </div>

            <div id="pay-cash-fields">
                <div class="field-row"><label>Amount Received (₱)</label><input type="number" id="pay-cash-amount" placeholder="0.00" min="0" oninput="calcChange()"></div>
                <div class="flex justify-between bg-green-50 rounded-xl px-4 py-3 mb-2">
                    <span class="font-semibold text-green-800 text-sm">Change</span>
                    <span id="pay-cash-change" class="font-bold text-green-700">₱ 0.00</span>
                </div>
            </div>
            <div id="pay-bank-fields" class="hidden">
                <div class="field-row"><label>Bank Name <span class="text-red-500">*</span></label><input type="text" id="pay-bank-name" placeholder="e.g. BDO, BPI, Metrobank"></div>
                <div class="field-row"><label>Reference Number <span class="text-red-500">*</span></label><input type="text" id="pay-bank-ref" placeholder="Transaction reference number"></div>
            </div>
            <div id="pay-gcash-fields" class="hidden">
                <div class="field-row"><label>Reference Number <span class="text-red-500">*</span></label><input type="text" id="pay-gcash-ref" placeholder="GCash reference number"></div>
                <div class="field-row"><label>Sender Name (optional)</label><input type="text" id="pay-gcash-sender" placeholder="Sender's GCash name"></div>
            </div>
            <div id="pay-maya-fields" class="hidden">
                <div class="field-row"><label>Reference Number <span class="text-red-500">*</span></label><input type="text" id="pay-maya-ref" placeholder="Maya reference number"></div>
                <div class="field-row"><label>Sender Name (optional)</label><input type="text" id="pay-maya-sender" placeholder="Sender's Maya name"></div>
            </div>

            <div id="pay-error" style="display:none;background:#fee2e2;border-radius:10px;padding:10px 14px;font-size:13px;color:#b91c1c;margin-bottom:12px;"></div>

            <div class="flex gap-3 mt-4">
                <button onclick="closePaymentModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-200 transition">Cancel</button>
                <button onclick="confirmPayment()" id="btn-confirm-pay" class="flex-1 bg-gradient-to-r from-green-500 to-green-600 text-white py-3 rounded-xl font-bold hover:shadow-lg transition">✅ Confirm Payment</button>
            </div>
        </div>
    </div>

    <div id="void-modal" class="modal-bg hidden">
        <div class="modal-box" style="max-width:420px;">
            <h3 class="text-2xl font-bold mb-2 text-red-700" style="font-family:'Bebas Neue',sans-serif;">Void Transaction</h3>
            <p class="text-gray-600 text-sm mb-4">This will mark the transaction as Cancelled, restore inventory, and log the cancellation.</p>
            <div class="field-row"><label>Transaction ID</label><input type="text" id="void-tx-id" placeholder="Enter Transaction ID to void"></div>
            <div class="field-row"><label>Reason for Void <span class="text-red-500">*</span></label><input type="text" id="void-reason" placeholder="e.g. Customer request, wrong order"></div>
            <div id="void-error" style="display:none;background:#fee2e2;border-radius:10px;padding:10px 14px;font-size:13px;color:#b91c1c;margin-bottom:12px;"></div>
            <div class="flex gap-3 mt-4">
                <button onclick="closeVoidModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold">Cancel</button>
                <button onclick="confirmVoid()" class="flex-1 bg-red-500 text-white py-3 rounded-xl font-bold hover:bg-red-600 transition">Void Transaction</button>
            </div>
        </div>
    </div>

    <div id="receipt-modal" class="modal-bg hidden">
        <div class="modal-box" style="max-width:400px;">
            <div id="receipt-content" style="font-family:monospace;font-size:12px;line-height:1.6;"></div>
            <div class="flex gap-3 mt-4">
                <button onclick="document.getElementById('receipt-modal').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold">Close</button>
                <button onclick="printReceipt()" class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 text-white py-3 rounded-xl font-bold">🖨️ Print</button>
            </div>
        </div>
    </div>

<script>
// ── Auth & Session ────────────────────────────────────────────
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.html';}}

var SESSION = null;
var cart = [];
var orderType = 'Walk-in';
var currentFilter = 'all';
var menuItems = [];
var selectedPayMethod = 'Cash';

(function(){
    SESSION = getSession();
    if(!SESSION){window.location.replace('login.html');return;}
    if(!checkPageAccess(SESSION.role, 'cashier.html')) return;
    document.addEventListener('DOMContentLoaded',function(){
        injectNav(SESSION.role, 'cashier.html');
        document.getElementById('user-label').textContent = SESSION.name||SESSION.email;
        var roleColors = {admin:'rgba(239,68,68,0.2);color:#fca5a5',manager:'rgba(168,85,247,0.2);color:#d8b4fe',cashier:'rgba(199,149,109,0.2);color:#c7956d'};
        var roleLabels = {admin:'Admin',manager:'Manager',cashier:'Cashier'};
        document.getElementById('cashier-role-badge').innerHTML = '<span style="background:'+roleColors[SESSION.role]+';font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;">'+roleLabels[SESSION.role]+'</span>';
        
        // Add void button to sidebar footer
        var sideFooter = document.querySelector('.p-5.border-t.border-gray-700\\/50');
        if(sideFooter){
            var btn = document.createElement('button');
            btn.textContent = '🚫 Void Transaction';
            btn.className = 'w-full py-2 px-4 bg-red-900/30 hover:bg-red-900/50 rounded-lg text-xs font-semibold text-red-300 border border-red-800/30 mt-2';
            btn.onclick = openVoidModal;
            sideFooter.appendChild(btn);
        }

        init();
        setInterval(loadMenu, 30000); // refresh menu every 30s to keep stock accurate
    });
})();

async function init(){
    await loadMenu();
    setupSearch();
    if(SESSION.role==='cashier') renderMyTransactions();
}

async function loadMenu() {
    try {
        const res = await fetch('api_cashier.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'get_menu' })
        });
        const data = await res.json();
        if (data.success) {
            menuItems = data.data.map(m => ({
                ...m, 
                price: parseFloat(m.price), 
                stock: parseInt(m.stock), 
                minStock: parseInt(m.minStock) 
            }));
            buildCategoryFilters();
            renderMenuItems();
        }
    } catch (e) {
        console.error("Failed to load menu", e);
    }
}

function buildCategoryFilters(){
    var cats = ['All'];
    var seen = {};
    menuItems.forEach(function(m){ if(!seen[m.category]){seen[m.category]=true;cats.push(m.category);} });
    var el = document.getElementById('category-filters');
    el.innerHTML = cats.map(function(c){
        var active = (c==='All'&&currentFilter==='all') || c===currentFilter;
        return '<button onclick="filterCat(\''+c+'\')" class="px-4 py-2 rounded-full text-xs font-bold transition '+(active?'bg-amber-500 text-white shadow-md':'bg-white border-2 border-gray-200 text-gray-700 hover:border-amber-300')+'">'+c+'</button>';
    }).join('');
}

function filterCat(cat){
    currentFilter = cat==='All'?'all':cat;
    buildCategoryFilters();
    renderMenuItems();
}

function renderMenuItems(search){
    var q = search || document.getElementById('search-input').value || '';
    var container = document.getElementById('menu-items');
    var filtered = menuItems.filter(function(m){
        var matchCat = currentFilter==='all'||m.category===currentFilter;
        var matchQ = q===''||m.name.toLowerCase().includes(q.toLowerCase());
        return matchCat && matchQ;
    });
    
    container.innerHTML = filtered.map(function(item){
        var outOfStock = item.stock <= 0;
        var lowStock = !outOfStock && item.stock <= item.minStock;
        return '<div onclick="'+(outOfStock?'':'addToCart('+item.id+')')+'" class="item-card '+(outOfStock?'disabled-card':'')+'">' +
            '<div class="h-28 bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl mb-3 flex items-center justify-center text-4xl relative">' +
                item.emoji +
                (outOfStock?'<div class="absolute inset-0 bg-black/50 rounded-xl flex items-center justify-center"><span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full font-bold">OUT OF STOCK</span></div>':'') +
            '</div>' +
            '<h3 class="font-bold text-gray-800 text-sm leading-tight">'+item.name+'</h3>' +
            '<div class="flex justify-between items-center mt-1">' +
                '<p class="text-amber-700 font-bold">₱'+item.price.toFixed(2)+'</p>' +
                '<p class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded">'+item.stock+'</p>' +
            '</div>' +
            (lowStock?'<span class="low-stock-badge mt-1 inline-block">⚠ Low</span>':'') +
            '</div>';
    }).join('');
}

function setupSearch(){
    document.getElementById('search-input').addEventListener('input',function(e){renderMenuItems(e.target.value);});
}

function addToCart(itemId){
    var item = menuItems.find(function(m){return m.id==itemId;});
    if(!item||item.stock<=0){showToast('❌ Out of stock!','red');return;}
    var existing = cart.find(function(c){return c.id==itemId;});
    if(existing){
        if(existing.qty >= item.stock){showToast('⚠️ Cannot exceed stock ('+item.stock+' available)','amber');return;}
        existing.qty++;
    } else {
        cart.push({id:item.id, name:item.name, price:item.price, qty:1, emoji:item.emoji, maxStock:item.stock});
    }
    updateCartUI();
}

function removeFromCart(itemId){
    cart = cart.filter(function(c){return c.id!=itemId;});
    updateCartUI();
}

function updateQty(itemId, newQty){
    var item = menuItems.find(function(m){return m.id==itemId;});
    var cartItem = cart.find(function(c){return c.id==itemId;});
    if(!cartItem) return;
    var qty = parseInt(newQty)||1;
    if(qty <= 0){removeFromCart(itemId);return;}
    if(qty > item.stock){showToast('⚠️ Only '+item.stock+' in stock','amber');qty=item.stock;}
    cartItem.qty = qty;
    updateCartUI();
}

function setType(type){
    orderType = type;
    document.getElementById('btn-walkin').className = type==='Walk-in'?'flex-1 py-2.5 text-sm font-bold rounded-lg bg-white shadow-md':'flex-1 py-2.5 text-sm font-bold rounded-lg text-gray-500';
    document.getElementById('btn-delivery').className = type==='Delivery'?'flex-1 py-2.5 text-sm font-bold rounded-lg bg-white shadow-md':'flex-1 py-2.5 text-sm font-bold rounded-lg text-gray-500';
    var dfSection = document.getElementById('delivery-fee-section');
    if(type==='Delivery') dfSection.style.display='flex'; else dfSection.style.display='none';
    updateCartUI();
}

function calcTotals(){
    var sub = cart.reduce(function(a,c){return a+c.price*c.qty;},0);
    var df = orderType==='Delivery'?50:0;
    return {sub:sub, df:df, total:sub+df};
}

function updateCartUI(){
    var container = document.getElementById('cart-items');
    if(cart.length===0){
        container.innerHTML='<div class="text-center text-gray-400 mt-16"><div class="text-5xl mb-3">🛒</div><p class="text-sm">Cart is empty</p></div>';
        document.getElementById('subtotal').textContent='₱ 0.00';
        document.getElementById('total').textContent='₱ 0.00';
        return;
    }
    container.innerHTML = cart.map(function(item){
        return '<div class="cart-item slide-in">' +
            '<div class="flex justify-between items-start mb-2">' +
                '<p class="font-bold text-gray-800 text-sm">'+item.emoji+' '+item.name+'</p>' +
                '<button onclick="removeFromCart('+item.id+')" class="text-red-400 hover:text-red-600 font-bold text-sm">✕</button>' +
            '</div>' +
            '<div class="flex justify-between items-center">' +
                '<div class="flex items-center gap-2">' +
                    '<button onclick="updateQty('+item.id+','+(item.qty-1)+')" class="w-7 h-7 bg-gray-200 hover:bg-gray-300 rounded flex items-center justify-center font-bold text-sm">−</button>' +
                    '<input type="number" class="qty-input" value="'+item.qty+'" min="1" onchange="updateQty('+item.id+',this.value)" onclick="this.select()">' +
                    '<button onclick="updateQty('+item.id+','+(item.qty+1)+')" class="w-7 h-7 bg-gray-200 hover:bg-gray-300 rounded flex items-center justify-center font-bold text-sm">+</button>' +
                '</div>' +
                '<span class="font-bold text-amber-700">₱'+(item.price*item.qty).toFixed(2)+'</span>' +
            '</div>' +
            '<p class="text-xs text-gray-400 mt-1">₱'+item.price.toFixed(2)+' each</p>' +
        '</div>';
    }).join('');
    var t = calcTotals();
    document.getElementById('subtotal').textContent = '₱ '+t.sub.toFixed(2);
    document.getElementById('total').textContent = '₱ '+t.total.toFixed(2);
}

function cancelOrder(){
    if(cart.length===0){showToast('Cart is already empty','gray');return;}
    if(confirm('Cancel order? Cart will be cleared. No inventory will be deducted.')){
        cart=[];updateCartUI();showToast('🗑️ Order cancelled — no changes saved','gray');
    }
}

// ── Payment Modal ─────────────────────────────────────────────
function openPaymentModal(){
    if(cart.length===0){showToast('Add items first!','amber');return;}
    var t = calcTotals();
    document.getElementById('pay-order-total').textContent = 'Total: ₱'+t.total.toFixed(2)+(orderType==='Delivery'?' (includes ₱50 delivery fee)':'');
    document.getElementById('pay-cash-amount').value='';
    document.getElementById('pay-cash-change').textContent='₱ 0.00';
    document.getElementById('pay-error').style.display='none';
    selectPayMethod('Cash');
    document.getElementById('payment-modal').classList.remove('hidden');
}

function closePaymentModal(){document.getElementById('payment-modal').classList.add('hidden');}

function selectPayMethod(m){
    selectedPayMethod = m;
    ['Cash','BankTransfer','GCash','Maya'].forEach(function(k){
        document.getElementById('pm-'+k).classList.toggle('active',k===m);
    });
    var fieldMap = {Cash:'pay-cash-fields', BankTransfer:'pay-bank-fields', GCash:'pay-gcash-fields', Maya:'pay-maya-fields'};
    Object.keys(fieldMap).forEach(function(k){
        document.getElementById(fieldMap[k]).classList.toggle('hidden',k!==m);
    });
}

function calcChange(){
    var t = calcTotals();
    var received = parseFloat(document.getElementById('pay-cash-amount').value)||0;
    var change = received - t.total;
    var el = document.getElementById('pay-cash-change');
    el.textContent = '₱ '+(change>=0?change.toFixed(2):'0.00');
    el.style.color = change>=0?'#15803d':'#dc2626';
}

function showPayError(msg){var e=document.getElementById('pay-error');e.textContent=msg;e.style.display='block';}

async function confirmPayment(){
    document.getElementById('pay-error').style.display='none';
    var t = calcTotals();
    
    var amountTendered = null;
    var changeGiven = null;

    // Validate Frontend Input
    if(selectedPayMethod==='Cash'){
        amountTendered = parseFloat(document.getElementById('pay-cash-amount').value)||0;
        if(amountTendered < t.total){ showPayError('❌ Insufficient payment. Need ₱'+t.total.toFixed(2)+', received ₱'+amountTendered.toFixed(2)); return; }
        changeGiven = amountTendered - t.total;
    } else if(selectedPayMethod==='BankTransfer'){
        if(!document.getElementById('pay-bank-name').value.trim() || !document.getElementById('pay-bank-ref').value.trim()){ showPayError('❌ Bank name and Ref number required.'); return; }
    } else if(selectedPayMethod==='GCash'){
        if(!document.getElementById('pay-gcash-ref').value.trim()){ showPayError('❌ Reference number is required for GCash.'); return; }
    } else if(selectedPayMethod==='Maya'){
        if(!document.getElementById('pay-maya-ref').value.trim()){ showPayError('❌ Reference number is required for Maya.'); return; }
    }

    // Disable button to prevent double submission
    var btn = document.getElementById('btn-confirm-pay');
    btn.disabled = true;
    btn.innerHTML = 'Processing...';

    // Submit to Backend
    try {
        const res = await fetch('api_cashier.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                action: 'checkout',
                cart: cart,
                orderType: orderType,
                paymentMethod: selectedPayMethod,
                subtotal: t.sub,
                deliveryFee: t.df,
                amountTendered: amountTendered,
                changeGiven: changeGiven
            })
        });
        
        const data = await res.json();
        
        if (data.success) {
            closePaymentModal();
            showToast('✅ Transaction #'+data.order_id+' completed!','green');
            
            // Build Receipt Object for printing
            var receipt = {
                id: 'RCP-'+data.order_id,
                date: data.date,
                customerName: orderType==='Walk-in' ? 'Walk-in Customer' : 'Customer',
                items: cart.map(c => ({name: c.name, qty: c.qty, price: c.price, subtotal: c.price*c.qty})),
                subtotal: t.sub,
                deliveryFee: t.df,
                total: t.total,
                paymentMethod: selectedPayMethod,
                status: data.status,
                processedBy: SESSION.name||SESSION.email
            };
            showReceiptModal(receipt);
            
            cart=[];
            updateCartUI();
            await loadMenu(); // Refresh stock immediately
            if(SESSION.role==='cashier') renderMyTransactions();
            
        } else {
            showPayError(data.message);
        }
    } catch (e) {
        showPayError('Network error processing transaction.');
        console.error(e);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '✅ Confirm Payment';
    }
}

// ── Void Transaction ──────────────────────────────────────────
function openVoidModal(){document.getElementById('void-modal').classList.remove('hidden');document.getElementById('void-error').style.display='none';}
function closeVoidModal(){document.getElementById('void-modal').classList.add('hidden');}

async function confirmVoid(){
    var txId = parseInt(document.getElementById('void-tx-id').value.trim());
    var reason = document.getElementById('void-reason').value.trim();
    
    if(!txId){ document.getElementById('void-error').textContent='Enter a valid Transaction ID.';document.getElementById('void-error').style.display='block';return; }
    if(!reason){ document.getElementById('void-error').textContent='Reason is required.';document.getElementById('void-error').style.display='block';return; }

    try {
        const res = await fetch('api_cashier.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'void_transaction', order_id: txId, reason: reason })
        });
        const data = await res.json();
        
        if (data.success) {
            closeVoidModal();
            showToast('Transaction #'+txId+' voided. Inventory restored.','red');
            await loadMenu();
            if(SESSION.role==='cashier') renderMyTransactions();
        } else {
            document.getElementById('void-error').textContent = data.message;
            document.getElementById('void-error').style.display = 'block';
        }
    } catch (e) {
        console.error(e);
        document.getElementById('void-error').textContent = 'Server error.';
        document.getElementById('void-error').style.display = 'block';
    }
}

// ── My Transactions (Cashier) ─────────────────────────────────
async function renderMyTransactions(){
    var section = document.getElementById('my-tx-section');
    section.classList.remove('hidden');
    var el = document.getElementById('my-tx-list');
    
    try {
        const res = await fetch('api_cashier.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'get_my_transactions' })
        });
        const data = await res.json();
        
        if (data.success && data.data.length > 0) {
            el.innerHTML = data.data.map(function(t){
                var sc = t.status==='Completed'?'text-green-600':t.status==='Cancelled'?'text-red-500':'text-amber-600';
                return '<div class="bg-white rounded-xl p-4 shadow-sm flex justify-between items-center"><div><p class="font-bold text-gray-800">#'+t.id+' — '+t.items+'</p><p class="text-xs text-gray-400">'+new Date(t.timestamp).toLocaleString('en-PH')+'</p></div><div class="text-right"><p class="font-bold text-gray-800">₱'+parseFloat(t.total).toFixed(2)+'</p><p class="text-xs '+sc+' font-semibold">'+t.status+'</p></div></div>';
            }).join('');
        } else {
            el.innerHTML='<p class="text-gray-400 text-sm">No transactions yet.</p>';
        }
    } catch (e) {
        console.error("Failed to load transactions", e);
    }
}

// ── Toast notification ────────────────────────────────────────
function showToast(msg, color){
    var colors = {green:'#15803d',amber:'#92400e',red:'#b91c1c',gray:'#374151'};
    var toast = document.createElement('div');
    toast.textContent = msg;
    toast.style.cssText = 'position:fixed;bottom:24px;right:24px;background:'+colors[color]+';color:white;padding:12px 20px;border-radius:12px;font-weight:600;font-size:13px;z-index:9999;box-shadow:0 8px 24px rgba(0,0,0,0.3);max-width:360px;';
    document.body.appendChild(toast);
    setTimeout(function(){toast.style.opacity='0';toast.style.transition='opacity 0.5s';setTimeout(function(){document.body.removeChild(toast);},500);},3500);
}

// ── Receipt Display ───────────────────────────────────────────
function showReceiptModal(r){
    var methodLabels={Cash:'Cash',BankTransfer:'Bank Transfer',GCash:'GCash',Maya:'Maya'};
    var html = '<div style="text-align:center;border-bottom:2px dashed #ddd;padding-bottom:12px;margin-bottom:12px;">'+
        '<h2 style="font-family:Bebas Neue,sans-serif;font-size:28px;letter-spacing:3px;margin:0;">AFTERHOURS</h2>'+
        '<p style="font-size:10px;color:#888;margin:2px 0;">Coffee Management System</p>'+
        '<p style="font-size:11px;color:#666;">'+r.id+'</p>'+
        '<p style="font-size:10px;color:#888;">'+new Date(r.date).toLocaleString('en-PH')+'</p>'+
        '</div>';
    html += '<p style="font-size:11px;margin-bottom:8px;"><strong>Customer:</strong> '+r.customerName+'</p>';
    html += '<p style="font-size:11px;margin-bottom:8px;"><strong>Cashier:</strong> '+r.processedBy+'</p>';
    html += '<div style="border-bottom:1px dashed #ddd;padding-bottom:8px;margin-bottom:8px;">';
    r.items.forEach(function(it){
        html += '<div style="display:flex;justify-content:space-between;font-size:11px;padding:2px 0;"><span>'+it.qty+'x '+it.name+'</span><span>₱'+it.subtotal.toFixed(2)+'</span></div>';
    });
    html += '</div>';
    html += '<div style="display:flex;justify-content:space-between;font-size:11px;"><span>Subtotal</span><span>₱'+r.subtotal.toFixed(2)+'</span></div>';
    if(r.deliveryFee>0) html += '<div style="display:flex;justify-content:space-between;font-size:11px;"><span>Delivery Fee</span><span>₱'+r.deliveryFee.toFixed(2)+'</span></div>';
    html += '<div style="display:flex;justify-content:space-between;font-size:14px;font-weight:bold;margin-top:6px;padding-top:6px;border-top:2px solid #333;"><span>TOTAL</span><span>₱'+r.total.toFixed(2)+'</span></div>';
    html += '<div style="margin-top:8px;font-size:11px;"><strong>Payment:</strong> '+(methodLabels[r.paymentMethod]||r.paymentMethod)+'</div>';
    html += '<div style="font-size:11px;"><strong>Status:</strong> '+r.status+'</div>';
    html += '<div style="text-align:center;margin-top:14px;border-top:2px dashed #ddd;padding-top:10px;font-size:10px;color:#888;">Thank you for your purchase!<br>☕ AfterHours Coffee</div>';
    document.getElementById('receipt-content').innerHTML = html;
    document.getElementById('receipt-modal').classList.remove('hidden');
}

function printReceipt(){
    var content = document.getElementById('receipt-content').innerHTML;
    var w = window.open('','_blank','width=400,height=600');
    w.document.write('<html><head><title>Receipt</title><style>body{font-family:monospace;padding:20px;font-size:12px;}</style></head><body>'+content+'</body></html>');
    w.document.close();
    w.print();
}
</script>
</body>
</html>