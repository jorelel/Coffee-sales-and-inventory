<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Users</title>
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
        <header class="mb-6">
            <h1 class="text-5xl font-bold text-gray-800" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;">User Management</h1>
            <p class="text-gray-500 mt-1">View staff accounts and registered customers</p>
        </header>

        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 overflow-hidden mb-8">
            <div class="p-5 border-b bg-gray-50"><h3 class="font-bold text-lg">👤 Staff Accounts</h3></div>
            <table class="w-full">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b">
                    <tr>
                        <th class="p-4 text-left">Name</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Role</th>
                        <th class="p-4 text-left">Status</th>
                    </tr>
                </thead>
                <tbody id="staff-table" class="text-sm divide-y"></tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 overflow-hidden">
            <div class="p-5 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-lg">👥 Customer Accounts</h3>
                <span id="cust-count" class="text-sm text-gray-500"></span>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b">
                    <tr>
                        <th class="p-4 text-left">Name</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Phone</th>
                        <th class="p-4 text-left">Registered</th>
                    </tr>
                </thead>
                <tbody id="cust-table" class="text-sm divide-y"></tbody>
            </table>
        </div>
    </main>

<script>
function getSession(){return JSON.parse(sessionStorage.getItem('afterhoursSession')||'null');}
function handleLogout(){if(confirm('Log out?')){sessionStorage.removeItem('afterhoursSession');window.location.href='login.php';}}

(function(){
    var session=getSession();
    if(!session){window.location.replace('login.php');return;}
    if(!checkPageAccess(session.role, 'users.php')) return;
    
    document.addEventListener('DOMContentLoaded',function(){
        injectNav(session.role, 'users.php');
        document.getElementById('user-label').textContent=session.name||session.email;
        document.getElementById('page-role-badge').innerHTML='<span style="background:rgba(168,85,247,0.2);color:#d8b4fe;font-size:10px;font-weight:700;letter-spacing:1.5px;padding:3px 10px;border-radius:20px;text-transform:uppercase;display:inline-block;">'+(session.role==='admin'?'Admin':'Manager')+'</span>';

        loadUsersData();
    });
})();

async function loadUsersData() {
    try {
        const response = await fetch('api_users.php');
        const res = await response.json();

        if (res.success) {
            const data = res.data;

            // Render Staff
            var roleBadge = {
                'admin': 'bg-red-100 text-red-700',
                'manager': 'bg-purple-100 text-purple-700',
                'cashier': 'bg-amber-100 text-amber-700',
                'inventory_staff': 'bg-green-100 text-green-700'
            };
            
            document.getElementById('staff-table').innerHTML = data.staff.map(function(s){
                var formattedRole = s.role.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()); // e.g. "inventory_staff" -> "Inventory Staff"
                return '<tr class="hover:bg-amber-50/20 transition"><td class="p-4 font-bold text-gray-800">'+s.name+'</td><td class="p-4 text-gray-600">'+s.email+'</td><td class="p-4"><span class="'+(roleBadge[s.role]||'bg-gray-100 text-gray-700')+' px-3 py-1 rounded-full text-xs font-bold">'+formattedRole+'</span></td><td class="p-4"><span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Active</span></td></tr>';
            }).join('');

            // Render Customers
            document.getElementById('cust-count').textContent = data.customers.length + ' registered';
            
            document.getElementById('cust-table').innerHTML = data.customers.length ? data.customers.map(function(c){
                return '<tr class="hover:bg-amber-50/20 transition"><td class="p-4 font-bold text-gray-800">'+c.name+'</td><td class="p-4 text-gray-600">'+c.email+'</td><td class="p-4 text-gray-600">'+(c.phone||'—')+'</td><td class="p-4 text-gray-500 text-xs">'+(c.created_at ? new Date(c.created_at).toLocaleDateString('en-PH') : '—')+'</td></tr>';
            }).join('') : '<tr><td colspan="4" class="p-8 text-center text-gray-400">No customer accounts yet.</td></tr>';

        } else {
            console.error("Error loading users:", res.message);
        }
    } catch (error) {
        console.error("Fetch failed:", error);
    }
}
</script>
</body>
</html>