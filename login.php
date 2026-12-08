<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfterHours | Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --coffee-dark: #1a0f0a; --coffee-brown: #3d2817; --coffee-accent: #c7956d; --coffee-light: #e8d5c4; --coffee-cream: #f5ebe0; }
        * { font-family: 'Outfit', sans-serif; box-sizing: border-box; }
        body { min-height: 100vh; display: flex; margin: 0; background: var(--coffee-dark); }
        .left-panel { flex: 1; position: relative; display: flex; flex-direction: column; justify-content: flex-end; padding: 60px; overflow: hidden; }
        .left-panel-bg { position: absolute; inset: 0; background: linear-gradient(160deg, rgba(26,15,10,0.05) 0%, rgba(26,15,10,0.7) 60%, rgba(26,15,10,0.97) 100%), url('https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=900&q=80') center/cover no-repeat; }
        .left-panel-content { position: relative; z-index: 2; }
        .brand { font-family: 'Bebas Neue', sans-serif; letter-spacing: 6px; font-size: 72px; line-height: 1; background: linear-gradient(135deg, var(--coffee-accent), #f5d9b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .tagline { color: rgba(255,255,255,0.55); font-size: 14px; letter-spacing: 3px; text-transform: uppercase; margin-top: 8px; }
        .left-quote { color: rgba(255,255,255,0.75); font-size: 22px; font-weight: 300; line-height: 1.5; margin-top: 36px; max-width: 380px; }
        .left-quote em { color: var(--coffee-accent); font-style: normal; font-weight: 600; }
        .dots { display: flex; gap: 8px; margin-top: 40px; }
        .dot { width: 32px; height: 4px; border-radius: 2px; background: rgba(255,255,255,0.2); }
        .dot.active { background: var(--coffee-accent); }
        .right-panel { width: 500px; flex-shrink: 0; background: var(--coffee-cream); display: flex; flex-direction: column; justify-content: center; padding: 50px 44px; position: relative; overflow-y: auto; }
        .right-panel::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: linear-gradient(90deg, var(--coffee-accent), #f5d9b8); }
        .tab-row { display: flex; gap: 0; margin-bottom: 28px; background: #e2cfc0; border-radius: 12px; padding: 4px; }
        .tab-btn { flex: 1; padding: 10px; border: none; background: transparent; font-family: 'Outfit', sans-serif; font-size: 13px; font-weight: 600; color: #8a6a55; cursor: pointer; border-radius: 9px; transition: all 0.25s; letter-spacing: 0.5px; }
        .tab-btn.active { background: white; color: var(--coffee-dark); box-shadow: 0 2px 8px rgba(0,0,0,0.12); }
        .section-title { font-family: 'Bebas Neue', sans-serif; letter-spacing: 2px; font-size: 32px; color: var(--coffee-dark); margin-bottom: 4px; }
        .section-sub { color: #a08070; font-size: 13px; margin-bottom: 20px; }
        .role-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 20px; }
        .role-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; margin-bottom: 20px; }
        .role-card { border: 2px solid #ddd0c4; border-radius: 14px; padding: 12px 14px; cursor: pointer; transition: all 0.2s; background: white; display: flex; align-items: center; gap: 8px; }
        .role-card:hover { border-color: var(--coffee-accent); }
        .role-card.selected { border-color: var(--coffee-accent); background: rgba(199,149,109,0.08); }
        .role-icon { font-size: 20px; }
        .role-label { font-size: 12px; font-weight: 700; color: var(--coffee-dark); line-height: 1.2; }
        .role-sub { font-size: 10px; color: #a08070; }
        .field-group { margin-bottom: 16px; }
        .field-label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #7a5c4a; margin-bottom: 6px; }
        .field-input { width: 100%; border: 2px solid #ddd0c4; border-radius: 12px; padding: 12px 16px; font-size: 14px; font-family: 'Outfit', sans-serif; background: white; color: var(--coffee-dark); outline: none; transition: border-color 0.2s; }
        .field-input:focus { border-color: var(--coffee-accent); }
        .field-input::placeholder { color: #bfaa99; }
        .submit-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, var(--coffee-brown), #5a3a25); border: none; border-radius: 12px; color: white; font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 700; letter-spacing: 0.5px; cursor: pointer; transition: all 0.25s; margin-top: 4px; }
        .submit-btn:hover { background: linear-gradient(135deg, #4d2915, #3d2817); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(61,40,23,0.35); }
        .divider { display: flex; align-items: center; gap: 12px; margin: 16px 0; }
        .divider-line { flex: 1; height: 1px; background: #ddd0c4; }
        .divider-text { font-size: 12px; color: #bfaa99; font-weight: 500; }
        .error-msg { background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 14px; display: none; }
        .success-msg { background: #dcfce7; border: 1px solid #86efac; color: #15803d; border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 14px; display: none; }
        .strength-bar { height: 4px; background: #e2cfc0; border-radius: 2px; margin-top: 6px; overflow: hidden; }
        .strength-fill { height: 100%; width: 0%; border-radius: 2px; transition: all 0.3s; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }
        .slide-in { animation: slideIn 0.3s ease-out; }
        @media (max-width: 768px) { .left-panel { display: none; } .right-panel { width: 100%; padding: 40px 28px; } }
    </style>
</head>
<body>
    <div class="left-panel">
        <div class="left-panel-bg"></div>
        <div class="left-panel-content">
            <div class="brand">AFTER<br>HOURS</div>
            <div class="tagline">Coffee Management System</div>
            <div class="left-quote">Where every cup is crafted with <em>intention</em>, and every order tracked with <em>precision</em>.</div>
            <div class="dots"><div class="dot active"></div><div class="dot"></div><div class="dot"></div></div>
        </div>
    </div>

    <div class="right-panel">
        <div class="tab-row">
            <button class="tab-btn active" id="tab-login" onclick="showTab('login')">Staff / Admin</button>
            <button class="tab-btn" id="tab-customer" onclick="showTab('customer')">Customer</button>
            <button class="tab-btn" id="tab-signup" onclick="showTab('signup')">Register</button>
        </div>

        <div id="login-section" class="slide-in">
            <div class="section-title">Welcome Back</div>
            <div class="section-sub">Select your role and sign in</div>

            <div class="role-grid-3" id="staff-role-selector">
                <div class="role-card selected" id="role-manager" onclick="selectRole('manager')">
                    <span class="role-icon">👔</span>
                    <div><div class="role-label">Manager</div><div class="role-sub">Full access</div></div>
                </div>
                <div class="role-card" id="role-cashier" onclick="selectRole('cashier')">
                    <span class="role-icon">🧾</span>
                    <div><div class="role-label">Cashier</div><div class="role-sub">POS only</div></div>
                </div>
                <div class="role-card" id="role-inventory_staff" onclick="selectRole('inventory_staff')">
                    <span class="role-icon">📦</span>
                    <div><div class="role-label">Inventory</div><div class="role-sub">Stock & POs</div></div>
                </div>
            </div>

            <div id="login-error" class="error-msg"></div>

            <div class="field-group">
                <label class="field-label">Email Address</label>
                <input type="email" id="login-email" class="field-input" placeholder="you@afterhours.com">
            </div>
            <div class="field-group">
                <label class="field-label">Password</label>
                <input type="password" id="login-password" class="field-input" placeholder="Enter your password">
            </div>
            <button class="submit-btn" onclick="handleStaffLogin()">Sign In →</button>

            <div style="margin-top:16px;padding:12px 14px;background:#f5ebe0;border-radius:10px;font-size:11px;color:#7a5c4a;line-height:1.7;">
                <strong>Demo Credentials:</strong><br>
                Manager: manager@afterhours.com / manager321<br>
                Cashier: cashier@afterhours.com / cashier321<br>
                Inventory: inventory@afterhours.com / inventory321
            </div>
        </div>

        <div id="customer-section" class="hidden slide-in">
            <div class="section-title">Customer Login</div>
            <div class="section-sub">Sign in to order & track your coffee</div>
            <div id="customer-error" class="error-msg"></div>
            <div class="field-group">
                <label class="field-label">Email Address</label>
                <input type="email" id="customer-email" class="field-input" placeholder="you@example.com">
            </div>
            <div class="field-group">
                <label class="field-label">Password</label>
                <input type="password" id="customer-password" class="field-input" placeholder="Enter your password">
            </div>
            <button class="submit-btn" onclick="handleCustomerLogin()">Sign In →</button>
            <div class="divider"><div class="divider-line"></div><span class="divider-text">NEW HERE?</span><div class="divider-line"></div></div>
            <button onclick="showTab('signup')" style="width:100%;padding:12px;background:transparent;border:2px solid #ddd0c4;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:600;color:#7a5c4a;cursor:pointer;transition:all 0.2s;" onmouseover="this.style.borderColor='#c7956d'" onmouseout="this.style.borderColor='#ddd0c4'">Create a Customer Account</button>
        </div>

        <div id="signup-section" class="hidden slide-in">
            <div class="section-title">Join AfterHours</div>
            <div class="section-sub">Create your customer account today</div>
            <div id="signup-error" class="error-msg"></div>
            <div id="signup-success" class="success-msg"></div>
            <div class="field-group"><label class="field-label">Full Name</label><input type="text" id="signup-name" class="field-input" placeholder="Juan dela Cruz"></div>
            <div class="field-group"><label class="field-label">Email Address</label><input type="email" id="signup-email" class="field-input" placeholder="you@example.com"></div>
            <div class="field-group"><label class="field-label">Phone Number</label><input type="tel" id="signup-phone" class="field-input" placeholder="09XX XXX XXXX"></div>
            <div class="field-group">
                <label class="field-label">Password</label>
                <input type="password" id="signup-password" class="field-input" placeholder="Min. 8 characters" oninput="checkStrength(this.value)">
                <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
            </div>
            <div class="field-group"><label class="field-label">Confirm Password</label><input type="password" id="signup-confirm" class="field-input" placeholder="Repeat your password"></div>
            <button class="submit-btn" onclick="handleSignup()">Create Account →</button>
            <div class="divider"><div class="divider-line"></div><span class="divider-text">ALREADY HAVE AN ACCOUNT?</span><div class="divider-line"></div></div>
            <button onclick="showTab('customer')" style="width:100%;padding:12px;background:transparent;border:2px solid #ddd0c4;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:600;color:#7a5c4a;cursor:pointer;transition:all 0.2s;" onmouseover="this.style.borderColor='#c7956d'" onmouseout="this.style.borderColor='#ddd0c4'">Sign In Instead</button>
        </div>
    </div>

<script>
    let currentRole = 'manager';

    function showTab(tab) {
        ['login','customer','signup'].forEach(t => {
            document.getElementById(t+'-section').classList.toggle('hidden', t !== tab);
        });
        document.getElementById('tab-login').classList.toggle('active', tab === 'login');
        document.getElementById('tab-customer').classList.toggle('active', tab === 'customer');
        document.getElementById('tab-signup').classList.toggle('active', tab === 'signup');
        clearErrors();
    }

    function selectRole(role) {
        currentRole = role;
        ['manager','cashier','inventory_staff'].forEach(r => {
            document.getElementById('role-' + r).classList.toggle('selected', r === role);
        });
    }

    function clearErrors() {
        ['login-error','customer-error','signup-error','signup-success'].forEach(id => {
            var el = document.getElementById(id);
            if (el) el.style.display = 'none';
        });
    }

    function showError(id, msg) { var el = document.getElementById(id); el.textContent = msg; el.style.display = 'block'; }
    function showSuccess(id, msg) { var el = document.getElementById(id); el.textContent = msg; el.style.display = 'block'; }

    function redirectByRole(role) {
        if (role === 'admin' || role === 'manager') window.location.href = 'index.php';
        else if (role === 'cashier') window.location.href = 'cashier.php';
        else if (role === 'inventory_staff') window.location.href = 'inventory.php';
        else window.location.href = 'customer-dashboard.php';
    }

    async function handleStaffLogin() {
        clearErrors();
        const email = document.getElementById('login-email').value.trim();
        const password = document.getElementById('login-password').value;
        if (!email || !password) { showError('login-error', 'Please fill in all fields.'); return; }

        try {
            const res = await fetch('api_auth.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'staff_login', email: email, password: password, role: currentRole })
            });
            const data = await res.json();
            
            if (data.success) {
                sessionStorage.setItem('afterhoursSession', JSON.stringify(data.user));
                redirectByRole(data.user.role);
            } else {
                showError('login-error', data.message || 'Invalid credentials.');
            }
        } catch (error) {
            showError('login-error', 'Server error. Please try again later.');
        }
    }

    async function handleCustomerLogin() {
        clearErrors();
        const email = document.getElementById('customer-email').value.trim();
        const password = document.getElementById('customer-password').value;
        if (!email || !password) { showError('customer-error', 'Please fill in all fields.'); return; }
        
        try {
            const res = await fetch('api_auth.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'customer_login', email: email, password: password })
            });
            const data = await res.json();
            
            if (data.success) {
                sessionStorage.setItem('afterhoursSession', JSON.stringify(data.user));
                window.location.href = 'customer-dashboard.php';
            } else {
                showError('customer-error', data.message || 'No account found with these credentials.');
            }
        } catch (error) {
            showError('customer-error', 'Server error. Please try again later.');
        }
    }

    async function handleSignup() {
        clearErrors();
        const name = document.getElementById('signup-name').value.trim();
        const email = document.getElementById('signup-email').value.trim();
        const phone = document.getElementById('signup-phone').value.trim();
        const password = document.getElementById('signup-password').value;
        const confirm = document.getElementById('signup-confirm').value;
        
        if (!name || !email || !phone || !password || !confirm) { showError('signup-error', 'Please fill in all fields.'); return; }
        if (password.length < 8) { showError('signup-error', 'Password must be at least 8 characters.'); return; }
        if (password !== confirm) { showError('signup-error', 'Passwords do not match.'); return; }
        if (!/\S+@\S+\.\S+/.test(email)) { showError('signup-error', 'Please enter a valid email address.'); return; }
        
        try {
            const res = await fetch('api_auth.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'customer_signup', name: name, email: email, phone: phone, password: password })
            });
            const data = await res.json();
            
            if (data.success) {
                showSuccess('signup-success', '✅ Account created! Signing you in...');
                setTimeout(function() {
                    sessionStorage.setItem('afterhoursSession', JSON.stringify(data.user));
                    window.location.href = 'customer-dashboard.php';
                }, 1200);
            } else {
                showError('signup-error', data.message);
            }
        } catch (error) {
            showError('signup-error', 'Server error. Please try again later.');
        }
    }

    function checkStrength(val) {
        var fill = document.getElementById('strength-fill');
        var score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        var colors = ['#ef4444','#f97316','#eab308','#22c55e'];
        var widths = ['25%','50%','75%','100%'];
        fill.style.width = val ? (widths[score-1] || '10%') : '0%';
        fill.style.background = val ? (colors[score-1] || '#ef4444') : 'transparent';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Enter') return;
        if (!document.getElementById('signup-section').classList.contains('hidden')) handleSignup();
        else if (!document.getElementById('customer-section').classList.contains('hidden')) handleCustomerLogin();
        else handleStaffLogin();
    });

    var session = JSON.parse(sessionStorage.getItem('afterhoursSession') || 'null');
    if (session) redirectByRole(session.role);
</script>
</body>
</html>