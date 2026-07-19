
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>FarmVest Dashboard | 10% Daily Agri-Earnings</title>
    <link rel="icon" type="image/png" href="https://i.imgur.com/DIpVGXw.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2b7a4b;
            --primary-dark: #1e5a3a;
            --primary-soft: rgba(43, 122, 75, 0.12);
            --accent-gold: #f3b33d;
            --bg-light: #f8fafc;
            --bg-dark: #0f172a;
            --card-light: #ffffff;
            --card-dark: #1e293b;
            --text-dark: #0f172a;
            --text-gray: #475569;
            --text-light: #e2e8f0;
            --border-light: #e2e8f0;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 12px 24px -8px rgba(0, 0, 0, 0.08);
            --radius-xl: 20px;
            --radius-lg: 16px;
            --radius-md: 12px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.5;
            transition: background 0.2s ease;
        }

        body.night-mode {
            background: var(--bg-dark);
            color: var(--text-light);
        }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #e2e8f0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

        /* CSS LOGO (no image) */
        .css-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .logo-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(145deg, var(--primary), var(--primary-dark));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(43,122,75,0.25);
        }
        .logo-icon i {
            font-size: 20px;
            color: var(--accent-gold);
        }
        .logo-text {
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, var(--primary), var(--accent-gold));
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        .logo-sub {
            font-size: 0.6rem;
            font-weight: 500;
            color: var(--text-gray);
        }
        body.night-mode .logo-sub {
            color: #94a3b8;
        }

        /* Top Navbar */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 68px;
            background: var(--card-light);
            backdrop-filter: blur(0px);
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.8rem;
            z-index: 1000;
        }
        body.night-mode .top-navbar {
            background: var(--card-dark);
            border-bottom-color: rgba(255,255,255,0.08);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: transparent;
            border: none;
            padding: 0.4rem;
        }
        .hamburger span {
            width: 24px;
            height: 2px;
            background: var(--text-dark);
            border-radius: 3px;
            transition: 0.25s;
        }
        body.night-mode .hamburger span { background: var(--text-light); }

        .night-toggle {
            background: var(--primary-soft);
            color: var(--primary);
            border: none;
            padding: 0.45rem 1.1rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .night-toggle:hover { background: var(--primary); color: white; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 68px;
            left: 0;
            bottom: 0;
            width: 260px;
            background: var(--card-light);
            border-right: 1px solid var(--border-light);
            padding: 1.5rem 0.8rem;
            overflow-y: auto;
            transition: transform 0.3s ease, width 0.3s ease;
            z-index: 900;
        }
        body.night-mode .sidebar {
            background: var(--card-dark);
            border-right-color: rgba(255,255,255,0.06);
        }
        .sidebar.collapsed { width: 78px; }
        .sidebar-toggle {
            width: 38px;
            height: 38px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            cursor: pointer;
            transition: 0.2s;
        }
        .sidebar ul { list-style: none; }
        .sidebar ul li { margin-bottom: 0.2rem; }
        .sidebar ul li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.7rem 0.9rem;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: var(--radius-md);
            font-weight: 500;
            font-size: 0.88rem;
            transition: 0.2s;
        }
        body.night-mode .sidebar ul li a { color: #cbd5e1; }
        .sidebar ul li a i { width: 26px; font-size: 1.1rem; text-align: center; }
        .sidebar ul li a:hover, .sidebar ul li.active a {
            background: var(--primary-soft);
            color: var(--primary);
        }
        .sidebar.collapsed ul li a span { display: none; }
        .sidebar.collapsed ul li a { justify-content: center; padding: 0.7rem 0; }

        /* Backdrop */
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 800;
            opacity: 0;
            pointer-events: none;
            transition: 0.3s;
        }
        .sidebar-backdrop.active { opacity: 1; pointer-events: all; }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 92px 0 2.5rem;
            transition: margin-left 0.3s ease;
        }
        .main-content.expanded { margin-left: 78px; }
        .container { max-width: 1300px; margin: 0 auto; padding: 0 1.5rem; }

        /* Dashboard Header - Compact */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.8rem;
        }
        .welcome h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--accent-gold));
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        .welcome p { font-size: 0.85rem; color: var(--text-gray); }
        body.night-mode .welcome p { color: #94a3b8; }

        .header-right { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .balance-card {
            background: var(--card-light);
            border-radius: var(--radius-lg);
            padding: 0.8rem 1.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
            text-align: center;
        }
        body.night-mode .balance-card { background: var(--card-dark); }
        .balance-card .label { font-size: 0.7rem; font-weight: 500; color: var(--text-gray); text-transform: uppercase; letter-spacing: 0.5px; }
        .balance-card .amount { font-size: 1.5rem; font-weight: 800; color: var(--primary); margin-top: 0.2rem; }

        .quick-actions { position: relative; }
        .quick-actions-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.55rem 1.2rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .quick-actions-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--card-light);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-md);
            min-width: 200px;
            margin-top: 0.6rem;
            padding: 0.4rem 0;
            display: none;
            z-index: 50;
            border: 1px solid var(--border-light);
        }
        body.night-mode .quick-actions-dropdown { background: var(--card-dark); }
        .quick-actions-dropdown.active { display: block; }
        .quick-actions-dropdown a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.65rem 1.2rem;
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.2s;
        }
        body.night-mode .quick-actions-dropdown a { color: var(--text-light); }
        .quick-actions-dropdown a:hover { background: var(--primary-soft); color: var(--primary); }

        /* Stats Grid - Compact */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.2rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: var(--card-light);
            border-radius: var(--radius-lg);
            padding: 1rem 1.2rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
            transition: 0.2s;
        }
        body.night-mode .stat-card { background: var(--card-dark); }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .stat-card h3 { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-gray); margin-bottom: 0.3rem; }
        .stat-card .value { font-size: 1.4rem; font-weight: 800; color: var(--primary); }
        .stat-card img { width: 100%; max-height: 80px; object-fit: contain; border-radius: 8px; margin-top: 0.3rem; }

        /* Referral Section - Clean & Compact */
        .referral-section {
            background: var(--card-light);
            border-radius: var(--radius-xl);
            padding: 1.6rem 1.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
            text-align: center;
        }
        body.night-mode .referral-section { background: var(--card-dark); }
        .referral-section h2 { font-size: 1.3rem; font-weight: 800; color: var(--primary); margin-bottom: 0.3rem; }
        .referral-section .subtitle { font-size: 0.8rem; color: var(--text-gray); margin-bottom: 1.2rem; }
        .referral-link-wrapper {
            max-width: 500px;
            margin: 0 auto 1rem;
            display: flex;
            gap: 10px;
        }
        .referral-link-wrapper input {
            flex: 1;
            padding: 0.7rem 1rem;
            border: 1px solid var(--border-light);
            border-radius: 60px;
            font-size: 0.8rem;
            background: var(--bg-light);
            color: var(--text-dark);
            outline: none;
        }
        body.night-mode .referral-link-wrapper input { background: rgba(255,255,255,0.05); color: white; }
        .qr-btn {
            background: var(--primary);
            color: white;
            border: none;
            width: 46px;
            border-radius: 46px;
            font-size: 1rem;
            cursor: pointer;
        }
        .btn-group {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.7rem;
            margin-top: 0.8rem;
        }
        .btn-group .btn {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-group .btn:hover { background: var(--primary); color: white; }
        #qrCode { margin: 1rem auto; display: inline-block; background: white; padding: 0.8rem; border-radius: 16px; }

        /* Scroll Up */
        #scrollUpBtn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 42px;
            height: 42px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 1.1rem;
            cursor: pointer;
            display: none;
            z-index: 1100;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .hamburger { display: flex; }
            .sidebar { transform: translateX(-100%); width: 260px; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0 !important; }
            .main-content.expanded { margin-left: 0; }
        }
        @media (max-width: 768px) {
            .dashboard-header { flex-direction: column; align-items: stretch; }
            .header-right { flex-direction: column; width: 100%; }
            .balance-card { width: 100%; }
            .referral-link-wrapper { flex-direction: column; }
            .qr-btn { width: 100%; padding: 0.6rem; }
            .btn-group { flex-direction: column; align-items: stretch; }
            .container { padding: 0 1rem; }
        }
    </style>
</head>
<body>

    <!-- Top Navbar (CSS Logo without image) -->
    <nav class="top-navbar">
        <a href="/" class="css-logo">
            <div class="logo-icon"><i class="fas fa-leaf"></i></div>
            <div>
                <div class="logo-text">FARM MARKETS</div>
                <div class="logo-sub">AGRI-ADS VENTURE</div>
            </div>
        </a>
        <button class="hamburger" id="menuToggle">
            <span></span><span></span><span></span>
        </button>
        <div class="right">
            <button class="night-toggle" id="nightToggle">
                <i class="fa-solid fa-moon"></i> <span>Night</span>
            </button>
        </div>
    </nav>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="sidebar">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-angle-double-left"></i>
        </button>
        <ul>
            <li class="active"><a href="/home"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <li><a href="/instapadi/profile"><i class="fas fa-user"></i><span>Profile</span></a></li>
            <li><a href="/deposit"><i class="fas fa-donate"></i><span>Add Funds</span></a></li>
            <li><a href="/advertise"><i class="fas fa-box"></i><span>Product Sale</span></a></li>
            <li><a href="/wallets"><i class="fas fa-wallet"></i><span>Wallets</span></a></li>
            <li><a href="/withdraw"><i class="fas fa-money-check-alt"></i><span>Withdrawal</span></a></li>
            <li><a href="/user/roi"><i class="fas fa-chart-line"></i><span>User ROI</span></a></li>
            <li><a href="/affiliates"><i class="fas fa-users"></i><span>Referrals</span></a></li>
            <li>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            </li>
        </ul>
    </aside>

    <main class="main-content" id="mainContent">
        <div class="container">
            <header class="dashboard-header">
                <div class="welcome">
                    <h1>Welcome, {{ auth()->user()->name }}!</h1>
                    <p>Your Agri-Ads dashboard — track 10% daily earnings</p>
                </div>
                <div class="header-right">
                    <div class="balance-card">
                        <div class="label">Withdrawable Balance</div>
                        <div class="amount">₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->where('status', 'active')->sum('total'), 2) }}</div>
                    </div>
                    <div class="quick-actions">
                        <button class="quick-actions-btn"><i class="fas fa-bolt"></i> Quick Actions</button>
                        <div class="quick-actions-dropdown">
                            <a href="/withdraw"><i class="fas fa-money-check-alt"></i> Withdraw Funds</a>
                            <a href="/deposit"><i class="fas fa-donate"></i> Add Funds</a>
                            <a href="/advertise"><i class="fas fa-box"></i> Advertise Now</a>
                        </div>
                    </div>
                </div>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Funds For Ads</h3>
                    <div class="value">₦{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status', 'approved')->sum('amount'), 2) }}</div>
                </div>
                <div class="stat-card">
                    <h3>Withdrawable</h3>
                    <div class="value">₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->where('status', 'active')->sum('total'), 2) }}</div>
                </div>
                <div class="stat-card">
                    <div class="css-logo" style="justify-content:center; margin-top:5px;">
                        <div class="logo-icon" style="width:42px;height:42px;"><i class="fas fa-chart-line"></i></div>
                        <div><div class="logo-text" style="font-size:0.85rem;">10% Daily ROI</div></div>
                    </div>
                </div>
            </div>

            <!-- Referral Section (preserved logic) -->
            <section class="referral-section">
                <h2>🌱 Refer & Earn More</h2>
                <p class="subtitle">Invite friends, earn bonuses on every successful referral</p>
                <div class="referral-link-wrapper">
                    <input type="text" id="referralLink" value="{{ url('/register?ref=' . auth()->user()->referral_code) }}" readonly>
                    <button class="qr-btn" onclick="showQRCode()"><i class="fas fa-qrcode"></i></button>
                </div>
                <div id="qrCode" style="display:none; margin:0.8rem auto;">
                    <img id="qrImage" alt="QR Code" style="width:130px; height:130px;">
                </div>
                <div class="btn-group">
                    <button class="btn" onclick="copyReferralLink()"><i class="far fa-copy"></i> Copy Link</button>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/register?ref=' . auth()->user()->referral_code)) }}" target="_blank" class="btn"><i class="fab fa-facebook-f"></i> Facebook</a>
                    <a href="https://twitter.com/intent/tweet?text=Join%20Farm%20Markets%20Ads%20and%20earn%2010%25%20daily!%20{{ urlencode(url('/register?ref=' . auth()->user()->referral_code)) }}" target="_blank" class="btn"><i class="fab fa-twitter"></i> Twitter</a>
                    <a href="https://api.whatsapp.com/send?text=Start%20earning%2010%25%20daily%20with%20Farm%20Markets%20Ads!%20{{ urlencode(url('/register?ref=' . auth()->user()->referral_code)) }}" target="_blank" class="btn"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                </div>
            </section>
        </div>
    </main>

    <button id="scrollUpBtn"><i class="fas fa-arrow-up"></i></button>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const nightToggle = document.getElementById('nightToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mainContent = document.getElementById('mainContent');
            const menuToggle = document.getElementById('menuToggle');
            const backdrop = document.getElementById('sidebarBackdrop');
            const quickBtn = document.querySelector('.quick-actions-btn');
            const quickDropdown = document.querySelector('.quick-actions-dropdown');
            const scrollBtn = document.getElementById('scrollUpBtn');

            // Night mode
            if (nightToggle) {
                nightToggle.addEventListener('click', () => {
                    document.body.classList.toggle('night-mode');
                    const isNight = document.body.classList.contains('night-mode');
                    nightToggle.innerHTML = isNight ? '<i class="fa-solid fa-sun"></i> Day' : '<i class="fa-solid fa-moon"></i> Night';
                });
            }

            // Sidebar collapse (desktop)
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', () => {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                });
            }

            // Mobile menu
            if (menuToggle && sidebar && backdrop) {
                menuToggle.addEventListener('click', () => {
                    menuToggle.classList.toggle('active');
                    sidebar.classList.toggle('active');
                    backdrop.classList.toggle('active');
                });
                backdrop.addEventListener('click', () => {
                    menuToggle.classList.remove('active');
                    sidebar.classList.remove('active');
                    backdrop.classList.remove('active');
                });
                document.querySelectorAll('.sidebar a').forEach(link => {
                    link.addEventListener('click', () => {
                        if (window.innerWidth <= 992) {
                            menuToggle.classList.remove('active');
                            sidebar.classList.remove('active');
                            backdrop.classList.remove('active');
                        }
                    });
                });
            }

            // Quick actions dropdown
            if (quickBtn && quickDropdown) {
                quickBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    quickDropdown.classList.toggle('active');
                });
                document.addEventListener('click', (e) => {
                    if (!quickBtn.contains(e.target) && !quickDropdown.contains(e.target)) {
                        quickDropdown.classList.remove('active');
                    }
                });
            }

            // Scroll to top
            if (scrollBtn) {
                window.onscroll = () => { scrollBtn.style.display = window.scrollY > 200 ? 'flex' : 'none'; };
                scrollBtn.onclick = () => window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            // Session alerts
            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Success', text: "{{ session('success') }}", timer: 2200, showConfirmButton: false });
            @endif
            @if(session('error'))
                Swal.fire({ icon: 'error', title: 'Error', text: "{{ session('error') }}", timer: 2200, showConfirmButton: false });
            @endif
        });

        function copyReferralLink() {
            const el = document.getElementById('referralLink');
            el.select();
            navigator.clipboard.writeText(el.value).then(() => {
                Swal.fire({ icon: 'success', title: 'Copied!', timer: 1400, showConfirmButton: false });
            }).catch(() => {
                Swal.fire({ icon: 'error', title: 'Failed', timer: 1800 });
            });
        }

        function showQRCode() {
            const div = document.getElementById('qrCode');
            const img = document.getElementById('qrImage');
            const link = document.getElementById('referralLink').value;
            if (div.style.display !== 'none') {
                div.style.display = 'none';
            } else {
                img.src = `https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=${encodeURIComponent(link)}`;
                div.style.display = 'block';
            }
        }
    </script>

    <!-- Tawk.to Chat (unchanged) -->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/69beeb6290b2fa1c403644ff/1jk8sev8f';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
</body>
</html>
