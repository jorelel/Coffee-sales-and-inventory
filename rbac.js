/**
 * AfterHours – Role-Based Access Control (RBAC) Helper
 * Shared across all pages for consistent navigation enforcement.
 */

// Define which navigation links each role can see
var RBAC_NAV = {
    admin:           ['index.php','cashier.php','inventory.php','orders.php','delivery.php','sales.php','customers.php','suppliers.php','users.php','reports.php'],
    manager:         ['index.php','cashier.php','inventory.php','orders.php','delivery.php','sales.php','customers.php','suppliers.php','users.php','reports.php'],
    cashier:         ['cashier.php','inventory.php','orders.php'],
    inventory_staff: ['inventory.php','delivery.php','orders.php'],
    customer:        ['customer-dashboard.php','customer-orders.php']
};

// Full nav definitions (label + href + emoji)
var ALL_NAV_ITEMS = [
    { href: 'index.php',      emoji: '📊', label: 'Dashboard' },
    { href: 'cashier.php',    emoji: '💳', label: 'POS / Cashier' },
    { href: 'inventory.php',  emoji: '📦', label: 'Inventory' },
    { href: 'orders.php',     emoji: '📋', label: 'Orders' },
    { href: 'delivery.php',   emoji: '🚚', label: 'Delivery' },
    { href: 'sales.php',      emoji: '💰', label: 'Sales' },
    { href: 'customers.php',  emoji: '👥', label: 'Customers' },
    { href: 'suppliers.php',  emoji: '🏭', label: 'Suppliers' },
    { href: 'users.php',      emoji: '👤', label: 'Users' },
    { href: 'reports.php',    emoji: '📈', label: 'Reports' }
];

/**
 * Build sidebar nav HTML filtered by role.
 * @param {string} role - The user role
 * @param {string} currentPage - The current page filename (e.g. 'inventory.php')
 * @returns {string} HTML string of nav links
 */
function buildNavForRole(role, currentPage) {
    var allowed = RBAC_NAV[role] || [];
    return ALL_NAV_ITEMS.filter(function(item) {
        return allowed.indexOf(item.href) !== -1;
    }).map(function(item) {
        var isActive = item.href === currentPage;
        return '<a href="' + item.href + '" class="nav-item ' + (isActive ? 'active' : '') + ' block px-5 py-3 rounded-lg ' + (isActive ? '' : 'hover:bg-white/5') + ' transition text-sm">' +
            '<span class="flex items-center gap-3"><span>' + item.emoji + '</span><span>' + item.label + '</span></span></a>';
    }).join('');
}

/**
 * Check if a role is allowed on a given page. If not, redirect.
 * @param {string} role
 * @param {string} currentPage
 * @returns {boolean} true if allowed
 */
function checkPageAccess(role, currentPage) {
    var allowed = RBAC_NAV[role] || [];
    if (allowed.indexOf(currentPage) === -1) {
        // Redirect to first allowed page
        if (role === 'customer') { window.location.replace('customer-dashboard.php'); }
        else if (allowed.length > 0) { window.location.replace(allowed[0]); }
        else { window.location.replace('login.php'); }
        return false;
    }
    return true;
}

/**
 * Inject nav into sidebar <nav> element.
 * Expects the nav element to have id="sidebar-nav".
 */
function injectNav(role, currentPage) {
    var navEl = document.getElementById('sidebar-nav');
    if (!navEl) return;

    // Inject scrollbar CSS once
    if (!document.getElementById('nav-scroll-css')) {
        var style = document.createElement('style');
        style.id = 'nav-scroll-css';
        style.textContent =
            '#sidebar-nav { overflow-y: auto; scrollbar-width: thin; scrollbar-color: rgba(199,149,109,0.4) transparent; position: relative; }' +
            '#sidebar-nav::-webkit-scrollbar { width: 5px; }' +
            '#sidebar-nav::-webkit-scrollbar-track { background: transparent; }' +
            '#sidebar-nav::-webkit-scrollbar-thumb { background: rgba(199,149,109,0.4); border-radius: 10px; }' +
            '#sidebar-nav::-webkit-scrollbar-thumb:hover { background: rgba(199,149,109,0.7); }' +
            '.nav-scroll-btn { display:none; position:absolute; left:50%; transform:translateX(-50%); z-index:5; background:rgba(199,149,109,0.25); border:none; color:#c7956d; font-size:10px; cursor:pointer; padding:2px 20px; border-radius:8px; transition:all 0.2s; }' +
            '.nav-scroll-btn:hover { background:rgba(199,149,109,0.45); }';
        document.head.appendChild(style);
    }

    // Build nav links
    var linksHtml = '<div class="text-[10px] uppercase text-gray-500 font-bold mb-3 px-3 tracking-widest">Modules</div>' + buildNavForRole(role, currentPage);

    // Add scroll arrows
    navEl.innerHTML =
        '<button class="nav-scroll-btn" id="nav-scroll-up" style="top:0;" onclick="document.getElementById(\'sidebar-nav\').scrollBy({top:-80,behavior:\'smooth\'})">▲</button>' +
        '<div id="nav-links-wrap">' + linksHtml + '</div>' +
        '<button class="nav-scroll-btn" id="nav-scroll-down" style="bottom:0;" onclick="document.getElementById(\'sidebar-nav\').scrollBy({top:80,behavior:\'smooth\'})">▼</button>';

    // Show/hide arrows based on scroll position
    function updateScrollArrows() {
        var up = document.getElementById('nav-scroll-up');
        var dn = document.getElementById('nav-scroll-down');
        if (!up || !dn) return;
        up.style.display = navEl.scrollTop > 4 ? 'block' : 'none';
        dn.style.display = (navEl.scrollTop + navEl.clientHeight < navEl.scrollHeight - 4) ? 'block' : 'none';
    }
    navEl.addEventListener('scroll', updateScrollArrows);
    setTimeout(updateScrollArrows, 100);
}