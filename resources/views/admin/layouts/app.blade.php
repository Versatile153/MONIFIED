<!-- resources/views/admin/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>@yield('title', 'Admin Panel') - {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* ============================================
           ROOT VARIABLES
           ============================================ */
        :root {
            --primary: #07245D;
            --primary-light: #0a3a8a;
            --primary-dark: #051a45;
            --accent: #F6613C;
            --success: #27ae60;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #17a2b8;
            --text-dark: #1a1a2e;
            --text-light: #6b7280;
            --bg-light: #f0f2f6;
            --bg-white: #ffffff;
            --shadow: 0 2px 8px rgba(7,36,93,0.06);
            --radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --font: 'Inter', sans-serif;
            --sidebar-width: 260px;
            --sidebar-collapsed: 70px;
        }

        /* ============================================
           BASE STYLES
           ============================================ */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: var(--font);
            background: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ============================================
           ADMIN WRAPPER
           ============================================ */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ============================================
           SIDEBAR
           ============================================ */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--primary);
            color: #fff;
            padding: 20px 16px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        .admin-sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .admin-sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
        }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }

        .admin-sidebar .brand {
            font-size: 22px;
            font-weight: 800;
            padding: 0 8px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .admin-sidebar .brand span { color: var(--accent); }
        .admin-sidebar .brand i { color: var(--accent); }

        .admin-sidebar .nav-wrapper {
            flex: 1;
            overflow-y: auto;
        }

        .admin-sidebar .nav {
            list-style: none;
        }
        .admin-sidebar .nav-item { margin-bottom: 2px; }
        .admin-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: var(--transition);
            position: relative;
            white-space: nowrap;
        }
        .admin-sidebar .nav-link:hover {
            background: rgba(255,255,255,0.06);
            color: #fff;
        }
        .admin-sidebar .nav-link.active {
            background: rgba(246,97,60,0.15);
            color: var(--accent);
        }
        .admin-sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 24px;
            background: var(--accent);
            border-radius: 0 3px 3px 0;
        }
        .admin-sidebar .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        .admin-sidebar .nav-divider {
            height: 1px;
            background: rgba(255,255,255,0.06);
            margin: 12px 8px;
        }
        .admin-sidebar .nav-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: rgba(255,255,255,0.3);
            padding: 8px 14px;
            font-weight: 600;
        }

        .admin-sidebar .sidebar-footer {
            padding-top: 12px;
            border-top: 1px solid rgba(255,255,255,0.06);
            margin-top: auto;
            flex-shrink: 0;
        }
        .admin-sidebar .sidebar-footer .nav-link {
            color: rgba(255,255,255,0.5);
        }
        .admin-sidebar .sidebar-footer .nav-link:hover {
            color: var(--danger);
            background: rgba(231,76,60,0.1);
        }

        .admin-sidebar .close-sidebar {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #fff;
            cursor: pointer;
            padding: 4px;
            position: absolute;
            right: 12px;
            top: 12px;
            z-index: 10;
        }

        /* ============================================
           SIDEBAR OVERLAY (Mobile)
           ============================================ */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }
        .sidebar-overlay.active {
            display: block;
        }

        /* ============================================
           MAIN CONTENT
           ============================================ */
        .admin-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 20px 28px 28px;
            min-height: 100vh;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            max-width: calc(100% - var(--sidebar-width));
            overflow-x: hidden;
        }

        /* ============================================
           TOP BAR
           ============================================ */
        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(7,36,93,0.06);
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
            background: var(--bg-white);
            padding: 12px 20px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 24px;
        }
        .admin-topbar .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            color: var(--primary);
            cursor: pointer;
            padding: 6px;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            transition: var(--transition);
            align-items: center;
            justify-content: center;
        }
        .mobile-toggle:hover {
            background: rgba(7,36,93,0.06);
        }
        .admin-topbar .breadcrumb {
            font-size: 14px;
            color: var(--text-light);
        }
        .admin-topbar .breadcrumb span { 
            color: var(--primary); 
            font-weight: 600; 
        }
        .admin-topbar .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .admin-topbar .user-menu .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }
        .admin-topbar .user-menu .user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--primary);
            display: none;
        }
        .admin-topbar .user-menu .logout-btn {
            padding: 6px 14px;
            border: none;
            border-radius: 8px;
            background: var(--danger);
            color: #fff;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
            white-space: nowrap;
        }
        .admin-topbar .user-menu .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-1px);
        }

        /* ============================================
           PAGE CONTENT
           ============================================ */
        .page-content {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
            min-height: 400px;
            overflow-x: auto;
            width: 100%;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 1024px) {
            :root {
                --sidebar-width: 240px;
            }
            .admin-content {
                padding: 16px 20px 20px;
                max-width: calc(100% - var(--sidebar-width));
            }
            .page-content {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            :root {
                --sidebar-width: 280px;
            }

            .admin-sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
                padding: 16px;
                border-radius: 0 16px 16px 0;
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .admin-sidebar .close-sidebar {
                display: block;
            }
            .sidebar-overlay.active {
                display: block;
            }

            .admin-content {
                margin-left: 0;
                padding: 12px;
                max-width: 100%;
            }

            .admin-topbar {
                padding: 10px 14px;
                border-radius: 10px;
                flex-wrap: wrap;
            }
            .mobile-toggle {
                display: flex;
            }
            .admin-topbar .user-menu .user-name {
                display: none;
            }

            .page-content {
                padding: 16px;
                border-radius: 10px;
                overflow-x: auto;
            }
        }

        @media (max-width: 480px) {
            :root {
                --sidebar-width: 260px;
            }

            .admin-content {
                padding: 8px;
                max-width: 100%;
            }

            .admin-topbar {
                padding: 8px 12px;
                border-radius: 8px;
                flex-wrap: wrap;
            }
            .admin-topbar .topbar-left {
                flex: 1;
                min-width: 0;
            }
            .admin-topbar .breadcrumb {
                font-size: 12px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .admin-topbar .user-menu {
                gap: 8px;
            }
            .admin-topbar .user-menu .avatar {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }
            .admin-topbar .user-menu .logout-btn {
                font-size: 11px;
                padding: 4px 10px;
            }
            .mobile-toggle {
                width: 30px;
                height: 30px;
                font-size: 16px;
            }

            .page-content {
                padding: 12px;
                border-radius: 8px;
                overflow-x: auto;
            }

            .admin-sidebar {
                width: var(--sidebar-width);
                padding: 12px;
            }
            .admin-sidebar .brand {
                font-size: 18px;
                padding: 0 8px 16px;
            }
            .admin-sidebar .nav-link {
                font-size: 13px;
                padding: 8px 12px;
            }
            .admin-sidebar .nav-link i {
                font-size: 14px;
                width: 18px;
            }
            .admin-sidebar .nav-label {
                font-size: 9px;
                padding: 6px 12px;
            }
        }

        @media (max-width: 360px) {
            .admin-topbar {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }
            .admin-topbar .topbar-left {
                justify-content: space-between;
                width: 100%;
            }
            .admin-topbar .user-menu {
                justify-content: flex-end;
                width: 100%;
            }
            .admin-topbar .user-menu .user-name {
                display: none;
            }

            .page-content {
                padding: 8px;
                overflow-x: auto;
            }
        }

        /* Dark Mode Support */
        [data-theme="dark"] {
            --bg-light: #0a0e1a;
            --bg-white: #141828;
            --text-dark: #e8edf5;
            --text-light: #a0aec0;
            --shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }
        [data-theme="dark"] .admin-sidebar {
            background: #0d1a2e;
        }
        [data-theme="dark"] .admin-topbar {
            background: var(--bg-white);
            border-color: rgba(255,255,255,0.06);
        }
        [data-theme="dark"] .page-content {
            background: var(--bg-white);
        }

        /* Animations */
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .admin-sidebar.open {
            animation: slideIn 0.3s ease forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .sidebar-overlay.active {
            animation: fadeIn 0.3s ease forwards;
        }
    </style>
</head>
<body>

    <div class="admin-wrapper">

        <!-- Sidebar Overlay (Mobile) -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <button class="close-sidebar" onclick="closeSidebar()" aria-label="Close sidebar">
                <i class="fas fa-times"></i>
            </button>

            <div class="brand">
                <i class="fas fa-shield-alt"></i> Monni<span>fied</span>
            </div>

            <div class="nav-wrapper">
                <ul class="nav">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.investments.index') }}" class="nav-link {{ request()->routeIs('admin.investments.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i> Investments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.deposits.index') }}" class="nav-link {{ request()->routeIs('admin.deposits.*') ? 'active' : '' }}">
                            <i class="fas fa-arrow-down"></i> Deposits
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.withdrawals.index') }}" class="nav-link {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}">
                            <i class="fas fa-arrow-up"></i> Withdrawals
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.transactions.index') }}" class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                            <i class="fas fa-exchange-alt"></i> Transactions
                        </a>
                    </li>
                    <!-- In admin/layouts/app.blade.php -->
<li class="nav-item">
    <a href="{{ route('admin.packages.index') }}" class="nav-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
        <i class="fas fa-box"></i> Packages
    </a>
</li>
                    <li class="nav-divider"></li>
                    <li class="nav-label">Management</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.settings.index') }}" class="nav-link">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.admins.index') }}" class="nav-link">
                            <i class="fas fa-user-shield"></i> Admins
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-footer">
                <ul class="nav">
                    <li class="nav-item">
                        <a href="{{ route('admin.profile') }}" class="nav-link">
                            <i class="fas fa-user-circle"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('admin.logout') }}" style="display:inline; width:100%;">
                            @csrf
                            <a href="#" class="nav-link" onclick="event.preventDefault(); this.closest('form').submit();" style="color: rgba(255,255,255,0.5);">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </form>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <!-- Top Bar -->
            <div class="admin-topbar">
                <div class="topbar-left">
                    <button class="mobile-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="breadcrumb">
                        <i class="fas fa-chevron-right" style="font-size:10px; color:var(--text-light);"></i>
                        <span>@yield('title', 'Dashboard')</span>
                    </div>
                </div>
                <div class="user-menu">
                    <span class="user-name">{{ auth('admin')->user()->name ?? 'Admin' }}</span>
                    <div class="avatar">{{ auth('admin')->user()->initials ?? 'A' }}</div>
                    <form method="POST" action="{{ route('admin.logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Page Content -->
            <div class="page-content">
                @yield('content')
            </div>

        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            
            document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
        }

        function closeSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSidebar();
            }
        });

        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            }, 250);
        });

        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.admin-sidebar .nav-link');
            
            navLinks.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768) {
                        if (this.closest('form')) {
                            return;
                        }
                        setTimeout(closeSidebar, 150);
                    }
                });
            });
        });

        console.log('🛡️ Monnified Admin Panel');
        console.log('📱 Fully responsive admin dashboard');
        console.log('🎨 Press Ctrl+B to toggle sidebar');
    </script>

</body>
</html>