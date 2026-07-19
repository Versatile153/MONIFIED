<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dashboard - EarnFromDigital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary: #f97316;
            --primary-dark: #ea580c;
            --bg: #f9fafb;
            --surface: #ffffff;
            --text: #111827;
            --text-secondary: #6b7280;
            --border: #e5e7eb;
        }

        body.dark {
            --bg: #111827;
            --surface: #1f2937;
            --text: #f3f4f6;
            --text-secondary: #9ca3af;
            --border: #374151;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.5;
        }

        header {
            position: sticky;
            top: 0;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem;
            z-index: 1100;
        }

        .top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo img {
            height: 38px;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
        }

        .hamburger span {
            width: 26px;
            height: 3px;
            background: var(--text);
            border-radius: 2px;
            transition: all 0.3s;
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .user-name {
            font-weight: 600;
            font-size: 1rem;
        }

        .theme-toggle {
            background: none;
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            color: var(--text-secondary);
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100%;
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 5.5rem 1.25rem 2rem;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .sidebar-nav ul {
            list-style: none;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.9rem 1.1rem;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: rgba(249,115,22,0.1);
            color: var(--primary);
        }

        main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            margin-left: 240px;
            transition: margin-left 0.3s;
        }

        .greeting {
            margin-bottom: 2.5rem;
        }

        .greeting h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .greeting p {
            color: var(--text-secondary);
        }

        .balance-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 2rem;
            border-radius: 16px;
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .balance-card .label {
            font-size: 1.05rem;
            opacity: 0.9;
            margin-bottom: 0.75rem;
        }

        .balance-card .amount {
            font-size: 2.8rem;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
        }

        .stat-card .title {
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin-bottom: 0.75rem;
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .referral {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .referral h2 {
            margin-bottom: 1.25rem;
            font-size: 1.4rem;
        }

        .referral-input-group {
            display: flex;
            max-width: 500px;
            margin: 1.25rem auto;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        .referral-input-group input {
            flex: 1;
            padding: 1rem 1.25rem;
            border: none;
            background: transparent;
            font-size: 1rem;
        }

        .referral-input-group button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0 1.5rem;
            font-weight: 600;
            cursor: pointer;
        }

        .referral-input-group button:hover {
            background: var(--primary-dark);
        }

        .share-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1.4rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .share-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .chart-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.75rem;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .chart-header h2 {
            font-size: 1.35rem;
        }

        .filter-btns {
            display: flex;
            gap: 0.5rem;
        }

        .filter-btn {
            padding: 0.5rem 1.1rem;
            border-radius: 999px;
            border: none;
            background: #e5e7eb;
            font-size: 0.9rem;
            cursor: pointer;
        }

        body.dark .filter-btn {
            background: #374151;
            color: #e5e7eb;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--primary);
            color: white;
        }

        /* Mobile adjustments */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            main {
                margin-left: 0;
            }

            .hamburger {
                display: flex;
            }
        }

        .sidebar.active {
            transform: translateX(0);
        }
    </style>
</head>
<body>

<header>
    <div class="top-row">
        <div class="logo">
            <img src="https://i.imgur.com/YOBPUxV.png" alt="EarnFromDigital">
        </div>

        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="user-area">
            <span class="user-name">Hi, Celestine</span>
            <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </div>
</header>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="https://i.imgur.com/YOBPUxV.png" alt="Logo" style="height: 36px;">
    </div>

    <nav class="sidebar-nav">
        <ul>
            <li class="active"><a href="/home"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="/instapadi/profile"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="/deposit"><i class="fas fa-plus-circle"></i> Add Funds</a></li>
            <li><a href="/advertise"><i class="fas fa-store"></i> Product Sale</a></li>
            <li><a href="/wallets"><i class="fas fa-wallet"></i> Wallets</a></li>
            <li><a href="/withdraw"><i class="fas fa-money-bill-transfer"></i> Withdrawal</a></li>
            <li><a href="/user/roi"><i class="fas fa-chart-line"></i> User ROI</a></li>
            <li><a href="/instapadi/tasks"><i class="fas fa-tasks"></i> Daily Tasks</a></li>
            <li><a href="/affiliates"><i class="fas fa-users"></i> Affiliates</a></li>
            <li><a href="/advert/place"><i class="fas fa-ad"></i> Advertise</a></li>
            <li><a href="/announcement"><i class="fas fa-bullhorn"></i> Latest News</a></li>
            <li><a href="/agents"><i class="fas fa-user-tie"></i> Agents</a></li>
            <li>
                <a href="#" onclick="document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>
</aside>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>

        <!-- Main Content -->
        <main class="py-4 container">
            @yield('content')
        </main>

<script>
// Theme toggle
const toggle = document.getElementById('themeToggle');
toggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    toggle.innerHTML = document.body.classList.contains('dark')
        ? '<i class="fas fa-sun"></i>'
        : '<i class="fas fa-moon"></i>';
});

// Mobile menu toggle
const hamburger = document.getElementById('hamburger');
const sidebar = document.getElementById('sidebar');

hamburger.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    hamburger.classList.toggle('open');
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', (e) => {
    if (window.innerWidth <= 992 &&
        !sidebar.contains(e.target) &&
        !hamburger.contains(e.target)) {
        sidebar.classList.remove('active');
        hamburger.classList.remove('open');
    }
});

// Copy referral link
function copyLink() {
    const input = document.getElementById('refLink');
    input.select();
    navigator.clipboard.writeText(input.value);
    Swal.fire({
        icon: 'success',
        title: 'Copied!',
        text: 'Referral link copied to clipboard',
        timer: 1800,
        showConfirmButton: false
    });
}

<style>
    .hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
    .hamburger.open span:nth-child(2) { opacity: 0; }
    .hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(7px, -6px); }
</style>

</body>
</html>