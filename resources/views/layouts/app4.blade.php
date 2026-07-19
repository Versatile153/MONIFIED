<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --primary: #f97316;
            --primary-dark: #ea580c;
            --gradient: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
            --bg-body: #f8fafc;
            --bg-card: rgba(255, 255, 255, 0.82);
            --border: #e2e8f0;
            --text: #0f172a;
            --text-soft: #475569;
            --text-mute: #64748b;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
            --shadow: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-hover: 0 10px 20px rgba(0,0,0,0.12);
            --radius: 14px;
        }

        [data-theme="dark"] {
            --bg-body: #0f172a;
            --bg-card: rgba(30, 41, 59, 0.82);
            --border: #334155;
            --text: #f1f5f9;
            --text-soft: #cbd5e1;
            --text-mute: #94a3b8;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg-body);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
            transition: background 0.4s ease, color 0.4s ease;
        }

        .topbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 68px;
            background: rgba(15,23,42,0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            z-index: 1000;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
        }

        .topbar .logo {
            font-weight: 700;
            font-size: 1.45rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .theme-toggle {
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 0.55rem 1.1rem;
            border-radius: 9999px;
            font-size: 0.92rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .theme-toggle:hover { background: rgba(255,255,255,0.24); }

        .sidebar {
            position: fixed;
            top: 68px; bottom: 0; left: 0;
            width: 280px;
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border-right: 1px solid var(--border);
            padding: 1.5rem 1rem;
            z-index: 900;
            transition: transform 0.4s cubic-bezier(0.4,0,0.2,1);
            overflow-y: auto;
        }

        .sidebar.closed { transform: translateX(-100%); }

        .sidebar .profile {
            text-align: center;
            padding: 1.25rem;
            background: var(--gradient);
            border-radius: var(--radius);
            color: white;
            margin-bottom: 2rem;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.9rem 1.25rem;
            color: var(--text-soft);
            text-decoration: none;
            border-radius: 12px;
            margin: 0.25rem 0;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(249,115,22,0.14);
            color: var(--primary);
        }

        [data-theme="dark"] .sidebar a:hover,
        [data-theme="dark"] .sidebar a.active {
            background: rgba(249,115,22,0.24);
        }

        .sidebar a i { width: 24px; text-align: center; font-size: 1.25rem; }

        .main-content {
            margin-left: 280px;
            padding: 5.5rem 2rem 3rem;
            min-height: 100vh;
            transition: margin-left 0.4s cubic-bezier(0.4,0,0.2,1);
        }

        .container { max-width: 1400px; margin: 0 auto; }

        .dashboard-header {
            margin-bottom: 2.5rem;
        }

        .dashboard-header h1 {
            font-size: 2.25rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.75rem;
        }

        .stat-card {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.6rem;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            background: var(--gradient);
        }

        .stat-info h3 {
            font-size: 0.98rem;
            font-weight: 600;
            color: var(--text-soft);
            margin-bottom: 0.35rem;
        }

        .stat-info p {
            font-size: 2.1rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .users-table-section {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .users-table-section h2 {
            padding: 1.4rem 1.6rem;
            font-size: 1.4rem;
            font-weight: 700;
            border-bottom: 1px solid var(--border);
        }

        .table-scroll-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .users-table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        .users-table th, .users-table td {
            padding: 1.1rem 1.4rem;
            text-align: left;
        }

        .users-table th {
            background: rgba(249,115,22,0.07);
            font-weight: 600;
            color: var(--text-soft);
            font-size: 0.92rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        .users-table td:nth-child(3) {  /* Email column */
            white-space: normal;
            word-break: break-all;
            max-width: 220px;
        }

        tr:hover { background: rgba(249,115,22,0.05); }

        .action-btn {
            padding: 0.55rem 1.1rem;
            border-radius: 10px;
            color: white;
            font-size: 0.92rem;
            border: none;
            cursor: pointer;
            margin-right: 0.6rem;
            transition: all 0.22s ease;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(0,0,0,0.14);
        }

        .suspend-btn { background: #f59e0b; }
        .email-btn   { background: #0ea5e9; }
        .view-btn    { background: #10b981; }

        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            backdrop-filter: blur(6px);
        }

        .modal.active { display: flex; }

        .modal-content {
            background: var(--bg-card);
            backdrop-filter: blur(14px);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            width: 92%;
            max-width: 540px;
            padding: 1.8rem;
            box-shadow: var(--shadow-hover);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.4rem;
            font-size: 1.4rem;
            font-weight: 700;
        }

        .modal-close {
            font-size: 2.1rem;
            cursor: pointer;
            color: var(--text-mute);
            background: none;
            border: none;
        }

        .modal-close:hover { color: var(--primary); }

        input, textarea, select {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: rgba(255,255,255,0.35);
            color: var(--text);
            font-size: 1rem;
            transition: all 0.2s;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(249,115,22,0.2);
        }

        [data-theme="dark"] input,
        [data-theme="dark"] textarea,
        [data-theme="dark"] select {
            background: rgba(0,0,0,0.25);
        }

        textarea { min-height: 110px; resize: vertical; }

        /* ── Improved Search Form ─────────────────────────────────────── */
        .search-container {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            margin-bottom: 2.5rem;
            box-shadow: var(--shadow);
        }

        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
        }

        .search-input-group {
            flex: 1;
            min-width: 240px;
            position: relative;
        }

        .search-input-group input {
            padding-left: 3.2rem;
        }

        .search-input-group i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-mute);
        }

        .search-btn {
            background: var(--gradient);
            color: white;
            padding: 0.8rem 1.6rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.25s;
            white-space: nowrap;
        }

        .search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(249,115,22,0.3);
        }

        .date-group {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .date-group input[type="date"] {
            width: 160px;
        }

        .status-select {
            min-width: 160px;
        }

        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 5rem 1.25rem 2rem; }
        }

        @media (max-width: 768px) {
            .search-form { flex-direction: column; align-items: stretch; }
            .search-btn { width: 100%; justify-content: center; }
        }

        @media (max-width: 640px) {
            .stats-grid { grid-template-columns: 1fr; }
            .topbar { padding: 0 1rem; }
            .dashboard-header h1 { font-size: 1.85rem; }
        }
    </style>
</head>
<body data-theme="light">

    <!-- Top bar -->
    <header class="topbar">
        <div class="logo">Admin Panel</div>
        <div style="display:flex; align-items:center; gap:1.25rem;">
            <button id="themeToggle" class="theme-toggle">
                <i class="fa-solid fa-moon"></i> Dark Mode
            </button>
            <div style="display:flex; align-items:center; gap:0.75rem;">
                <i class="fa-solid fa-user-shield" style="font-size:1.4rem;"></i>
                <span>Admin</span>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="profile">
            <i class="fa-solid fa-user-shield fa-2x" style="margin-bottom:0.75rem;"></i>
            <div style="font-weight:600;">Admin User</div>
        </div>
        <nav>
            <a href="#" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="/admin/users"><i class="fa-solid fa-users"></i> Users</a>
            <a href="/admin/deposits"><i class="fa-solid fa-money-bill-transfer"></i> Deposits</a>
            <a href="/admin/withdrawals"><i class="fa-solid fa-hand-holding-dollar"></i> Withdrawals</a>
            <a href="#//admin/profiles"><i class="fa-solid fa-id-card"></i> Profiles</a>
            <a href="#" onclick="showModal('emailAllModal')"><i class="fa-solid fa-envelope"></i> Email All</a>
            <a href="#"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>

    <!-- Mobile menu button -->
    <button id="mobileMenuBtn" style="position:fixed; top:1.1rem; left:1rem; z-index:1100; background:var(--primary); color:white; border:none; width:48px; height:48px; border-radius:50%; font-size:1.4rem; cursor:pointer; display:none;">
        <i class="fa-solid fa-bars"></i>
    </button>
    <!-- ┌───────────────────────────────┐
         │          MAIN CONTENT         │ ← child pages go here
         └───────────────────────────────┘ -->
    <main class="main-content">
        @yield('content')
    </main>

    <script>
        // Theme toggle
        document.getElementById('themeToggle').addEventListener('click', () => {
            const body = document.body;
            const current = body.getAttribute('data-theme') || 'light';
            const next = current === 'light' ? 'dark' : 'light';
            body.setAttribute('data-theme', next);
            document.getElementById('themeToggle').innerHTML =
                next === 'dark'
                    ? '<i class="fa-solid fa-sun"></i> Light Mode'
                    : '<i class="fa-solid fa-moon"></i> Dark Mode';
        });

        // Mobile sidebar
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('sidebar');
        if (window.innerWidth <= 1024) {
            mobileBtn.style.display = 'block';
        }
        mobileBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
        document.addEventListener('click', e => {
            if (window.innerWidth > 1024) return;
            if (!sidebar.contains(e.target) && !mobileBtn.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });

        // Modal helpers
        function showModal(id) {
            document.getElementById(id).classList.add('active');
        }
        function hideModal(id) {
            document.getElementById(id).classList.remove('active');
        }
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', e => {
                if (e.target === modal) hideModal(modal.id);
            });
        });

        // showEmailModal
        function showEmailModal(userId, name, email) {
            const emailInput = document.getElementById('emailInput');
            const emailUserName = document.getElementById('emailUserName');
            const emailUserEmail = document.getElementById('emailUserEmail');
            const emailModal = document.getElementById('emailModal');

            if (!emailInput || !emailUserName || !emailUserEmail || !emailModal) {
                console.error('Modal elements not found');
                alert('Error: Modal elements not found');
                return;
            }

            emailUserName.textContent = name;
            emailUserEmail.textContent = email;
            emailInput.value = email;
            showModal('emailModal');
            console.log('Email set to:', emailInput.value);
        }

        // Email form submit
        document.getElementById('emailForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    hideModal('emailModal');
                } else {
                    alert(data.message || 'Failed to send email');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred: ' + error.message);
            });
        });
    </script>
</body>
</html>