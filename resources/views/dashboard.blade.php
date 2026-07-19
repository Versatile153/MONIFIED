<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <meta name="description" content="Monnified Dashboard - Nigeria's Premier Daily Earnings Platform. Track your investments, earnings, and referrals.">
    <meta name="keywords" content="Monnified, dashboard, earnings, investments, Nigeria, daily income, referral">
    <meta name="author" content="Monnified">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#07245D">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta property="og:title" content="Monnified Dashboard - Start Earning Daily">
    <meta property="og:description" content="Track your investments, earnings, and referrals on Monnified. Nigeria's Premier Daily Earnings Platform.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Monnified">
    <meta property="og:locale" content="en_NG">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Monnified Dashboard - Start Earning Daily">
    <meta name="twitter:description" content="Track your investments, earnings, and referrals on Monnified.">

    <link rel="icon" type="image/png" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💰</text></svg>">
    <link rel="apple-touch-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💰</text></svg>">

    <title>Monnified - Dashboard | Start Earning Daily</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* ============================================
           ROOT VARIABLES & BASE STYLES
           ============================================ */
        :root {
            --brand-primary: #07245D;
            --brand-primary-light: #0a3a8a;
            --brand-primary-dark: #051a45;
            --brand-accent: #F6613C;
            --brand-accent-hover: #d94d2a;
            --brand-success: #27ae60;
            --brand-success-light: #d4edda;
            --brand-danger: #e74c3c;
            --brand-danger-light: #f8d7da;
            --brand-warning: #f39c12;
            --brand-warning-light: #fff3cd;
            --brand-info: #17a2b8;
            --brand-info-light: #d1ecf1;
            --text-dark: #1a1a2e;
            --text-light: #6b7280;
            --bg-light: #f0f2f6;
            --bg-white: #ffffff;
            --shadow-sm: 0 2px 8px rgba(7, 36, 93, 0.06);
            --shadow-md: 0 8px 30px rgba(7, 36, 93, 0.08);
            --shadow-lg: 0 15px 50px rgba(7, 36, 93, 0.12);
            --shadow-xl: 0 25px 70px rgba(7, 36, 93, 0.16);
            --radius: 16px;
            --radius-sm: 10px;
            --radius-lg: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --font: 'Inter', sans-serif;
            --gradient-primary: linear-gradient(135deg, #07245D, #0a3a8a);
            --gradient-accent: linear-gradient(135deg, #F6613C, #d94d2a);
            --gradient-success: linear-gradient(135deg, #27ae60, #1a8a4a);
            --gradient-warning: linear-gradient(135deg, #f39c12, #d68910);
            --gradient-info: linear-gradient(135deg, #17a2b8, #0f7a8a);
        }

        /* ============================================
           COMPONENT STYLES
           ============================================ */

        /* --- Badges --- */
        .badge-status {
            display: inline-block;
            padding: 2px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .badge-status.pending { background: var(--brand-warning-light); color: #856404; }
        .badge-status.processing { background: var(--brand-info-light); color: #004085; }
        .badge-status.completed, .badge-status.active { background: var(--brand-success-light); color: var(--brand-success); }
        .badge-status.disbursed { background: var(--brand-success-light); color: var(--brand-success); }
        .badge-status.delayed, .badge-status.failed { background: var(--brand-danger-light); color: var(--brand-danger); }
        .badge-status.claimed { background: var(--brand-success-light); color: var(--brand-success); }

        /* --- Notification Items --- */
        .notification-item {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            margin-bottom: 10px;
            background: var(--bg-white);
            border: 1px solid rgba(7,36,93,0.06);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }
        .notification-item:hover {
            box-shadow: var(--shadow-sm);
            transform: translateX(4px);
        }
        .notification-item.unread {
            border-left: 4px solid var(--brand-accent);
            background: rgba(246,97,60,0.04);
        }
        .notification-item .notif-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }
        .notification-item .notif-title {
            font-weight: 600;
            color: var(--brand-primary);
            font-size: 14px;
        }
        .notification-item .notif-time {
            font-size: 11px;
            color: var(--text-light);
        }
        .notification-item .notif-message {
            font-size: 13px;
            color: var(--text-light);
            margin-top: 4px;
        }
        .notification-item .notif-status {
            font-size: 10px;
            font-weight: 600;
        }
        .notification-item .notif-status.unread { color: var(--brand-accent); }
        .notification-item .notif-status.read { color: var(--brand-success); }

        /* --- History Items --- */
        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(7,36,93,0.05);
            transition: var(--transition);
        }
        .history-item:last-child { border-bottom: none; }
        .history-item:hover { background: rgba(7,36,93,0.02); padding-left: 8px; border-radius: 4px; }
        .history-item .h-left { display: flex; align-items: center; gap: 10px; }
        .history-item .h-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        .history-item .h-icon.deposit { background: var(--brand-success-light); color: var(--brand-success); }
        .history-item .h-icon.withdrawal { background: var(--brand-danger-light); color: var(--brand-danger); }
        .history-item .h-icon.earning { background: var(--brand-info-light); color: var(--brand-info); }
        .history-item .h-icon.referral { background: #e8d5f5; color: #6c2bd9; }
        .history-item .h-info .h-title { font-weight: 600; font-size: 13px; color: var(--brand-primary); }
        .history-item .h-info .h-date { font-size: 11px; color: var(--text-light); }
        .history-item .h-amount { font-weight: 700; font-size: 15px; }
        .history-item .h-amount.credit { color: var(--brand-success); }
        .history-item .h-amount.debit { color: var(--brand-danger); }

        /* --- Payment Source Buttons --- */
        .payment-source-btn {
            flex: 1;
            padding: 8px 12px;
            border: 2px solid #e8ecf1;
            border-radius: 8px;
            background: transparent;
            color: var(--text-light);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
            text-align: center;
            line-height: 1.4;
        }
        .payment-source-btn:hover:not(.active) {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: rgba(7,36,93,0.04);
        }
        .payment-source-btn.active {
            background: var(--brand-primary) !important;
            color: #fff !important;
            border-color: var(--brand-primary) !important;
            box-shadow: 0 4px 15px rgba(7,36,93,0.2);
        }
        .payment-source-btn .balance-amount {
            font-weight: 400;
            opacity: 0.8;
            display: block;
            font-size: 10px;
        }
        .payment-source-btn.active .balance-amount { opacity: 0.9; }

        /* --- Combined Payment Fields --- */
        .combined-payment-fields {
            margin-top: 12px;
            padding: 14px;
            background: var(--bg-light);
            border-radius: 10px;
            border: 2px dashed var(--brand-accent);
        }
        .combined-payment-fields .amount-input-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .combined-payment-fields .amount-input-group .input-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .combined-payment-fields .amount-input-group .input-group label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-light);
        }
        .combined-payment-fields .amount-input-group .input-group .input-wrapper {
            position: relative;
        }
        .combined-payment-fields .amount-input-group .input-group .input-wrapper .currency-symbol {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            font-weight: 700;
            color: var(--text-light);
        }
        .combined-payment-fields .amount-input-group .input-group .input-wrapper input {
            width: 100%;
            padding: 8px 10px 8px 28px;
            border: 2px solid #e8ecf1;
            border-radius: 8px;
            font-size: 14px;
            font-family: var(--font);
            background: var(--bg-white);
            color: var(--text-dark);
            transition: var(--transition);
            outline: none;
        }
        .combined-payment-fields .amount-input-group .input-group .input-wrapper input:focus {
            border-color: var(--brand-accent);
            box-shadow: 0 0 0 3px rgba(246,97,60,0.12);
        }
        .combined-payment-fields .amount-input-group .input-group .balance-hint {
            font-size: 10px;
            color: var(--text-light);
            opacity: 0.7;
        }
        .combined-payment-fields .remaining-display {
            margin-top: 10px;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            padding: 6px;
            border-radius: 6px;
            background: rgba(7,36,93,0.04);
        }
        .combined-payment-fields .remaining-display.fully-funded {
            color: var(--brand-success);
            background: rgba(39,174,96,0.08);
        }
        .combined-payment-fields .remaining-display.needs-funding {
            color: var(--brand-warning);
            background: rgba(243,156,18,0.08);
        }

        /* --- Referral Detail Items --- */
        .referral-detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            border-bottom: 1px solid rgba(7,36,93,0.05);
            font-size: 13px;
            transition: var(--transition);
        }
        .referral-detail-item:last-child { border-bottom: none; }
        .referral-detail-item:hover { background: rgba(7,36,93,0.02); }
        .referral-detail-item .ref-user { display: flex; align-items: center; gap: 8px; }
        .referral-detail-item .ref-status {
            font-size: 10px;
            font-weight: 600;
            padding: 2px 12px;
            border-radius: 20px;
        }
        .referral-detail-item .ref-status.deposited { background: var(--brand-success-light); color: var(--brand-success); }
        .referral-detail-item .ref-status.pending { background: var(--brand-warning-light); color: #856404; }

        /* --- Next Earning Timer --- */
        .next-earning-timer {
            background: rgba(255,255,255,0.1);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            backdrop-filter: blur(4px);
        }
        .next-earning-timer i { font-size: 12px; }
        .next-earning-timer .timer-value { font-weight: 700; color: #fff; }

        /* --- Earning Info --- */
        .next-earning-info {
            font-size: 12px;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
        }
        .next-earning-info .timer {
            font-weight: 700;
            color: var(--brand-accent);
            background: rgba(246,97,60,0.08);
            padding: 1px 10px;
            border-radius: 12px;
        }

        /* ============================================
           DARK THEME
           ============================================ */
        [data-theme="dark"] {
            --bg-light: #0a0e1a;
            --bg-white: #141828;
            --text-dark: #e8edf5;
            --text-light: #a0aec0;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
            --shadow-md: 0 8px 30px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 15px 50px rgba(0, 0, 0, 0.5);
            --shadow-xl: 0 25px 70px rgba(0, 0, 0, 0.6);
        }
        [data-theme="dark"] .sidebar-nav li a:hover,
        [data-theme="dark"] .sidebar-nav li a.active {
            color: var(--brand-accent);
            background: rgba(246,97,60,0.1);
        }
        [data-theme="dark"] .main-header .header-left h1 { color: var(--text-dark); }
        [data-theme="dark"] .stat-card .stat-value { color: var(--text-dark); }
        [data-theme="dark"] .card-title { color: var(--text-dark); }
        [data-theme="dark"] .package-card .package-name { color: var(--text-dark); }
        [data-theme="dark"] .wallet-stat-card .ws-value { color: var(--text-dark); }
        [data-theme="dark"] .team-level-card .level-count { color: var(--text-dark); }
        [data-theme="dark"] .profile-name { color: var(--text-dark); }
        [data-theme="dark"] .profile-stat-item .stat-num { color: var(--text-dark); }
        [data-theme="dark"] .profile-menu-grid .menu-item { background: var(--bg-white); color: var(--text-dark); }
        [data-theme="dark"] .profile-menu-grid .menu-item:hover { color: var(--brand-accent); }
        [data-theme="dark"] .empty-state .empty-title { color: var(--text-dark); }
        [data-theme="dark"] .form-label { color: var(--text-dark); }
        [data-theme="dark"] .form-control { background: #1a2240; border-color: #2a3a5a; color: var(--text-dark); }
        [data-theme="dark"] .form-control:focus { background: #1a2240; }
        [data-theme="dark"] .mobile-brand-header .brand-logo { color: var(--text-dark); }
        [data-theme="dark"] .mobile-brand-header .user-dropdown .user-name { color: var(--text-dark); }
        [data-theme="dark"] .mobile-nav .nav-item.active { color: var(--brand-accent); }
        [data-theme="dark"] .page-overlay .overlay-header { background: var(--bg-white); }
        [data-theme="dark"] .page-overlay .overlay-header h2 { color: var(--text-dark); }
        [data-theme="dark"] .deposit-selector .form-label { color: var(--text-dark); }
        [data-theme="dark"] .deposit-selector .form-control { background: #1a2240; border-color: #2a3a5a; color: var(--text-dark); }
        [data-theme="dark"] .deposit-selector .form-control:focus { background: #1a2240; }
        [data-theme="dark"] .profile-header-card .profile-name { color: var(--text-dark); }
        [data-theme="dark"] .bank-details-card .bank-info .bank-name { color: var(--text-dark); }
        [data-theme="dark"] .withdrawal-summary-modal { background: var(--bg-white); }
        [data-theme="dark"] .withdrawal-summary-modal .modal-title { color: var(--text-dark); }
        [data-theme="dark"] .withdrawal-summary-modal .summary-item .value { color: var(--text-dark); }
        [data-theme="dark"] .task-card { background: var(--bg-white); }
        [data-theme="dark"] .task-card .task-title { color: var(--text-dark); }
        [data-theme="dark"] .notification-item { background: var(--bg-white); }

        /* ============================================
           BASE STYLES
           ============================================ */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: var(--font);
            background: var(--bg-light);
            color: var(--text-dark);
            transition: var(--transition);
            min-height: 100vh;
            overflow-x: hidden;
            opacity: 0;
            animation: fadeBody 0.6s ease 0.3s forwards;
        }
        @keyframes fadeBody { to { opacity: 1; } }

        /* --- Scrollbar --- */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-light); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--brand-primary); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--brand-primary-light); }
        * { scrollbar-width: thin; scrollbar-color: var(--brand-primary) var(--bg-light); }

        /* --- Preloader --- */
        #preloader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: var(--gradient-primary);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            z-index: 99999; transition: opacity 0.8s ease, visibility 0.8s ease;
        }
        #preloader.hidden { opacity: 0; visibility: hidden; }
        .preloader-content { text-align: center; color: #fff; }
        .preloader-logo { font-size: 42px; font-weight: 900; letter-spacing: -1px; margin-bottom: 24px; animation: pulseLogo 1.5s ease-in-out infinite; }
        .preloader-logo span { color: var(--brand-accent); }
        .preloader-spinner { width: 50px; height: 50px; margin: 0 auto 16px; position: relative; animation: rotateSpinner 2s linear infinite; }
        .preloader-spinner .circle {
            position: absolute; width: 100%; height: 100%; border-radius: 50%;
            border: 3px solid transparent; border-top-color: var(--brand-accent);
            animation: spinCircle 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
        }
        .preloader-spinner .circle:nth-child(2) { animation-delay: -0.4s; border-top-color: #fff; }
        .preloader-spinner .circle:nth-child(3) { animation-delay: -0.8s; border-top-color: #4a7bc4; }
        .preloader-text { font-size: 14px; font-weight: 300; opacity: 0.7; letter-spacing: 2px; animation: pulseText 2s ease-in-out infinite; }
        .preloader-progress { width: 160px; height: 3px; background: rgba(255,255,255,0.1); border-radius: 3px; margin: 12px auto 0; overflow: hidden; }
        .preloader-progress .bar { height: 100%; width: 0%; background: var(--gradient-accent); border-radius: 3px; animation: progressBar 1.8s ease-in-out forwards; }

        @keyframes rotateSpinner { to { transform: rotate(360deg); } }
        @keyframes spinCircle { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @keyframes pulseLogo { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @keyframes pulseText { 0%, 100% { opacity: 0.7; } 50% { opacity: 0.3; } }
        @keyframes progressBar { 0% { width: 0%; } 30% { width: 30%; } 60% { width: 65%; } 90% { width: 85%; } 100% { width: 100%; } }

        /* --- Watermark --- */
        .watermark-container {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            pointer-events: none; z-index: 0; overflow: hidden;
        }
        .watermark-text {
            position: absolute; font-size: 100px; font-weight: 900;
            color: var(--brand-primary); opacity: 0.03; letter-spacing: 20px;
            transform: rotate(-15deg); font-family: var(--font); white-space: nowrap;
        }
        .watermark-text:nth-child(1) { top: 10%; right: -50px; }
        .watermark-text:nth-child(2) { bottom: 15%; left: -50px; transform: rotate(12deg); font-size: 70px; }
        .watermark-text:nth-child(3) { top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-5deg); font-size: 140px; opacity: 0.02; }

        /* --- Theme Toggle --- */
        .theme-toggle {
            position: fixed; bottom: 90px; right: 20px; z-index: 1000;
            background: var(--bg-white); border: 2px solid var(--brand-accent);
            border-radius: 50%; width: 48px; height: 48px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 20px; color: var(--brand-accent);
            box-shadow: var(--shadow-md); transition: var(--transition);
        }
        .theme-toggle:hover { transform: scale(1.1) rotate(15deg); box-shadow: var(--shadow-lg); }

        /* --- Sidebar --- */
        .sidebar {
            width: 260px; background: var(--bg-white); border-right: 1px solid rgba(7,36,93,0.06);
            padding: 24px 18px; position: fixed; top: 0; left: 0; height: 100vh;
            overflow-y: auto; z-index: 100; display: flex; flex-direction: column;
            transition: var(--transition);
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 10px; margin-bottom: 32px; padding: 0 8px;
        }
        .sidebar-brand .logo-icon { font-size: 30px; }
        .sidebar-brand .logo { font-size: 24px; font-weight: 900; color: var(--brand-primary); }
        .sidebar-brand .logo span { color: var(--brand-accent); }

        .sidebar-nav { list-style: none; padding: 0; flex: 1; }
        .sidebar-nav li { margin-bottom: 2px; }
        .sidebar-nav li a {
            display: flex; align-items: center; gap: 12px; padding: 10px 14px;
            border-radius: 10px; color: var(--text-light); text-decoration: none;
            font-weight: 500; font-size: 14px; transition: var(--transition); cursor: pointer;
            position: relative;
        }
        .sidebar-nav li a:hover, .sidebar-nav li a.active {
            background: rgba(7,36,93,0.06); color: var(--brand-primary);
        }
        .sidebar-nav li a i { width: 20px; font-size: 16px; text-align: center; }
        .sidebar-nav li a .badge {
            margin-left: auto; background: var(--brand-accent); color: #fff;
            padding: 1px 10px; border-radius: 20px; font-size: 10px; font-weight: 600;
        }
        .sidebar-divider { height: 1px; background: rgba(7,36,93,0.08); margin: 12px 10px; }
        .sidebar-footer { margin-top: auto; padding-top: 12px; border-top: 1px solid rgba(7,36,93,0.08); }
        .sidebar-footer a {
            display: flex; align-items: center; gap: 12px; padding: 10px 14px;
            border-radius: 10px; color: var(--text-light); text-decoration: none;
            font-weight: 500; font-size: 14px; transition: var(--transition); cursor: pointer;
        }
        .sidebar-footer a:hover { background: rgba(231,76,60,0.08); color: var(--brand-danger); }
        .sidebar-footer a i { width: 20px; font-size: 16px; text-align: center; }

        /* --- Main Content --- */
        .main-content {
            margin-left: 260px; flex: 1; padding: 24px 32px 32px;
            min-height: 100vh; position: relative; z-index: 1;
        }
        .main-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 28px; padding-bottom: 16px;
            border-bottom: 1px solid rgba(7,36,93,0.06); flex-wrap: wrap; gap: 12px;
        }
        .main-header .header-left h1 {
            font-size: 22px; font-weight: 700; color: var(--brand-primary);
        }
        .main-header .header-left .subtitle {
            font-size: 13px; color: var(--text-light);
        }

        /* --- Pages --- */
        .page { display: none; animation: fadePage 0.3s ease; }
        .page.active { display: block; }
        @keyframes fadePage { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

        /* --- Wallet Balance Hero --- */
        .wallet-balance-hero {
            background: var(--gradient-primary);
            border-radius: var(--radius);
            padding: 22px 28px;
            color: #fff;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .wallet-balance-hero::after {
            content: '💰';
            position: absolute;
            right: -10px;
            bottom: -20px;
            font-size: 100px;
            opacity: 0.08;
            transform: rotate(-10deg);
        }
        .wallet-balance-hero .hero-left .hero-label {
            font-size: 12px;
            opacity: 0.7;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .wallet-balance-hero .hero-left .hero-amount {
            font-size: 32px;
            font-weight: 900;
            margin: 2px 0;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .wallet-balance-hero .hero-left .hero-amount .toggle-btn {
            background: rgba(255,255,255,0.15);
            border: none;
            color: #fff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .wallet-balance-hero .hero-left .hero-amount .toggle-btn:hover {
            background: rgba(255,255,255,0.25);
        }
        .wallet-balance-hero .hero-left .hero-sub {
            font-size: 13px;
            opacity: 0.6;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .wallet-balance-hero .hero-left .hero-sub .toggle-btn {
            background: rgba(255,255,255,0.1);
            border: none;
            color: #fff;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 10px;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
        }
        .wallet-balance-hero .hero-left .hero-sub .toggle-btn:hover {
            background: rgba(255,255,255,0.2);
        }
        .wallet-balance-hero .hero-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }
        .wallet-balance-hero .hero-actions .hero-btn {
            padding: 8px 18px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        .wallet-balance-hero .hero-actions .hero-btn:hover { transform: translateY(-2px); }
        .wallet-balance-hero .hero-actions .hero-btn.deposit { background: #fff; color: var(--brand-primary); }
        .wallet-balance-hero .hero-actions .hero-btn.withdraw { background: var(--brand-accent); color: #fff; }
        .wallet-balance-hero .hero-actions .hero-btn.invest { background: rgba(255,255,255,0.15); color: #fff; backdrop-filter: blur(4px); }
        .wallet-balance-hero .hero-actions .hero-btn.invest:hover { background: rgba(255,255,255,0.25); }

        /* --- Referral Section --- */
        .referral-section {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 16px 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(7,36,93,0.04);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .referral-section .ref-label {
            font-weight: 600;
            font-size: 13px;
            color: var(--brand-primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .referral-section .ref-label i { color: var(--brand-accent); }
        .referral-section .ref-link {
            font-size: 13px;
            color: var(--brand-primary);
            background: var(--bg-light);
            padding: 6px 14px;
            border-radius: 8px;
            word-break: break-all;
            flex: 1;
            min-width: 120px;
            border: 1px dashed var(--brand-accent);
            font-weight: 500;
        }
        .referral-section .ref-actions { display: flex; gap: 6px; }
        .referral-section .ref-actions .ref-btn {
            padding: 5px 14px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
        }
        .referral-section .ref-actions .ref-btn:hover { transform: translateY(-2px); }
        .referral-section .ref-actions .ref-btn.copy { background: var(--brand-primary); color: #fff; }
        .referral-section .ref-actions .ref-btn.share { background: var(--brand-accent); color: #fff; }

        /* --- Stats Grid --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 18px 20px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid rgba(7,36,93,0.04);
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
        .stat-card .stat-icon {
            font-size: 28px;
            opacity: 0.15;
            position: absolute;
            right: 14px;
            top: 14px;
            color: var(--brand-primary);
        }
        .stat-card .stat-label { font-size: 12px; color: var(--text-light); font-weight: 500; }
        .stat-card .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-primary);
            margin-top: 2px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .stat-card .stat-value .toggle-btn {
            font-size: 14px;
            font-weight: 400;
            color: var(--text-light);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0 4px;
            transition: var(--transition);
            opacity: 0.6;
            font-family: var(--font);
        }
        .stat-card .stat-value .toggle-btn:hover { opacity: 1; }

        /* --- Quick Actions --- */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }
        .quick-actions .action-btn {
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-family: var(--font);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .quick-actions .action-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .quick-actions .action-btn.primary { background: var(--gradient-primary); color: #fff; }
        .quick-actions .action-btn.accent { background: var(--gradient-accent); color: #fff; }
        .quick-actions .action-btn.success { background: var(--gradient-success); color: #fff; }
        .quick-actions .action-btn.info { background: var(--gradient-info); color: #fff; }
        .quick-actions .action-btn.warning { background: var(--gradient-warning); color: #fff; }
        .quick-actions .action-btn.outline {
            background: var(--bg-white); color: var(--brand-primary);
            border: 2px solid var(--brand-primary);
        }

        /* --- Cards --- */
        .card {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(7,36,93,0.04);
            transition: var(--transition);
        }
        .card:hover { box-shadow: var(--shadow-md); }
        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--brand-primary);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        .card-title .badge-count {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-light);
            background: var(--bg-light);
            padding: 2px 12px;
            border-radius: 20px;
        }

        /* --- Transaction Items --- */
        .transaction-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(7,36,93,0.05);
            transition: var(--transition);
        }
        .transaction-item:last-child { border-bottom: none; }
        .transaction-item:hover { background: rgba(7,36,93,0.02); padding-left: 4px; border-radius: 4px; }
        .transaction-item .tx-left { display: flex; align-items: center; gap: 10px; }
        .transaction-item .tx-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        .transaction-item .tx-icon.credit { background: var(--brand-success-light); color: var(--brand-success); }
        .transaction-item .tx-icon.debit { background: var(--brand-danger-light); color: var(--brand-danger); }
        .transaction-item .tx-icon.info { background: var(--brand-info-light); color: var(--brand-info); }
        .transaction-item .tx-info .tx-title { font-weight: 600; font-size: 13px; color: var(--brand-primary); }
        .transaction-item .tx-info .tx-date { font-size: 11px; color: var(--text-light); }
        .transaction-item .tx-amount { font-weight: 700; font-size: 14px; }
        .transaction-item .tx-amount.credit { color: var(--brand-success); }
        .transaction-item .tx-amount.debit { color: var(--brand-danger); }

        /* --- Task Cards --- */
        .task-card {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(7,36,93,0.06);
            transition: var(--transition);
        }
        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }
        .task-card .task-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }
        .task-card .task-icon { font-size: 32px; }
        .task-card .task-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--brand-primary);
        }
        .task-card .task-desc {
            font-size: 12px;
            color: var(--text-light);
        }
        .task-card .task-progress { margin: 10px 0; }
        .task-card .task-progress .progress-labels {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-light);
            margin-bottom: 4px;
        }
        .task-card .task-progress .progress-bar {
            width: 100%;
            height: 8px;
            background: var(--bg-light);
            border-radius: 8px;
            overflow: hidden;
        }
        .task-card .task-progress .progress-bar .fill {
            height: 100%;
            border-radius: 8px;
            transition: width 0.5s ease;
        }
        .task-card .task-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }
        .task-card .task-footer .reward {
            font-size: 20px;
            font-weight: 800;
            color: var(--brand-accent);
        }
        .task-card .task-footer .status {
            font-size: 12px;
            font-weight: 600;
        }
        .task-card .task-footer .status.completed { color: var(--brand-accent); }
        .task-card .task-footer .status.claimed { color: var(--brand-success); }
        .task-card .task-footer .status.pending { color: var(--text-light); }
        .task-card .btn-claim {
            width: 100%;
            margin-top: 12px;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: var(--gradient-accent);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
        }
        .task-card .btn-claim:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(246,97,60,0.3);
        }
        .task-card .btn-claim:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }
        .task-card .claimed-badge {
            margin-top: 12px;
            padding: 8px;
            background: rgba(39,174,96,0.08);
            border-radius: 8px;
            text-align: center;
            font-size: 12px;
            color: var(--brand-success);
        }

        /* --- Packages Grid --- */
        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        .package-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: 24px 22px 22px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            border: 1px solid rgba(7,36,93,0.06);
            position: relative;
            overflow: hidden;
        }
        .package-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-accent);
            opacity: 0;
            transition: var(--transition);
        }
        .package-card:hover::before { opacity: 1; }
        .package-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
            border-color: var(--brand-accent);
        }
        .package-card .package-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: var(--gradient-accent);
            color: #fff;
            padding: 4px 14px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .package-card .package-badge.elite { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
        .package-card .package-badge.premium { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .package-card .package-badge.limited { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        .package-card .package-badge.popular { background: linear-gradient(135deg, #0ea5e9, #2563eb); }
        .package-card .package-name {
            font-size: 20px;
            font-weight: 800;
            color: var(--brand-primary);
            margin-bottom: 2px;
        }
        .package-card .package-sub {
            font-size: 12px;
            color: var(--text-light);
            margin-bottom: 8px;
        }
        .package-card .package-price {
            font-size: 32px;
            font-weight: 900;
            color: var(--brand-accent);
            margin: 6px 0 10px;
        }
        .package-card .package-price small {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-light);
        }
        .package-card .package-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin: 14px 0 16px;
        }
        .package-card .package-details .detail {
            background: var(--bg-light);
            padding: 8px 10px;
            border-radius: var(--radius-sm);
            text-align: center;
        }
        .package-card .package-details .detail .label {
            font-size: 10px;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .package-card .package-details .detail .value {
            font-size: 14px;
            font-weight: 700;
            color: var(--brand-primary);
            margin-top: 1px;
        }
        .package-card .package-features {
            list-style: none;
            padding: 0;
            margin: 10px 0 14px;
        }
        .package-card .package-features li {
            font-size: 12px;
            color: var(--text-light);
            padding: 3px 0;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .package-card .package-features li i { color: var(--brand-success); font-size: 12px; }
        .package-card .btn-buy {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: var(--radius-sm);
            background: var(--gradient-primary);
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .package-card .btn-buy:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(7,36,93,0.3);
        }
        .package-card .btn-buy:active { transform: scale(0.97); }
        .package-card .btn-buy:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }
        .package-card .btn-buy .spinner { display: none; animation: spin 0.8s linear infinite; }
        .package-card .btn-buy.loading .spinner { display: inline-block; }
        .package-card .btn-buy.loading .btn-text { display: none; }
        .package-card .purchase-limit {
            margin-top: 10px;
            padding: 6px 12px;
            background: rgba(246,97,60,0.08);
            border-radius: 8px;
            text-align: center;
            font-size: 12px;
            color: var(--text-light);
        }
        .package-card .purchase-limit .remaining {
            font-weight: 700;
            color: var(--brand-accent);
        }
        .package-card .payment-options { margin: 10px 0; }
        .package-card .payment-options .label {
            font-size: 12px;
            color: var(--text-light);
            display: block;
            margin-bottom: 4px;
            font-weight: 500;
        }
        .package-card .payment-options .sources { display: flex; gap: 8px; }

        /* --- Deposit Selector --- */
        .deposit-selector {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 28px 24px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(7,36,93,0.04);
            max-width: 560px;
            margin: 0 auto;
            transition: var(--transition);
        }
        .deposit-selector:hover { box-shadow: var(--shadow-md); }
        .deposit-selector .form-group { margin-bottom: 18px; }
        .deposit-selector .form-label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: var(--brand-primary);
            margin-bottom: 6px;
        }
        .deposit-selector .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e8ecf1;
            border-radius: 10px;
            font-size: 14px;
            font-family: var(--font);
            transition: var(--transition);
            background: var(--bg-light);
            color: var(--text-dark);
            outline: none;
            appearance: auto;
        }
        .deposit-selector .form-control:focus {
            border-color: var(--brand-accent);
            box-shadow: 0 0 0 4px rgba(246,97,60,0.12);
            background: var(--bg-white);
        }
        .deposit-selector .form-control option { padding: 8px; }
        .deposit-selector .form-hint {
            font-size: 11px;
            color: var(--text-light);
            margin-top: 4px;
        }
        .deposit-selector .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--gradient-accent);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            font-family: var(--font);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .deposit-selector .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(246,97,60,0.35);
        }
        .deposit-selector .btn-submit .spinner { display: none; animation: spin 0.8s linear infinite; }
        .deposit-selector .btn-submit.loading .spinner { display: inline-block; }
        .deposit-selector .btn-submit.loading .btn-text { display: none; }
        .deposit-selector .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .method-select-wrapper { position: relative; }
        .method-select-wrapper .method-icon-prefix {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            pointer-events: none;
            opacity: 0.6;
        }
        .method-select-wrapper .form-control { padding-left: 44px; }

        /* --- Wallet Stats Grid --- */
        .wallet-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        .wallet-stat-card {
            background: var(--bg-white);
            border-radius: var(--radius-sm);
            padding: 16px 18px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(7,36,93,0.04);
            text-align: center;
            transition: var(--transition);
        }
        .wallet-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        .wallet-stat-card .ws-icon { font-size: 24px; margin-bottom: 2px; opacity: 0.7; }
        .wallet-stat-card .ws-value {
            font-size: 20px;
            font-weight: 800;
            color: var(--brand-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .wallet-stat-card .ws-value .toggle-btn {
            font-size: 12px;
            font-weight: 400;
            color: var(--text-light);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0 4px;
            transition: var(--transition);
            opacity: 0.5;
            font-family: var(--font);
        }
        .wallet-stat-card .ws-value .toggle-btn:hover { opacity: 1; }
        .wallet-stat-card .ws-label { font-size: 11px; color: var(--text-light); margin-top: 1px; }

        /* --- Team Page --- */
        .team-page-wrapper { max-width: 900px; margin: 0 auto; }
        .team-hero {
            background: var(--gradient-primary);
            border-radius: var(--radius);
            padding: 24px 28px;
            color: #fff;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .team-hero::after {
            content: '👥';
            position: absolute;
            right: -10px;
            bottom: -20px;
            font-size: 100px;
            opacity: 0.08;
            transform: rotate(-10deg);
        }
        .team-hero .hero-left .hero-label {
            font-size: 12px;
            opacity: 0.7;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .team-hero .hero-left .hero-amount {
            font-size: 32px;
            font-weight: 900;
            margin: 2px 0;
        }
        .team-hero .hero-left .hero-sub { font-size: 13px; opacity: 0.6; }
        .team-hero .hero-right {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }
        .team-hero .hero-right .hero-stat {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(4px);
            padding: 8px 16px;
            border-radius: 10px;
            text-align: center;
            min-width: 70px;
        }
        .team-hero .hero-right .hero-stat .num { font-size: 20px; font-weight: 800; }
        .team-hero .hero-right .hero-stat .lbl { font-size: 10px; opacity: 0.7; text-transform: uppercase; letter-spacing: 0.5px; }

        /* --- Team Level Cards --- */
        .team-level-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        .team-level-card {
            background: var(--bg-white);
            border-radius: var(--radius-sm);
            padding: 18px 16px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(7,36,93,0.04);
            transition: var(--transition);
        }
        .team-level-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }
        .team-level-card .level-badge {
            display: inline-block;
            padding: 2px 14px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .team-level-card .level-badge.l1 { background: var(--brand-success-light); color: var(--brand-success); }
        .team-level-card .level-badge.l2 { background: var(--brand-warning-light); color: #856404; }
        .team-level-card .level-badge.l3 { background: var(--brand-danger-light); color: var(--brand-danger); }
        .team-level-card .level-count { font-size: 28px; font-weight: 900; color: var(--brand-primary); }
        .team-level-card .level-label { font-size: 11px; color: var(--text-light); }
        .team-level-card .level-commission { font-size: 12px; font-weight: 700; color: var(--brand-accent); margin-top: 4px; }
        .team-level-card .level-description {
            font-size: 11px;
            color: var(--text-light);
            margin-top: 6px;
            line-height: 1.4;
            border-top: 1px solid rgba(7,36,93,0.06);
            padding-top: 6px;
        }

        /* --- Team Referral Link Box --- */
        .team-referral-link-box {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 18px 22px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(7,36,93,0.04);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .team-referral-link-box .link-label { font-size: 12px; font-weight: 600; color: var(--brand-primary); }
        .team-referral-link-box .link-value {
            font-size: 13px;
            color: var(--brand-primary);
            background: var(--bg-light);
            padding: 6px 14px;
            border-radius: 8px;
            word-break: break-all;
            border: 1px dashed var(--brand-accent);
            font-weight: 500;
            margin-top: 4px;
        }
        .team-referral-link-box .link-actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .team-referral-link-box .link-actions .link-btn {
            padding: 6px 16px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
        }
        .team-referral-link-box .link-actions .link-btn:hover { transform: translateY(-2px); }
        .team-referral-link-box .link-actions .link-btn.copy { background: var(--brand-primary); color: #fff; }
        .team-referral-link-box .link-actions .link-btn.share { background: var(--brand-accent); color: #fff; }

        /* --- Withdraw Page --- */
        .withdraw-wrapper { max-width: 600px; margin: 0 auto; }

        .bank-details-card {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 20px 24px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(7,36,93,0.04);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .bank-details-card .bank-info { display: flex; flex-direction: column; gap: 2px; }
        .bank-details-card .bank-info .bank-label {
            font-size: 11px;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .bank-details-card .bank-info .bank-name { font-size: 16px; font-weight: 700; color: var(--brand-primary); }
        .bank-details-card .bank-info .bank-account { font-size: 14px; color: var(--text-light); }
        .bank-details-card .bank-status { font-size: 12px; font-weight: 600; }
        .bank-details-card .bank-status.has-bank { color: var(--brand-success); }
        .bank-details-card .bank-status.no-bank { color: var(--brand-warning); }
        .bank-details-card .btn-add-bank {
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            background: var(--brand-accent);
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
        }
        .bank-details-card .btn-add-bank:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(246,97,60,0.3);
        }

        /* --- Withdrawal Summary Modal --- */
        .withdrawal-summary-modal {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: 32px 28px 28px;
            max-width: 480px;
            margin: 0 auto;
            box-shadow: var(--shadow-xl);
            border: 1px solid rgba(7,36,93,0.06);
        }
        .withdrawal-summary-modal .modal-icon { text-align: center; font-size: 64px; margin-bottom: 8px; }
        .withdrawal-summary-modal .modal-title {
            text-align: center;
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-primary);
            margin-bottom: 4px;
        }
        .withdrawal-summary-modal .modal-subtitle {
            text-align: center;
            font-size: 13px;
            color: var(--text-light);
            margin-bottom: 20px;
        }
        .withdrawal-summary-modal .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(7,36,93,0.06);
        }
        .withdrawal-summary-modal .summary-item:last-child {
            border-bottom: none;
            border-top: 2px solid var(--brand-accent);
            padding-top: 14px;
            margin-top: 4px;
            font-weight: 700;
        }
        .withdrawal-summary-modal .summary-item .label { font-size: 13px; color: var(--text-light); }
        .withdrawal-summary-modal .summary-item .value { font-size: 14px; font-weight: 600; color: var(--brand-primary); }
        .withdrawal-summary-modal .summary-item .value.charge { color: var(--brand-warning); }
        .withdrawal-summary-modal .summary-item .value.net { color: var(--brand-success); font-size: 18px; }
        .withdrawal-summary-modal .summary-item .value.amount { color: var(--brand-primary); }
        .withdrawal-summary-modal .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .withdrawal-summary-modal .modal-actions .btn-confirm {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: var(--gradient-accent);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            font-family: var(--font);
            cursor: pointer;
            transition: var(--transition);
        }
        .withdrawal-summary-modal .modal-actions .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(246,97,60,0.35);
        }
        .withdrawal-summary-modal .modal-actions .btn-cancel {
            flex: 1;
            padding: 12px;
            border: 2px solid #e8ecf1;
            border-radius: 10px;
            background: transparent;
            color: var(--text-light);
            font-weight: 600;
            font-size: 14px;
            font-family: var(--font);
            cursor: pointer;
            transition: var(--transition);
        }
        .withdrawal-summary-modal .modal-actions .btn-cancel:hover {
            border-color: var(--brand-danger);
            color: var(--brand-danger);
        }

        /* --- Profile Page --- */
        .profile-page-wrapper { max-width: 720px; margin: 0 auto; }
        .profile-header-card {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 32px 24px 24px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(7,36,93,0.04);
            text-align: center;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        .profile-header-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: var(--gradient-primary);
            opacity: 0.08;
        }
        .profile-header-card .profile-avatar {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 700;
            margin: 0 auto 12px;
            border: 4px solid var(--bg-white);
            box-shadow: 0 4px 20px rgba(7,36,93,0.15);
            position: relative;
            z-index: 1;
        }
        .profile-header-card .profile-name { font-size: 22px; font-weight: 800; color: var(--brand-primary); margin-bottom: 2px; }
        .profile-header-card .profile-email { color: var(--text-light); font-size: 14px; }
        .profile-header-card .profile-meta {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-top: 12px;
            flex-wrap: wrap;
        }
        .profile-header-card .profile-meta span { font-size: 13px; color: var(--text-light); }
        .profile-header-card .profile-meta span strong { color: var(--brand-primary); font-weight: 700; }

        .profile-stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        .profile-stat-item {
            background: var(--bg-white);
            border-radius: var(--radius-sm);
            padding: 14px 12px;
            text-align: center;
            border: 1px solid rgba(7,36,93,0.04);
            box-shadow: var(--shadow-sm);
        }
        .profile-stat-item .stat-num {
            font-size: 20px;
            font-weight: 800;
            color: var(--brand-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .profile-stat-item .stat-num .toggle-btn {
            font-size: 12px;
            font-weight: 400;
            color: var(--text-light);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0 4px;
            transition: var(--transition);
            opacity: 0.5;
            font-family: var(--font);
        }
        .profile-stat-item .stat-num .toggle-btn:hover { opacity: 1; }
        .profile-stat-item .stat-label { font-size: 11px; color: var(--text-light); margin-top: 2px; }

        .profile-menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .profile-menu-grid .menu-item {
            background: var(--bg-white);
            border-radius: var(--radius-sm);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            font-size: 13px;
            transition: var(--transition);
            border: 1px solid rgba(7,36,93,0.04);
            cursor: pointer;
            box-shadow: var(--shadow-sm);
        }
        .profile-menu-grid .menu-item:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--brand-accent);
            color: var(--brand-primary);
        }
        .profile-menu-grid .menu-item i {
            font-size: 18px;
            color: var(--brand-accent);
            width: 24px;
            text-align: center;
        }
        .profile-menu-grid .menu-item .arrow {
            margin-left: auto;
            color: var(--text-light);
            font-size: 12px;
        }
        .profile-menu-grid .menu-item.logout-item { color: var(--brand-danger); }
        .profile-menu-grid .menu-item.logout-item i { color: var(--brand-danger); }
        .profile-menu-grid .menu-item .badge {
            background: var(--brand-accent);
            color: #fff;
            padding: 0 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            margin-left: auto;
        }

        /* --- Empty State --- */
        .empty-state { text-align: center; padding: 30px 16px; }
        .empty-state .empty-icon { font-size: 48px; margin-bottom: 8px; opacity: 0.3; }
        .empty-state .empty-title { font-size: 16px; font-weight: 700; color: var(--brand-primary); }
        .empty-state .empty-text { color: var(--text-light); font-size: 13px; margin-top: 2px; }

        /* --- Forms --- */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-weight: 600; font-size: 13px; color: var(--brand-primary); margin-bottom: 4px; }
        .form-control {
            width: 100%; padding: 12px 16px; border: 2px solid #e8ecf1;
            border-radius: 10px; font-size: 14px; font-family: var(--font);
            transition: var(--transition); background: var(--bg-light); color: var(--text-dark);
            outline: none;
        }
        .form-control:focus {
            border-color: var(--brand-accent); box-shadow: 0 0 0 4px rgba(246,97,60,0.12);
            background: var(--bg-white);
        }
        .form-control::placeholder { color: #aab8c8; font-weight: 300; }
        .form-hint { font-size: 11px; color: var(--text-light); margin-top: 3px; }
        .form-divider {
            display: flex; align-items: center; gap: 14px;
            color: var(--text-light); font-size: 12px; margin: 16px 0;
        }
        .form-divider::before, .form-divider::after {
            content: ''; flex: 1; height: 1px; background: #e8ecf1;
        }
        .btn-submit {
            width: 100%; padding: 14px; background: var(--gradient-accent);
            color: #fff; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 700; font-family: var(--font);
            cursor: pointer; transition: var(--transition);
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(246,97,60,0.35); }
        .btn-submit .spinner { display: none; animation: spin 0.8s linear infinite; }
        .btn-submit.loading .spinner { display: inline-block; }
        .btn-submit.loading .btn-text { display: none; }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        /* --- Overlays --- */
        .page-overlay {
            display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5); z-index: 2000; overflow-y: auto;
            animation: fadeOverlay 0.3s ease;
            backdrop-filter: blur(4px);
        }
        .page-overlay.active { display: block; }
        .page-overlay .overlay-header {
            background: var(--bg-white); padding: 16px 24px;
            border-bottom: 1px solid rgba(7,36,93,0.06);
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 10;
        }
        .page-overlay .overlay-header h2 { font-size: 18px; font-weight: 700; color: var(--brand-primary); }
        .page-overlay .overlay-header .close-btn {
            font-size: 26px; cursor: pointer; color: var(--text-light);
            transition: var(--transition); background: none; border: none; padding: 4px 8px;
        }
        .page-overlay .overlay-header .close-btn:hover { color: var(--brand-danger); transform: rotate(90deg); }
        .page-overlay .overlay-body { padding: 24px; max-width: 560px; margin: 0 auto; }
        @keyframes fadeOverlay { from { opacity: 0; } to { opacity: 1; } }

        /* --- Mobile Navigation --- */
        .mobile-nav {
            display: none; position: fixed; bottom: 0; left: 0; right: 0;
            background: var(--bg-white); border-top: 1px solid rgba(7,36,93,0.06);
            padding: 8px 0 12px; z-index: 999; box-shadow: 0 -4px 20px rgba(0,0,0,0.04);
        }
        .mobile-nav .nav-items {
            display: flex; justify-content: space-around; align-items: center;
            max-width: 500px; margin: 0 auto;
        }
        .mobile-nav .nav-item {
            display: flex; flex-direction: column; align-items: center; gap: 2px;
            padding: 2px 6px; border: none; background: none;
            color: var(--text-light); font-family: var(--font); font-size: 10px;
            cursor: pointer; transition: var(--transition); position: relative;
            min-width: 38px;
        }
        .mobile-nav .nav-item i { font-size: 20px; transition: var(--transition); }
        .mobile-nav .nav-item.active { color: var(--brand-primary); }
        .mobile-nav .nav-item.active i { transform: scale(1.1); }
        .mobile-nav .nav-item.logout-item { color: var(--brand-danger); }
        .mobile-nav .nav-item .nav-badge {
            position: absolute; top: -4px; right: -4px;
            background: var(--brand-danger); color: #fff;
            font-size: 8px; padding: 1px 5px; border-radius: 10px; font-weight: 700;
        }

        .mobile-brand-header {
            display: none; align-items: center; justify-content: space-between;
            padding: 10px 16px; background: var(--bg-white);
            border-bottom: 1px solid rgba(7,36,93,0.06);
            position: sticky; top: 0; z-index: 50;
        }
        .mobile-brand-header .brand-logo {
            font-size: 20px; font-weight: 800; color: var(--brand-primary);
        }
        .mobile-brand-header .brand-logo span { color: var(--brand-accent); }
        .mobile-brand-header .brand-logo .logo-icon { font-size: 22px; margin-right: 4px; }
        .mobile-brand-header .user-dropdown {
            display: flex; align-items: center; gap: 8px; cursor: pointer;
        }
        .mobile-brand-header .user-dropdown .avatar-sm {
            width: 32px; height: 32px; border-radius: 50%;
            background: var(--gradient-primary); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 12px;
        }
        .mobile-brand-header .user-dropdown .user-name {
            font-size: 12px; font-weight: 600; color: var(--brand-primary);
        }

        /* --- Investment Status Badge --- */
        .investment-status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .investment-status-badge.active { background: var(--brand-success-light); color: var(--brand-success); }
        .investment-status-badge.completed { background: #e2e8f0; color: #4b5565; }
        .investment-status-badge.pending { background: var(--brand-warning-light); color: #856404; }
        .investment-status-badge.expired { background: var(--brand-danger-light); color: var(--brand-danger); }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 991px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 14px 14px 85px; }
            .mobile-nav { display: block; }
            .mobile-brand-header { display: flex !important; }
            .theme-toggle { bottom: 75px; right: 12px; width: 40px; height: 40px; font-size: 17px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
            .stat-card { padding: 12px 14px; }
            .stat-card .stat-value { font-size: 18px; }
            .wallet-stats-grid { grid-template-columns: repeat(2, 1fr); }
            .team-level-cards { grid-template-columns: repeat(2, 1fr); }
            .packages-grid { grid-template-columns: 1fr; gap: 12px; }
            .main-header { flex-direction: column; align-items: flex-start; gap: 8px; }
            .main-header .header-left h1 { font-size: 18px; }
            .quick-actions { grid-template-columns: 1fr 1fr; }
            .quick-actions .action-btn { font-size: 12px; padding: 10px; }
            .grid-2 { grid-template-columns: 1fr; }
            .watermark-text { font-size: 50px; }
            .watermark-text:nth-child(3) { font-size: 70px; }
            .deposit-selector { padding: 16px; margin: 0 4px; }
            .profile-menu-grid { grid-template-columns: 1fr 1fr; }
            .profile-stats-row { grid-template-columns: repeat(3, 1fr); }
            .wallet-balance-hero { padding: 18px 20px; }
            .wallet-balance-hero .hero-left .hero-amount { font-size: 26px; }
            .team-hero { padding: 18px 20px; }
            .team-hero .hero-left .hero-amount { font-size: 26px; }
            .team-referral-link-box { flex-direction: column; align-items: stretch; }
            .team-referral-link-box .link-actions { justify-content: flex-start; }
            .referral-section { flex-direction: column; align-items: stretch; }
            .referral-section .ref-actions { justify-content: flex-start; }
            .bank-details-card { flex-direction: column; align-items: stretch; text-align: center; }
            .withdrawal-summary-modal { padding: 24px 18px; }
        }

        @media (max-width: 768px) {
            .wallet-stats-grid { grid-template-columns: repeat(2, 1fr); }
            .team-level-cards { grid-template-columns: repeat(2, 1fr); }
            .profile-menu-grid { grid-template-columns: 1fr; }
            .profile-stats-row { grid-template-columns: repeat(3, 1fr); }
            .wallet-balance-hero { flex-direction: column; align-items: stretch; text-align: center; }
            .wallet-balance-hero .hero-actions { justify-content: center; }
            .team-hero { flex-direction: column; align-items: stretch; text-align: center; }
            .team-hero .hero-right { justify-content: center; }
            .team-referral-link-box .link-actions { justify-content: center; }
            .referral-section { text-align: center; }
            .referral-section .ref-actions { justify-content: center; }
            .bank-details-card .bank-status { text-align: center; }
            .withdrawal-summary-modal .modal-actions { flex-direction: column; }
        }

        @media (max-width: 480px) {
            .main-content { padding: 10px 10px 80px; }
            .wallet-stats-grid { grid-template-columns: 1fr 1fr !important; gap: 8px !important; }
            .profile-stats-row { grid-template-columns: 1fr 1fr !important; gap: 8px !important; }
            .team-level-cards { grid-template-columns: 1fr 1fr !important; gap: 8px !important; }
            .stats-grid { grid-template-columns: 1fr 1fr !important; gap: 8px !important; }
            .stat-card { padding: 10px 12px; }
            .stat-card .stat-value { font-size: 16px; }
            .stat-card .stat-label { font-size: 10px; }
            .stat-card .stat-icon { font-size: 22px; }
            .wallet-stat-card { padding: 12px 10px; }
            .wallet-stat-card .ws-value { font-size: 17px; }
            .team-level-card { padding: 14px 12px; }
            .team-level-card .level-count { font-size: 22px; }
            .team-level-card .level-description { font-size: 10px; }
            .package-card { padding: 16px; }
            .package-card .package-price { font-size: 22px; }
            .mobile-nav .nav-item { font-size: 9px; min-width: 30px; }
            .mobile-nav .nav-item i { font-size: 17px; }
            .page-overlay .overlay-body { padding: 16px; }
            .main-header .header-left h1 { font-size: 16px; }
            .main-header .header-left .subtitle { font-size: 12px; }
            .theme-toggle { bottom: 68px; right: 10px; width: 36px; height: 36px; font-size: 15px; }
            .mobile-brand-header .brand-logo { font-size: 17px; }
            .mobile-brand-header .user-dropdown .avatar-sm { width: 28px; height: 28px; font-size: 10px; }
            .mobile-brand-header .user-dropdown .user-name { font-size: 11px; }
            .deposit-selector { padding: 12px; }
            .profile-header-card { padding: 24px 16px; }
            .profile-header-card .profile-avatar { width: 72px; height: 72px; font-size: 26px; }
            .profile-header-card .profile-name { font-size: 18px; }
            .profile-menu-grid { grid-template-columns: 1fr !important; }
            .wallet-balance-hero { padding: 14px 14px; }
            .wallet-balance-hero .hero-left .hero-amount { font-size: 22px; }
            .wallet-balance-hero .hero-actions .hero-btn { font-size: 11px; padding: 6px 12px; }
            .team-hero { padding: 14px 14px; }
            .team-hero .hero-left .hero-amount { font-size: 22px; }
            .team-hero .hero-right .hero-stat .num { font-size: 16px; }
            .team-referral-link-box { padding: 14px 16px; }
            .team-referral-link-box .link-value { font-size: 12px; }
            .referral-section { padding: 12px 14px; }
            .referral-section .ref-link { font-size: 12px; }
            .bank-details-card { padding: 14px 16px; }
            .bank-details-card .bank-info .bank-name { font-size: 14px; }
            .withdrawal-summary-modal { padding: 18px 14px; }
            .withdrawal-summary-modal .modal-title { font-size: 18px; }
            .task-card { padding: 16px; }
            .task-card .task-title { font-size: 14px; }
        }

        @media (max-width: 360px) {
            .stats-grid { grid-template-columns: 1fr !important; }
            .wallet-stats-grid { grid-template-columns: 1fr 1fr !important; }
            .profile-stats-row { grid-template-columns: 1fr 1fr !important; }
            .team-level-cards { grid-template-columns: 1fr 1fr !important; }
            .quick-actions { grid-template-columns: 1fr; }
            .mobile-nav .nav-item { font-size: 8px; min-width: 26px; }
            .mobile-nav .nav-item i { font-size: 15px; }
        }
    </style>
</head>
<body>

    <!-- ==========================================
    PRELOADER
    ========================================== -->
    <div id="preloader">
        <div class="preloader-content">
            <div class="preloader-logo">Monni<span>fied</span></div>
            <div class="preloader-spinner">
                <div class="circle"></div><div class="circle"></div><div class="circle"></div>
            </div>
            <div class="preloader-text">Loading...</div>
            <div class="preloader-progress"><div class="bar"></div></div>
        </div>
    </div>

    <!-- ==========================================
    WATERMARK
    ========================================== -->
    <div class="watermark-container">
        <div class="watermark-text">MONNIFIED</div>
        <div class="watermark-text">EARN</div>
        <div class="watermark-text">₦</div>
    </div>

    <!-- ==========================================
    THEME TOGGLE
    ========================================== -->
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
        <i class="fas fa-moon" id="themeIcon"></i>
    </button>

    <!-- ==========================================
    MOBILE HEADER
    ========================================== -->
    <div class="mobile-brand-header">
        <div class="brand-logo">
            <span class="logo-icon">💰</span> Monni<span>fied</span>
        </div>
        <div class="user-dropdown">
            <div class="avatar-sm">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            <div class="user-name">{{ $user->name }}</div>
        </div>
    </div>

    <!-- ==========================================
    DESKTOP LAYOUT
    ========================================== -->
    <div class="desktop-layout" style="display:flex;">

        <!-- ==========================================
        SIDEBAR
        ========================================== -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <span class="logo-icon">💰</span>
                <span class="logo">Monni<span>fied</span></span>
            </div>
            <ul class="sidebar-nav">
                <li><a class="active" data-page="home" onclick="navigateTo('home')"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a data-page="invest" onclick="navigateTo('invest')"><i class="fas fa-chart-line"></i> Invest</a></li>
                <li><a data-page="myinvestments" onclick="navigateTo('myinvestments')"><i class="fas fa-folder-open"></i> My Investments</a></li>
                <li><a data-page="wallet" onclick="navigateTo('wallet')"><i class="fas fa-wallet"></i> Wallet</a></li>
                <li><a data-page="deposit" onclick="navigateTo('deposit')"><i class="fas fa-arrow-down"></i> Deposit</a></li>
                <li><a data-page="withdraw" onclick="navigateTo('withdraw')"><i class="fas fa-arrow-up"></i> Withdraw</a></li>
                <li><a data-page="team" onclick="navigateTo('team')"><i class="fas fa-users"></i> Team</a></li>
                <li><a data-page="affiliate" onclick="navigateTo('affiliate')"><i class="fas fa-share-alt"></i> Affiliate</a></li>
                <li><a data-page="tasks" onclick="navigateTo('tasks')"><i class="fas fa-tasks"></i> Missions</a></li>
            </ul>
            <div class="sidebar-divider"></div>
            <ul class="sidebar-nav">
                <li><a data-page="profile" onclick="navigateTo('profile')"><i class="fas fa-user"></i> Profile</a></li>
                <li><a data-page="messages" onclick="navigateTo('messages')"><i class="fas fa-envelope"></i> Messages <span class="badge">{{ $notifications->where('is_read', false)->count() }}</span></a></li>
                <li><a data-page="about" onclick="navigateTo('about')"><i class="fas fa-info-circle"></i> About</a></li>
            </ul>
            <div class="sidebar-footer">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); confirmLogout();">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </form>
            </div>
        </aside>

        <!-- ==========================================
        MAIN CONTENT
        ========================================== -->
        <main class="main-content">

            <!-- ==========================================
            HEADER
            ========================================== -->
            <div class="main-header">
                <div class="header-left">
                    <h1 id="pageTitle">Dashboard</h1>
                    <div class="subtitle">Welcome back, {{ $user->name }}! 👋</div>
                </div>
            </div>

            <!-- ==========================================
            PAGE: HOME / DASHBOARD
            ========================================== -->
            <div class="page active" id="page-home">
                
                <!-- Wallet Balance Hero -->
                <div class="wallet-balance-hero">
                    <div class="hero-left">
                        <div class="hero-label">Available Balance</div>
                        <div class="hero-amount" id="homeHeroBalance">
                            ₦<span id="heroBalanceValue">{{ number_format($stats['wallet_balance'] ?? 0, 2) }}</span>
                            <button class="toggle-btn" onclick="toggleBalance('heroBalanceValue', '₦')"><i class="fas fa-eye"></i></button>
                        </div>
                        <div class="hero-sub">
                            Total Earnings: ₦<span id="heroEarningsValue">{{ number_format($stats['total_earnings'] ?? 0, 2) }}</span>
                            <button class="toggle-btn" onclick="toggleBalance('heroEarningsValue', '₦')"><i class="fas fa-eye"></i></button>
                            <span class="next-earning-timer">
                                <i class="fas fa-clock"></i> Next: <span class="timer-value" id="nextEarningCountdown">Calculating...</span>
                            </span>
                        </div>
                    </div>
                    <div class="hero-actions">
                        <button class="hero-btn deposit" onclick="navigateTo('deposit')"><i class="fas fa-plus-circle"></i> Deposit</button>
                        <button class="hero-btn withdraw" onclick="navigateTo('withdraw')"><i class="fas fa-arrow-up"></i> Withdraw</button>
                        <button class="hero-btn invest" onclick="navigateTo('invest')"><i class="fas fa-chart-line"></i> Invest</button>
                    </div>
                </div>

                <!-- Referral Section -->
                <div class="referral-section">
                    <div class="ref-label"><i class="fas fa-link"></i> Your Referral Link</div>
                    <div class="ref-link" id="homeReferralLink">{{ $referralLink }}</div>
                    <div class="ref-actions">
                        <button class="ref-btn copy" onclick="copyReferralLink()"><i class="fas fa-copy"></i> Copy</button>
                        <button class="ref-btn share" onclick="shareOnWhatsApp()"><i class="fab fa-whatsapp"></i> Share</button>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">💰</div>
                        <div class="stat-label">Wallet Balance</div>
                        <div class="stat-value" id="walletBalanceDisplay">
                            ₦<span id="walletBalanceValue">{{ number_format($stats['wallet_balance'] ?? 0, 2) }}</span>
                            <button class="toggle-btn" onclick="toggleBalance('walletBalanceValue', '₦')"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📈</div>
                        <div class="stat-label">Total Earnings</div>
                        <div class="stat-value" id="totalEarningsDisplay">
                            ₦<span id="totalEarningsValue">{{ number_format($stats['total_earnings'] ?? 0, 2) }}</span>
                            <button class="toggle-btn" onclick="toggleBalance('totalEarningsValue', '₦')"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-label">Referrals</div>
                        <div class="stat-value">{{ $stats['total_referrals'] ?? 0 }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📊</div>
                        <div class="stat-label">Active Investments</div>
                        <div class="stat-value">{{ $stats['active_investments'] ?? 0 }}</div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <button class="action-btn primary" onclick="navigateTo('invest')"><i class="fas fa-chart-line"></i> Invest</button>
                    <button class="action-btn accent" onclick="navigateTo('deposit')"><i class="fas fa-wallet"></i> Deposit</button>
                    <button class="action-btn success" onclick="navigateTo('withdraw')"><i class="fas fa-arrow-up"></i> Withdraw</button>
                    <button class="action-btn info" onclick="navigateTo('myinvestments')"><i class="fas fa-folder-open"></i> My Investments</button>
                    <button class="action-btn warning" onclick="navigateTo('tasks')"><i class="fas fa-tasks"></i> Missions</button>
                    <button class="action-btn outline" onclick="navigateTo('team')"><i class="fas fa-users"></i> My Team</button>
                </div>

                <!-- Recent Transactions -->
                <div class="card">
                    <div class="card-title">
                        Recent Transactions
                        <span class="badge-count">{{ $recentTransactions->count() }} transactions</span>
                    </div>
                    @if($recentTransactions->count() > 0)
                        @foreach($recentTransactions as $tx)
                        <div class="transaction-item">
                            <div class="tx-left">
                                <div class="tx-icon {{ $tx->type === 'withdrawal' || $tx->type === 'investment' ? 'debit' : 'credit' }}">
                                    <i class="fas fa-{{ $tx->type === 'withdrawal' ? 'arrow-up' : ($tx->type === 'investment' ? 'chart-line' : 'arrow-down') }}"></i>
                                </div>
                                <div class="tx-info">
                                    <div class="tx-title">{{ $tx->description }}</div>
                                    <div class="tx-date">{{ $tx->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="tx-amount {{ $tx->type === 'withdrawal' || $tx->type === 'investment' ? 'debit' : 'credit' }}">
                                {{ $tx->type === 'withdrawal' || $tx->type === 'investment' ? '-' : '+' }}₦{{ number_format($tx->amount, 2) }}
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">📭</div>
                            <div class="empty-title">No Transactions Yet</div>
                            <div class="empty-text">Start investing to see your history here.</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ==========================================
            PAGE: INVEST
            ========================================== -->
            <div class="page" id="page-invest">
                <div style="margin-bottom:16px;">
                    <h2 style="color:var(--brand-primary); margin-bottom:4px;">Investment Packages</h2>
                    <p style="color:var(--text-light); font-size:14px;">Choose a package and start earning daily returns</p>
                </div>

                <div class="packages-grid">
                    @foreach($packages as $package)
                    @php
                        $purchaseCounts = $user->package_purchase_counts ?? [];
                        $count = $purchaseCounts[$package->id] ?? 0;
                        // Use max_purchases from the package
                        $limit = $package->max_purchases ?? 5;
                        $remaining = max(0, $limit - $count);
                        $isLimited = $remaining <= 0;
                        $limitText = $limit === 1 ? 'Once' : $limit . ' times';
                        $walletBalance = $user->wallet_balance ?? 0;
                        $earningsBalance = $user->total_earnings ?? 0;
                        $totalBalance = $walletBalance + $earningsBalance;
                    @endphp
                    <div class="package-card" id="package-{{ $package->id }}">
                        @if($package->sort_order <= 3)
                            <div class="package-badge popular">🔥 Popular</div>
                        @elseif($package->sort_order >= 9)
                            <div class="package-badge elite">👑 Elite</div>
                        @elseif($package->sort_order >= 7)
                            <div class="package-badge premium">⭐ Premium</div>
                        @endif
                        @if($isLimited)
                            <div class="package-badge limited">🔒 Full</div>
                        @endif
                        <div class="package-name">{{ $package->name }}</div>
                        <div class="package-sub">Investment Plan</div>
                        <div class="package-price">₦{{ number_format($package->price, 0) }} <small>/ plan</small></div>
                        <div class="package-details">
                            <div class="detail">
                                <div class="label">Daily Return</div>
                                <div class="value">₦{{ number_format($package->daily_return, 0) }}</div>
                            </div>
                            <div class="detail">
                                <div class="label">Duration</div>
                                <div class="value">{{ $package->duration_days }} Days</div>
                            </div>
                            <div class="detail">
                                <div class="label">Total Return</div>
                                <div class="value">₦{{ number_format($package->total_return, 0) }}</div>
                            </div>
                            <div class="detail">
                                <div class="label">ROI</div>
                                <div class="value">{{ round(($package->total_return / $package->price) * 100, 0) }}%</div>
                            </div>
                        </div>
                        <ul class="package-features">
                            <li><i class="fas fa-check-circle"></i> Instant activation</li>
                            <li><i class="fas fa-check-circle"></i> Auto earnings every 24hrs</li>
                            <li><i class="fas fa-check-circle"></i> Capital protected</li>
                        </ul>
                        <div class="purchase-limit">
                            <span>Purchase limit: <span class="remaining">{{ $remaining }}</span> remaining out of {{ $limitText }}</span>
                        </div>

                        <div class="payment-options">
                            <span class="label">Pay with:</span>
                            <div class="sources">
                                <button type="button" class="payment-source-btn active" data-package="{{ $package->id }}" data-source="wallet" onclick="selectPaymentSource({{ $package->id }}, 'wallet')">
                                    <i class="fas fa-wallet"></i> Wallet
                                    <span class="balance-amount">₦{{ number_format($walletBalance, 0) }}</span>
                                </button>
                                <button type="button" class="payment-source-btn" data-package="{{ $package->id }}" data-source="earnings" onclick="selectPaymentSource({{ $package->id }}, 'earnings')">
                                    <i class="fas fa-coins"></i> Earnings
                                    <span class="balance-amount">₦{{ number_format($earningsBalance, 0) }}</span>
                                </button>
                                <button type="button" class="payment-source-btn" data-package="{{ $package->id }}" data-source="combined" onclick="selectPaymentSource({{ $package->id }}, 'combined')">
                                    <i class="fas fa-merge"></i> Combined
                                    <span class="balance-amount">₦{{ number_format($totalBalance, 0) }}</span>
                                </button>
                            </div>
                        </div>

                        <!-- Combined Payment Fields -->
                        <div class="combined-payment-fields" id="combinedFields-{{ $package->id }}" style="display:none;">
                            <div class="amount-input-group">
                                <div class="input-group">
                                    <label><i class="fas fa-wallet"></i> From Wallet <span class="balance-hint">(₦{{ number_format($walletBalance, 0) }})</span></label>
                                    <div class="input-wrapper">
                                        <span class="currency-symbol">₦</span>
                                        <input type="number" class="wallet-amount-input" 
                                               id="walletAmount-{{ $package->id }}"
                                               placeholder="0" 
                                               min="0" 
                                               max="{{ $walletBalance }}"
                                               value="{{ $walletBalance >= $package->price ? $package->price : $walletBalance }}"
                                               oninput="updateCombinedAmounts({{ $package->id }})">
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label><i class="fas fa-coins"></i> From Earnings <span class="balance-hint">(₦{{ number_format($earningsBalance, 0) }})</span></label>
                                    <div class="input-wrapper">
                                        <span class="currency-symbol">₦</span>
                                        <input type="number" class="earnings-amount-input" 
                                               id="earningsAmount-{{ $package->id }}"
                                               placeholder="0" 
                                               min="0" 
                                               max="{{ $earningsBalance }}"
                                               value="{{ $walletBalance >= $package->price ? 0 : $package->price - $walletBalance }}"
                                               oninput="updateCombinedAmounts({{ $package->id }})">
                                    </div>
                                </div>
                            </div>
                            <div class="remaining-display" id="remainingDisplay-{{ $package->id }}">
                                @php
                                    $initialWalletAmount = $walletBalance >= $package->price ? $package->price : $walletBalance;
                                    $initialEarningsAmount = $walletBalance >= $package->price ? 0 : $package->price - $walletBalance;
                                    $initialRemaining = $package->price - $initialWalletAmount - $initialEarningsAmount;
                                @endphp
                                @if($initialRemaining > 0)
                                    <span style="color:var(--brand-warning);">⚠️ Remaining: ₦{{ number_format($initialRemaining, 0) }}</span>
                                @else
                                    <span style="color:var(--brand-success);">✅ Fully funded!</span>
                                @endif
                            </div>
                        </div>

                        <button class="btn-buy" onclick="buyPackage({{ $package->id }}, {{ $package->price }}, '{{ $package->name }}')" id="investBtn-{{ $package->id }}" {{ $isLimited ? 'disabled' : '' }}>
                            <i class="fas fa-rocket"></i> <span class="btn-text">{{ $isLimited ? 'Limit Reached' : 'Invest ₦' . number_format($package->price, 0) }}</span>
                            <i class="fas fa-spinner spinner"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- ==========================================
            PAGE: MY INVESTMENTS
            ========================================== -->
            <div class="page" id="page-myinvestments">
                <div style="margin-bottom:16px;">
                    <h2 style="color:var(--brand-primary); margin-bottom:4px;">My Investments</h2>
                    <p style="color:var(--text-light); font-size:14px;">Track all your active and completed investments</p>
                </div>

                <div class="card">
                    @if($activeInvestments->count() > 0)
                        <div class="investment-list">
                            @foreach($activeInvestments as $inv)
                            @php
                                $lastEarning = $inv->last_earning_date ? \Carbon\Carbon::parse($inv->last_earning_date) : \Carbon\Carbon::parse($inv->start_date);
                                $nextEarning = $lastEarning->copy()->addHours(24);
                                $now = \Carbon\Carbon::now();
                                $diff = $nextEarning->diffInSeconds($now);
                                $isPastDue = $diff < 0;
                            @endphp
                            <div class="transaction-item">
                                <div class="tx-left">
                                    <div class="tx-icon info">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div class="tx-info">
                                        <div class="tx-title">{{ $inv->package->name ?? 'Investment' }}</div>
                                        <div class="tx-date">Started: {{ $inv->start_date->format('d M Y') }} • {{ $inv->duration_days }} days</div>
                                        <div class="tx-date">Daily: ₦{{ number_format($inv->daily_return, 2) }}</div>
                                        <div class="next-earning-info">
                                            <i class="fas fa-clock"></i>
                                            Next earning: 
                                            <span class="timer" id="timer-{{ $inv->id }}" data-next="{{ $nextEarning->timestamp }}">
                                                {{ $isPastDue ? '🔔 Processing...' : $nextEarning->diffForHumans() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div style="text-align:right;">
                                    <div><span class="tx-amount credit">₦{{ number_format($inv->total_earned ?? 0, 2) }}</span></div>
                                    <div>
                                        <span class="investment-status-badge {{ $inv->status }}">
                                            {{ $inv->status }}
                                        </span>
                                    </div>
                                    <div style="font-size:11px; color:var(--text-light); margin-top:4px;">
                                        📊 Day {{ $inv->days_elapsed ?? 0 }}/{{ $inv->duration_days }}
                                        <div style="width:100%; height:4px; background:var(--bg-light); border-radius:4px; margin-top:2px; overflow:hidden;">
                                            <div style="height:100%; width:{{ ($inv->days_elapsed / $inv->duration_days) * 100 }}%; background:var(--brand-accent); border-radius:4px;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">📂</div>
                            <div class="empty-title">No Investments Yet</div>
                            <div class="empty-text">Start your investment journey today by choosing a package.</div>
                            <button class="action-btn primary" onclick="navigateTo('invest')" style="margin-top:12px; padding:10px 24px; border:none; border-radius:10px; background:var(--gradient-primary); color:#fff; font-weight:700; font-size:13px; cursor:pointer; font-family:var(--font);">🚀 Explore Packages</button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ==========================================
            PAGE: WALLET
            ========================================== -->
            <div class="page" id="page-wallet">
                <div class="wallet-page-wrapper">
                    
                    <!-- Wallet Hero -->
                    <div class="wallet-balance-hero">
                        <div class="hero-left">
                            <div class="hero-label">Available Balance</div>
                            <div class="hero-amount" id="walletHeroBalance">
                                ₦<span id="walletHeroBalanceValue">{{ number_format($stats['wallet_balance'] ?? 0, 2) }}</span>
                                <button class="toggle-btn" onclick="toggleBalance('walletHeroBalanceValue', '₦')"><i class="fas fa-eye"></i></button>
                            </div>
                            <div class="hero-sub">
                                Total Earnings: ₦<span id="walletHeroEarningsValue">{{ number_format($stats['total_earnings'] ?? 0, 2) }}</span>
                                <button class="toggle-btn" onclick="toggleBalance('walletHeroEarningsValue', '₦')"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        <div class="hero-actions">
                            <button class="hero-btn deposit" onclick="navigateTo('deposit')"><i class="fas fa-plus-circle"></i> Deposit</button>
                            <button class="hero-btn withdraw" onclick="navigateTo('withdraw')"><i class="fas fa-arrow-up"></i> Withdraw</button>
                            <button class="hero-btn invest" onclick="navigateTo('invest')"><i class="fas fa-chart-line"></i> Invest</button>
                        </div>
                    </div>

                    <!-- Wallet Stats -->
                    <div class="wallet-stats-grid">
                        <div class="wallet-stat-card">
                            <div class="ws-icon">📈</div>
                            <div class="ws-value">
                                ₦<span id="walletTotalEarningsValue">{{ number_format($stats['total_earnings'] ?? 0, 2) }}</span>
                                <button class="toggle-btn" onclick="toggleBalance('walletTotalEarningsValue', '₦')"><i class="fas fa-eye"></i></button>
                            </div>
                            <div class="ws-label">Total Earnings</div>
                        </div>
                        <div class="wallet-stat-card">
                            <div class="ws-icon">👥</div>
                            <div class="ws-value">
                                ₦<span id="walletReferralEarningsValue">{{ number_format($stats['referral_earnings'] ?? 0, 2) }}</span>
                                <button class="toggle-btn" onclick="toggleBalance('walletReferralEarningsValue', '₦')"><i class="fas fa-eye"></i></button>
                            </div>
                            <div class="ws-label">Referral Earnings</div>
                        </div>
                        <div class="wallet-stat-card">
                            <div class="ws-icon">📊</div>
                            <div class="ws-value">
                                ₦<span id="walletInvestmentEarningsValue">{{ number_format($stats['investment_earnings'] ?? 0, 2) }}</span>
                                <button class="toggle-btn" onclick="toggleBalance('walletInvestmentEarningsValue', '₦')"><i class="fas fa-eye"></i></button>
                            </div>
                            <div class="ws-label">Investment Earnings</div>
                        </div>
                    </div>

                    <!-- Transaction History -->
                    <div class="card">
                        <div class="card-title">
                            Transaction History
                            <span class="badge-count">{{ $transactions->count() }} transactions</span>
                        </div>
                        @if($transactions->count() > 0)
                            @foreach($transactions as $tx)
                            <div class="transaction-item">
                                <div class="tx-left">
                                    <div class="tx-icon {{ $tx->type === 'withdrawal' || $tx->type === 'investment' ? 'debit' : ($tx->type === 'deposit' ? 'credit' : 'info') }}">
                                        <i class="fas fa-{{ $tx->type === 'withdrawal' ? 'arrow-up' : ($tx->type === 'investment' ? 'chart-line' : ($tx->type === 'deposit' ? 'arrow-down' : 'clock')) }}"></i>
                                    </div>
                                    <div class="tx-info">
                                        <div class="tx-title">{{ $tx->description }}</div>
                                        <div class="tx-date">{{ $tx->created_at->format('d M Y, h:i A') }}</div>
                                    </div>
                                </div>
                                <div class="tx-amount {{ $tx->type === 'withdrawal' || $tx->type === 'investment' ? 'debit' : 'credit' }}">
                                    {{ $tx->type === 'withdrawal' || $tx->type === 'investment' ? '-' : '+' }}₦{{ number_format($tx->amount, 2) }}
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="empty-state">
                                <div class="empty-icon">📭</div>
                                <div class="empty-title">No Transactions</div>
                                <div class="empty-text">Your history will appear here.</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ==========================================
            PAGE: DEPOSIT
            ========================================== -->
            <div class="page" id="page-deposit">
                <div style="margin-bottom:16px;">
                    <h2 style="color:var(--brand-primary); margin-bottom:4px;">Fund Your Wallet</h2>
                    <p style="color:var(--text-light); font-size:14px;">Minimum deposit is ₦3,600</p>
                </div>

                <div class="deposit-selector">
                    <form id="depositForm">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="depositMethodSelect">Select Payment Method <span style="color:var(--brand-danger);">*</span></label>
                            <div class="method-select-wrapper">
                                <span class="method-icon-prefix" id="methodIconPrefix">💳</span>
                                <select class="form-control" id="depositMethodSelect" required>
                                    <option value="">— Choose a method —</option>
                                    <option value="opay">📱 Opay</option>
                                    <option value="monnify">🏦 Monnify</option>
                                    <option value="paga">💳 Paga</option>
                                </select>
                            </div>
                            <div class="form-hint">Choose your preferred payment gateway</div>
                        </div>

                        <div id="depositDynamicFields">
                            <div class="form-group">
                                <label class="form-label" id="depositIdentifierLabel">Phone Number <span style="color:var(--brand-danger);">*</span></label>
                                <input type="tel" class="form-control" id="depositIdentifier" placeholder="08012345678" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Amount (₦) <span style="color:var(--brand-danger);">*</span></label>
                            <input type="number" class="form-control" id="depositAmountPage" placeholder="3600" min="3600" required>
                            <div class="form-hint">Minimum: ₦3,600</div>
                        </div>

                        <button type="submit" class="btn-submit" id="depositBtn">
                            <span class="btn-text"><i class="fas fa-arrow-down"></i> Proceed to Pay</span>
                            <i class="fas fa-spinner spinner"></i>
                        </button>
                    </form>
                </div>

                <!-- Deposit History -->
                <div class="card" style="margin-top:20px;">
                    <div class="card-title">
                        Deposit History
                        <span class="badge-count">{{ $transactions->where('type', 'deposit')->count() }} deposits</span>
                    </div>
                    @php
                        $deposits = $transactions->where('type', 'deposit');
                    @endphp
                    @if($deposits->count() > 0)
                        <div class="history-section">
                            @foreach($deposits as $dep)
                            <div class="history-item">
                                <div class="h-left">
                                    <div class="h-icon deposit">
                                        <i class="fas fa-arrow-down"></i>
                                    </div>
                                    <div class="h-info">
                                        <div class="h-title">{{ $dep->description }}</div>
                                        <div class="h-date">{{ $dep->created_at->format('d M Y, h:i A') }}</div>
                                        <span class="badge-status {{ $dep->status }}">{{ $dep->status }}</span>
                                    </div>
                                </div>
                                <div class="h-amount credit">+₦{{ number_format($dep->amount, 2) }}</div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">📭</div>
                            <div class="empty-title">No Deposits</div>
                            <div class="empty-text">Your deposit history will appear here.</div>
                        </div>
                    @endif
                </div>

                <!-- Telegram Channel -->
                <div style="margin-top:20px; text-align:center; background:var(--bg-white); border-radius:var(--radius); padding:16px; box-shadow:var(--shadow-sm); border:1px solid rgba(7,36,93,0.04);">
                    <div style="font-size:28px;">📢</div>
                    <h4 style="color:var(--brand-primary); font-size:14px;">Join Our Telegram Channel</h4>
                    <p style="font-size:12px; color:var(--text-light);">Stay updated with daily earnings</p>
                    <a href="https://t.me/monnified" target="_blank" style="display:inline-block; margin-top:6px; padding:8px 24px; background:var(--gradient-accent); color:#fff; border-radius:50px; text-decoration:none; font-weight:600; font-size:13px; transition:var(--transition);">
                        <i class="fab fa-telegram-plane"></i> Join Channel
                    </a>
                </div>
            </div>

            <!-- ==========================================
            PAGE: WITHDRAW
            ========================================== -->
            <div class="page" id="page-withdraw">
                <div style="margin-bottom:16px;">
                    <h2 style="color:var(--brand-primary); margin-bottom:4px;">Withdraw Funds</h2>
                    <p style="color:var(--text-light); font-size:14px;">Min ₦1,000. Processed at midnight.</p>
                </div>

                <div class="withdraw-wrapper">
                    <!-- Bank Details Card -->
                    <div class="bank-details-card">
                        <div class="bank-info">
                            <span class="bank-label">🏦 Bank Details</span>
                            @if($user->bank_name && $user->account_number && $user->account_name)
                                <span class="bank-name">{{ $user->bank_name }}</span>
                                <span class="bank-account">{{ $user->account_name }} • {{ $user->account_number }}</span>
                            @else
                                <span class="bank-name" style="color:var(--text-light);">No bank details added</span>
                                <span class="bank-account">Please add your bank details to withdraw</span>
                            @endif
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                            @if($user->bank_name && $user->account_number && $user->account_name)
                                <span class="bank-status has-bank"><i class="fas fa-check-circle"></i> Verified</span>
                            @else
                                <span class="bank-status no-bank"><i class="fas fa-exclamation-triangle"></i> Required</span>
                            @endif
                            <button class="btn-add-bank" onclick="openBankDetails()">
                                <i class="fas fa-edit"></i> {{ $user->bank_name ? 'Update' : 'Add' }}
                            </button>
                        </div>
                    </div>

                    <!-- Withdraw Form -->
                    <div class="card">
                        <form id="withdrawForm" style="max-width:500px; margin:0 auto;">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Available Earnings Balance</label>
                                @php
                                    $earningsBalance = $stats['total_earnings'] ?? 0;
                                @endphp
                                <div style="font-size:22px; font-weight:800; color:var(--brand-primary);">
                                    ₦<span id="withdrawBalanceValue">{{ number_format($earningsBalance, 2) }}</span>
                                    <button class="toggle-btn" onclick="toggleBalance('withdrawBalanceValue', '₦')" style="font-size:14px; font-weight:400; color:var(--text-light); background:none; border:none; cursor:pointer; padding:0 4px; transition:var(--transition); opacity:0.6; font-family:var(--font);"><i class="fas fa-eye"></i></button>
                                </div>
                                <div style="font-size:13px; color:var(--text-light); margin-top:4px;">
                                    <i class="fas fa-info-circle"></i> Withdrawals are from your earnings balance.
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Amount (₦) <span style="color:var(--brand-danger);">*</span></label>
                                <input type="number" class="form-control" id="withdrawAmount" placeholder="1000" min="1000" required>
                                <div class="form-hint">Min: ₦1,000 | Charge: 15%</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Bank Name <span style="color:var(--brand-danger);">*</span></label>
                                <input type="text" class="form-control" id="withdrawBank" placeholder="e.g., GTBank" value="{{ $user->bank_name ?? '' }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Account Number <span style="color:var(--brand-danger);">*</span></label>
                                <input type="text" class="form-control" id="withdrawAccount" placeholder="0123456789" value="{{ $user->account_number ?? '' }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Account Name <span style="color:var(--brand-danger);">*</span></label>
                                <input type="text" class="form-control" id="withdrawName" placeholder="John Doe" value="{{ $user->account_name ?? '' }}" required>
                            </div>
                            <button type="button" class="btn-submit" id="withdrawPreviewBtn">
                                <span class="btn-text"><i class="fas fa-calculator"></i> Preview Withdrawal</span>
                            </button>
                        </form>
                    </div>

                    <!-- Withdrawal History -->
                    <div class="card" style="margin-top:16px;">
                        <div class="card-title">
                            Withdrawal History
                            <span class="badge-count">{{ $withdrawals->count() }} withdrawals</span>
                        </div>
                        @if($withdrawals->count() > 0)
                            <div class="history-section">
                                @foreach($withdrawals as $wd)
                                <div class="history-item">
                                    <div class="h-left">
                                        <div class="h-icon withdrawal">
                                            <i class="fas fa-arrow-up"></i>
                                        </div>
                                        <div class="h-info">
                                            <div class="h-title">Withdrawal to {{ $wd->bank_name }}</div>
                                            <div class="h-date">{{ $wd->created_at->format('d M Y, h:i A') }}</div>
                                            <span class="badge-status {{ $wd->status }}">{{ $wd->status }}</span>
                                        </div>
                                    </div>
                                    <div class="h-amount debit">-₦{{ number_format($wd->amount, 2) }}</div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-icon">📭</div>
                                <div class="empty-title">No Withdrawals</div>
                                <div class="empty-text">Your withdrawal history will appear here.</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ==========================================
            PAGE: TEAM
            ========================================== -->
            <div class="page" id="page-team">
                <div class="team-page-wrapper">
                    
                    <!-- Team Hero -->
                    <div class="team-hero">
                        <div class="hero-left">
                            <div class="hero-label">Your Team Network</div>
                            <div class="hero-amount">{{ ($referralCounts['level1'] ?? 0) + ($referralCounts['level2'] ?? 0) + ($referralCounts['level3'] ?? 0) }} Total Referrals</div>
                            <div class="hero-sub">Building your downline network</div>
                        </div>
                        <div class="hero-right">
                            <div class="hero-stat">
                                <div class="num">{{ $referralCounts['level1'] ?? 0 }}</div>
                                <div class="lbl">Level 1</div>
                            </div>
                            <div class="hero-stat">
                                <div class="num">{{ $referralCounts['level2'] ?? 0 }}</div>
                                <div class="lbl">Level 2</div>
                            </div>
                            <div class="hero-stat">
                                <div class="num">{{ $referralCounts['level3'] ?? 0 }}</div>
                                <div class="lbl">Level 3</div>
                            </div>
                        </div>
                    </div>

                    <!-- Level Cards -->
                    <div class="team-level-cards">
                        <div class="team-level-card">
                            <span class="level-badge l1">Level 1</span>
                            <div class="level-count">{{ $referralCounts['level1'] ?? 0 }}</div>
                            <div class="level-label">Direct Referrals</div>
                            <div class="level-commission">20% Commission</div>
                            <div class="level-description">People who joined using your referral link. You earn 20% of their investment amount.</div>
                        </div>
                        <div class="team-level-card">
                            <span class="level-badge l2">Level 2</span>
                            <div class="level-count">{{ $referralCounts['level2'] ?? 0 }}</div>
                            <div class="level-label">Indirect Referrals</div>
                            <div class="level-commission">2% Commission</div>
                            <div class="level-description">People referred by your direct referrals. You earn 2% of their investment amount.</div>
                        </div>
                        <div class="team-level-card">
                            <span class="level-badge l3">Level 3</span>
                            <div class="level-count">{{ $referralCounts['level3'] ?? 0 }}</div>
                            <div class="level-label">Third Level</div>
                            <div class="level-commission">1% Commission</div>
                            <div class="level-description">People referred by your level 2 referrals. You earn 1% of their investment amount.</div>
                        </div>
                    </div>

                    <!-- Referral Link -->
                    <div class="team-referral-link-box">
                        <div style="flex:1;">
                            <div class="link-label">🔗 Your Referral Link</div>
                            <div class="link-value" id="referralLinkDisplay">{{ $referralLink }}</div>
                        </div>
                        <div class="link-actions">
                            <button class="link-btn copy" onclick="copyReferralLink()"><i class="fas fa-copy"></i> Copy</button>
                            <button class="link-btn share" onclick="shareOnWhatsApp()"><i class="fab fa-whatsapp"></i> Share</button>
                            <button class="link-btn share" style="background:#1877f2; color:#fff;" onclick="shareOnFacebook()"><i class="fab fa-facebook-f"></i></button>
                            <button class="link-btn share" style="background:#000; color:#fff;" onclick="shareOnTwitter()"><i class="fab fa-x-twitter"></i></button>
                        </div>
                    </div>

                    <!-- Referral Earnings -->
                    <div class="card">
                        <div class="card-title">
                            Referral Earnings
                            <span class="badge-count">3 Levels</span>
                        </div>
                        @php
                            $level1Earnings = $referralEarnings->where('level', 'level1')->sum('amount');
                            $level2Earnings = $referralEarnings->where('level', 'level2')->sum('amount');
                            $level3Earnings = $referralEarnings->where('level', 'level3')->sum('amount');
                        @endphp
                        <div class="transaction-item">
                            <span>Level 1 (20%)</span>
                            <span class="h-amount credit">₦{{ number_format($level1Earnings, 2) }}</span>
                        </div>
                        <div class="transaction-item">
                            <span>Level 2 (2%)</span>
                            <span class="h-amount credit">₦{{ number_format($level2Earnings, 2) }}</span>
                        </div>
                        <div class="transaction-item">
                            <span>Level 3 (1%)</span>
                            <span class="h-amount credit">₦{{ number_format($level3Earnings, 2) }}</span>
                        </div>
                        <div class="transaction-item" style="font-weight:700; border-top:2px solid var(--brand-accent); padding-top:12px; margin-top:4px;">
                            <span style="font-size:15px;">Total Referral Earnings</span>
                            <span style="font-weight:800; font-size:18px; color:var(--brand-accent);">₦{{ number_format($level1Earnings + $level2Earnings + $level3Earnings, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==========================================
            PAGE: AFFILIATE
            ========================================== -->
            <div class="page" id="page-affiliate">
                <div style="margin-bottom:16px;">
                    <h2 style="color:var(--brand-primary); margin-bottom:4px;">Affiliate Program</h2>
                    <p style="color:var(--text-light); font-size:14px;">Share your referral link and earn commissions</p>
                </div>

                <div class="card" style="text-align:center;">
                    <div style="font-size:44px; margin-bottom:8px;">🔗</div>
                    <h4 style="color:var(--brand-primary);">Your Referral Link</h4>
                    <div style="background:rgba(7,36,93,0.04); padding:12px; border-radius:10px; margin:10px 0; word-break:break-all; font-size:13px; color:var(--brand-primary); font-weight:600; border:1px dashed var(--brand-accent);">
                        {{ $referralLink }}
                    </div>
                    <div class="share-buttons" style="display:flex; gap:8px; justify-content:center; flex-wrap:wrap;">
                        <button class="share-btn copy" onclick="copyReferralLink()" style="padding:8px 18px; border:none; border-radius:8px; font-weight:600; font-size:12px; cursor:pointer; transition:var(--transition); font-family:var(--font); background:var(--brand-primary); color:#fff;"><i class="fas fa-copy"></i> Copy</button>
                        <button class="share-btn facebook" onclick="shareOnFacebook()" style="padding:8px 18px; border:none; border-radius:8px; font-weight:600; font-size:12px; cursor:pointer; transition:var(--transition); font-family:var(--font); background:#1877f2; color:#fff;"><i class="fab fa-facebook-f"></i> Share</button>
                        <button class="share-btn twitter" onclick="shareOnTwitter()" style="padding:8px 18px; border:none; border-radius:8px; font-weight:600; font-size:12px; cursor:pointer; transition:var(--transition); font-family:var(--font); background:#000; color:#fff;"><i class="fab fa-x-twitter"></i> Tweet</button>
                        <button class="share-btn whatsapp" onclick="shareOnWhatsApp()" style="padding:8px 18px; border:none; border-radius:8px; font-weight:600; font-size:12px; cursor:pointer; transition:var(--transition); font-family:var(--font); background:#25D366; color:#fff;"><i class="fab fa-whatsapp"></i> WhatsApp</button>
                    </div>
                    <div style="margin-top:14px; background:rgba(246,97,60,0.08); padding:14px; border-radius:10px; border:1px solid var(--brand-accent);">
                        <p style="font-size:13px; color:var(--brand-primary);">
                            <strong>Earn 20%</strong> on Level 1, <strong>2%</strong> on Level 2, <strong>1%</strong> on Level 3!
                        </p>
                    </div>
                </div>
            </div>

            <!-- ==========================================
            PAGE: TASKS / MISSIONS
            ========================================== -->
            <div class="page" id="page-tasks">
                <div style="margin-bottom:16px;">
                    <h2 style="color:var(--brand-primary); margin-bottom:4px;">Missions & Rewards 🎯</h2>
                    <p style="color:var(--text-light); font-size:14px;">Complete missions and earn instant rewards</p>
                </div>

                <div class="card" style="margin-bottom:16px; background:var(--gradient-primary); color:#fff; border:none; padding:20px 24px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                        <div>
                            <div style="font-size:13px; opacity:0.7;">Your Referrals</div>
                            <div style="font-size:32px; font-weight:900;" id="taskReferralCount">0</div>
                        </div>
                        <button class="btn-buy" onclick="claimAllTasks()" style="background:#fff; color:var(--brand-primary); padding:12px 24px; border:none; border-radius:10px; font-weight:700; font-size:14px; cursor:pointer; transition:var(--transition); font-family:var(--font);">
                            <i class="fas fa-gift"></i> Claim All Available
                        </button>
                    </div>
                </div>

                <div class="tasks-grid" id="tasksContainer" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:16px;">
                    <div style="text-align:center; padding:40px; grid-column:1/-1;">
                        <div class="spinner" style="width:40px; height:40px; border:4px solid var(--bg-light); border-top-color:var(--brand-accent); border-radius:50%; animation:spin 0.8s linear infinite; margin:0 auto;"></div>
                        <p style="margin-top:12px; color:var(--text-light);">Loading missions...</p>
                    </div>
                </div>
            </div>

            <!-- ==========================================
            PAGE: PROFILE
            ========================================== -->
            <div class="page" id="page-profile">
                <div class="profile-page-wrapper">
                    
                    <!-- Profile Header -->
                    <div class="profile-header-card">
                        <div class="profile-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                        <div class="profile-name">{{ $user->name }}</div>
                        <div class="profile-email">{{ $user->email }}</div>
                        <div class="profile-meta">
                            <span><strong>📱</strong> {{ $user->phone ?? 'Not set' }}</span>
                            <span><strong>📅</strong> Member since {{ $user->created_at->format('M Y') }}</span>
                        </div>
                    </div>

                    <!-- Profile Stats -->
                    <div class="profile-stats-row">
                        <div class="profile-stat-item">
                            <div class="stat-num">
                                ₦<span id="profileBalanceValue">{{ number_format($stats['wallet_balance'] ?? 0, 0) }}</span>
                                <button class="toggle-btn" onclick="toggleBalance('profileBalanceValue', '₦')"><i class="fas fa-eye"></i></button>
                            </div>
                            <div class="stat-label">Balance</div>
                        </div>
                        <div class="profile-stat-item">
                            <div class="stat-num">{{ $stats['active_investments'] ?? 0 }}</div>
                            <div class="stat-label">Active Investments</div>
                        </div>
                        <div class="profile-stat-item">
                            <div class="stat-num">{{ $stats['total_referrals'] ?? 0 }}</div>
                            <div class="stat-label">Referrals</div>
                        </div>
                    </div>

                    <!-- Profile Menu -->
                    <div class="profile-menu-grid">
                        <a class="menu-item" onclick="openEditProfile()">
                            <i class="fas fa-user-edit"></i> Edit Profile <i class="fas fa-chevron-right arrow"></i>
                        </a>
                        <a class="menu-item" onclick="openBankDetails()">
                            <i class="fas fa-university"></i> Bank Details <i class="fas fa-chevron-right arrow"></i>
                        </a>
                        <a class="menu-item" onclick="navigateTo('messages')">
                            <i class="fas fa-envelope"></i> Messages <span class="badge">{{ $notifications->where('is_read', false)->count() }}</span> <i class="fas fa-chevron-right arrow"></i>
                        </a>
                        <a class="menu-item" onclick="navigateTo('wallet')">
                            <i class="fas fa-wallet"></i> Wallet <i class="fas fa-chevron-right arrow"></i>
                        </a>
                        <a class="menu-item" onclick="navigateTo('myinvestments')">
                            <i class="fas fa-folder-open"></i> My Investments <i class="fas fa-chevron-right arrow"></i>
                        </a>
                        <a class="menu-item" onclick="navigateTo('team')">
                            <i class="fas fa-users"></i> My Team <i class="fas fa-chevron-right arrow"></i>
                        </a>
                        <a class="menu-item" onclick="navigateTo('affiliate')">
                            <i class="fas fa-share-alt"></i> Affiliate <i class="fas fa-chevron-right arrow"></i>
                        </a>
                        <a class="menu-item" onclick="navigateTo('tasks')">
                            <i class="fas fa-tasks"></i> Missions <i class="fas fa-chevron-right arrow"></i>
                        </a>
                        <a class="menu-item" onclick="navigateTo('about')">
                            <i class="fas fa-info-circle"></i> About <i class="fas fa-chevron-right arrow"></i>
                        </a>
                        <a class="menu-item logout-item" onclick="confirmLogout()">
                            <i class="fas fa-sign-out-alt"></i> Logout <i class="fas fa-chevron-right arrow"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ==========================================
            PAGE: MESSAGES
            ========================================== -->
            <div class="page" id="page-messages">
                <div style="margin-bottom:16px;">
                    <h2 style="color:var(--brand-primary); margin-bottom:4px;">Messages</h2>
                    <p style="color:var(--text-light); font-size:14px;">Your notifications and updates</p>
                </div>

                @if($notifications->count() > 0)
                    @foreach($notifications as $notification)
                    <div class="notification-item {{ $notification->is_read ? '' : 'unread' }}" 
                         onclick="markAsRead({{ $notification->id }})" 
                         data-id="{{ $notification->id }}">
                        <div class="notif-header">
                            <span class="notif-title">{{ $notification->title }}</span>
                            <span class="notif-time">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="notif-message">{{ $notification->message }}</div>
                        <div class="notif-header" style="margin-top:6px;">
                            <span class="notif-status {{ $notification->is_read ? 'read' : 'unread' }}">
                                {{ $notification->is_read ? '✅ Read' : '🔵 Unread' }}
                            </span>
                            @if(!$notification->is_read)
                                <span style="font-size:10px; color:var(--brand-accent); font-weight:600;">● Click to mark as read</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <div class="empty-title">No Messages</div>
                        <div class="empty-text">You don't have any messages yet.</div>
                    </div>
                @endif
            </div>

            <!-- ==========================================
            PAGE: ABOUT
            ========================================== -->
            <div class="page" id="page-about">
                <div class="card" style="max-width:600px; margin:0 auto;">
                    <h2 style="color:var(--brand-primary); margin-bottom:12px;">About Monnified</h2>
                    <div style="text-align:center; margin-bottom:16px;">
                        <div style="font-size:56px;">💰</div>
                        <h3 style="color:var(--brand-primary);">Monnified</h3>
                        <p style="color:var(--text-light);">Nigeria's Premier Daily Earnings Platform</p>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin:12px 0;">
                        <div style="background:rgba(7,36,93,0.04); padding:14px; border-radius:10px; text-align:center;">
                            <div style="font-size:28px;">📊</div>
                            <h4 style="color:var(--brand-primary); font-size:13px;">Investment Plans</h4>
                            <p class="text-muted" style="font-size:11px; color:var(--text-light);">Daily returns up to 35%</p>
                        </div>
                        <div style="background:rgba(7,36,93,0.04); padding:14px; border-radius:10px; text-align:center;">
                            <div style="font-size:28px;">👥</div>
                            <h4 style="color:var(--brand-primary); font-size:13px;">Referral Program</h4>
                            <p class="text-muted" style="font-size:11px; color:var(--text-light);">20%, 2%, 1% on 3 levels</p>
                        </div>
                        <div style="background:rgba(7,36,93,0.04); padding:14px; border-radius:10px; text-align:center;">
                            <div style="font-size:28px;">🏦</div>
                            <h4 style="color:var(--brand-primary); font-size:13px;">Withdrawals</h4>
                            <p class="text-muted" style="font-size:11px; color:var(--text-light);">Processed at midnight</p>
                        </div>
                        <div style="background:rgba(7,36,93,0.04); padding:14px; border-radius:10px; text-align:center;">
                            <div style="font-size:28px;">🛡️</div>
                            <h4 style="color:var(--brand-primary); font-size:13px;">Security</h4>
                            <p class="text-muted" style="font-size:11px; color:var(--text-light);">Advanced security protocols</p>
                        </div>
                    </div>

                    <div style="margin-top:12px; padding:14px; background:rgba(246,97,60,0.08); border-radius:10px; text-align:center; border:1px solid var(--brand-accent);">
                        <p style="color:var(--brand-primary); font-weight:600; font-size:13px;">📞 Need help? <span style="color:var(--brand-accent);">support@monnified.com</span></p>
                    </div>

                    <div style="margin-top:12px; display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <button class="btn-primary" onclick="navigateTo('home')" style="padding:10px 24px; border:none; border-radius:50px; background:var(--gradient-primary); color:#fff; font-weight:700; font-size:13px; cursor:pointer; transition:var(--transition); font-family:var(--font);">Go to Dashboard</button>
                        <button class="btn-accent" onclick="navigateTo('deposit')" style="padding:10px 24px; border:none; border-radius:50px; background:var(--gradient-accent); color:#fff; font-weight:700; font-size:13px; cursor:pointer; transition:var(--transition); font-family:var(--font);">Start Investing</button>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- ==========================================
    MOBILE NAVIGATION
    ========================================== -->
    <nav class="mobile-nav">
        <div class="nav-items">
            <button class="nav-item active" data-page="home" onclick="navigateTo('home')">
                <i class="fas fa-home"></i><span>Home</span>
            </button>
            <button class="nav-item" data-page="invest" onclick="navigateTo('invest')">
                <i class="fas fa-chart-line"></i><span>Invest</span>
            </button>
            <button class="nav-item" data-page="wallet" onclick="navigateTo('wallet')">
                <i class="fas fa-wallet"></i><span>Wallet</span>
            </button>
            <button class="nav-item" data-page="team" onclick="navigateTo('team')">
                <i class="fas fa-users"></i><span>Team</span>
            </button>
            <button class="nav-item" data-page="tasks" onclick="navigateTo('tasks')">
                <i class="fas fa-tasks"></i><span>Missions</span>
            </button>
            <button class="nav-item" data-page="profile" onclick="navigateTo('profile')">
                <i class="fas fa-user"></i><span>Profile</span>
            </button>
            <button class="nav-item logout-item" onclick="confirmLogout()">
                <i class="fas fa-sign-out-alt"></i><span>Logout</span>
            </button>
        </div>
    </nav>

    <!-- ==========================================
    WITHDRAWAL MODAL
    ========================================== -->
    <div class="page-overlay" id="withdrawalModal">
        <div class="overlay-body" style="max-width:520px;">
            <div class="withdrawal-summary-modal">
                <div class="modal-icon">💸</div>
                <div class="modal-title">Withdrawal Summary</div>
                <div class="modal-subtitle">Please review your withdrawal details below</div>

                <div class="summary-item">
                    <span class="label">Requested Amount</span>
                    <span class="value amount" id="modalAmount">₦0.00</span>
                </div>
                <div class="summary-item">
                    <span class="label">Processing Fee (15%)</span>
                    <span class="value charge" id="modalCharge">₦0.00</span>
                </div>
                <div class="summary-item">
                    <span class="label">Bank</span>
                    <span class="value" id="modalBank">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Account Number</span>
                    <span class="value" id="modalAccount">-</span>
                </div>
                <div class="summary-item" style="border-bottom: none; border-top: 2px solid var(--brand-accent); padding-top: 14px; margin-top: 4px;">
                    <span class="label" style="font-weight:700; font-size:14px;">Net Amount</span>
                    <span class="value net" id="modalNet">₦0.00</span>
                </div>

                <div class="modal-actions">
                    <button class="btn-cancel" onclick="closeWithdrawalModal()">Cancel</button>
                    <button class="btn-confirm" id="confirmWithdrawBtn"><i class="fas fa-check"></i> Confirm Withdrawal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
    EDIT PROFILE OVERLAY
    ========================================== -->
    <div class="page-overlay" id="editProfileOverlay">
        <div class="overlay-header">
            <h2>Edit Profile</h2>
            <button class="close-btn" onclick="closeEditProfile()">&times;</button>
        </div>
        <div class="overlay-body">
            <div class="card" style="max-width:500px; margin:0 auto; padding:24px;">
                <h3 style="color:var(--brand-primary); font-size:18px; margin-bottom:4px;">Update Your Profile</h3>
                <p class="text-muted" style="font-size:13px; margin-bottom:16px; color:var(--text-light);">Keep your information up to date</p>

                <form id="editProfileForm">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Full Name <span style="color:var(--brand-danger);">*</span></label>
                        <input type="text" class="form-control" id="editName" value="{{ $user->name }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email <span style="color:var(--brand-danger);">*</span></label>
                        <input type="email" class="form-control" id="editEmail" value="{{ $user->email }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone <span style="color:var(--brand-danger);">*</span></label>
                        <input type="tel" class="form-control" id="editPhone" value="{{ $user->phone }}" required>
                    </div>
                    <div class="form-divider">Bank Details</div>
                    <div class="form-group">
                        <label class="form-label">Bank Name</label>
                        <input type="text" class="form-control" id="editBank" placeholder="Enter bank name" value="{{ $user->bank_name ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Number</label>
                        <input type="text" class="form-control" id="editAccount" placeholder="Enter account number" value="{{ $user->account_number ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Name</label>
                        <input type="text" class="form-control" id="editAccountName" placeholder="Enter account name" value="{{ $user->account_name ?? '' }}">
                    </div>
                    <div class="form-divider">or</div>
                    <div class="form-group">
                        <label class="form-label">New Password (optional)</label>
                        <input type="password" class="form-control" id="editPassword" placeholder="Enter new password">
                        <div class="form-hint">Leave blank to keep current</div>
                    </div>
                    <button type="submit" class="btn-submit" id="editProfileBtn">
                        <span class="btn-text"><i class="fas fa-save"></i> Save Changes</span>
                        <i class="fas fa-spinner spinner"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ==========================================
    BANK DETAILS OVERLAY
    ========================================== -->
    <div class="page-overlay" id="bankDetailsOverlay">
        <div class="overlay-header">
            <h2>{{ $user->bank_name ? 'Update' : 'Add' }} Bank Details</h2>
            <button class="close-btn" onclick="closeBankDetails()">&times;</button>
        </div>
        <div class="overlay-body">
            <div class="card" style="max-width:500px; margin:0 auto; padding:24px;">
                <h3 style="color:var(--brand-primary); font-size:18px; margin-bottom:4px;">Bank Information</h3>
                <p class="text-muted" style="font-size:13px; margin-bottom:16px; color:var(--text-light);">Provide your bank details for withdrawals</p>

                <form id="bankDetailsForm">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Bank Name <span style="color:var(--brand-danger);">*</span></label>
                        <input type="text" class="form-control" id="bankName" placeholder="e.g., GTBank" value="{{ $user->bank_name ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Number <span style="color:var(--brand-danger);">*</span></label>
                        <input type="text" class="form-control" id="bankAccount" placeholder="0123456789" value="{{ $user->account_number ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Name <span style="color:var(--brand-danger);">*</span></label>
                        <input type="text" class="form-control" id="bankAccountName" placeholder="John Doe" value="{{ $user->account_name ?? '' }}" required>
                    </div>
                    <button type="submit" class="btn-submit" id="bankDetailsBtn">
                        <span class="btn-text"><i class="fas fa-save"></i> Save Bank Details</span>
                        <i class="fas fa-spinner spinner"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ==========================================
    JAVASCRIPT - COMPLETE WITH FIXED NaN ERRORS
    ========================================== -->
    @php use Carbon\Carbon; @endphp
    <script>
        // ==========================================
        // PRELOADER
        // ==========================================
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            setTimeout(function() { preloader.classList.add('hidden'); }, 800);
        });
        setTimeout(function() {
            const preloader = document.getElementById('preloader');
            if (!preloader.classList.contains('hidden')) preloader.classList.add('hidden');
        }, 5000);

        // ==========================================
        // THEME TOGGLE
        // ==========================================
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        let isDark = false;
        themeToggle.addEventListener('click', () => {
            isDark = !isDark;
            document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
            themeIcon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
        });

        // ==========================================
        // HELPER: Parse Number (Remove commas)
        // ==========================================
        function parseCurrency(value) {
            if (!value && value !== 0) return 0;
            return parseFloat(String(value).replace(/,/g, '')) || 0;
        }

        // ==========================================
        // NAVIGATION
        // ==========================================
        const pageTitles = {
            home: 'Dashboard',
            invest: 'Invest',
            myinvestments: 'My Investments',
            wallet: 'Wallet',
            deposit: 'Deposit',
            withdraw: 'Withdraw',
            team: 'Team',
            affiliate: 'Affiliate Program',
            tasks: 'Missions',
            profile: 'Profile',
            messages: 'Messages',
            about: 'About'
        };

        function navigateTo(page) {
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            const target = document.getElementById('page-' + page);
            if (target) target.classList.add('active');
            document.getElementById('pageTitle').textContent = pageTitles[page] || page;
            document.querySelectorAll('.sidebar-nav a').forEach(a => a.classList.remove('active'));
            document.querySelector('.sidebar-nav a[data-page="' + page + '"]')?.classList.add('active');
            document.querySelectorAll('.mobile-nav .nav-item').forEach(n => n.classList.remove('active'));
            document.querySelector('.mobile-nav .nav-item[data-page="' + page + '"]')?.classList.add('active');
            if (window.innerWidth <= 991) window.scrollTo({ top: 0, behavior: 'smooth' });
            
            if (page === 'tasks') {
                loadTasks();
            }
        }

        // ==========================================
        // TOGGLE BALANCE VISIBILITY
        // ==========================================
        function toggleBalance(elementId, prefix = '') {
            const el = document.getElementById(elementId);
            if (!el) return;

            const originalValue = el.dataset.original || el.textContent.trim();
            
            if (!el.dataset.original) {
                el.dataset.original = originalValue;
            }

            const isHidden = el.dataset.hidden === 'true';

            if (isHidden) {
                el.textContent = el.dataset.original;
                el.dataset.hidden = 'false';
            } else {
                el.dataset.original = el.textContent;
                el.textContent = '••••••';
                el.dataset.hidden = 'true';
            }
        }

        // ==========================================
        // PAYMENT SOURCE SELECTION
        // ==========================================
        let selectedPaymentSource = {};

        function selectPaymentSource(packageId, source) {
            selectedPaymentSource[packageId] = source;
            
            document.querySelectorAll(`.payment-source-btn[data-package="${packageId}"]`).forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.source === source) {
                    btn.classList.add('active');
                }
            });

            const combinedFields = document.getElementById('combinedFields-' + packageId);
            if (combinedFields) {
                combinedFields.style.display = source === 'combined' ? 'block' : 'none';
            }

            if (source === 'combined') {
                updateCombinedAmounts(packageId);
            }
        }

        // ==========================================
        // UPDATE COMBINED AMOUNTS
        // ==========================================
        function updateCombinedAmounts(packageId) {
            const packageCard = document.getElementById('package-' + packageId);
            if (!packageCard) return;

            const walletInput = document.getElementById('walletAmount-' + packageId);
            const earningsInput = document.getElementById('earningsAmount-' + packageId);
            const remainingDisplay = document.getElementById('remainingDisplay-' + packageId);

            if (!walletInput || !earningsInput || !remainingDisplay) return;

            const packagePrice = parseCurrency(packageCard.querySelector('.package-price').textContent);
            const walletBalance = parseCurrency(packageCard.querySelector('[data-source="wallet"] .balance-amount').textContent);
            const earningsBalance = parseCurrency(packageCard.querySelector('[data-source="earnings"] .balance-amount').textContent);

            let walletVal = parseFloat(walletInput.value) || 0;
            let earningsVal = parseFloat(earningsInput.value) || 0;

            if (walletVal > walletBalance) {
                walletInput.value = walletBalance;
                walletVal = walletBalance;
            }

            if (earningsVal > earningsBalance) {
                earningsInput.value = earningsBalance;
                earningsVal = earningsBalance;
            }

            const total = walletVal + earningsVal;
            if (total > packagePrice) {
                if (walletVal >= earningsVal) {
                    walletInput.value = Math.max(0, packagePrice - earningsVal);
                } else {
                    earningsInput.value = Math.max(0, packagePrice - walletVal);
                }
            }

            const remaining = packagePrice - (parseFloat(walletInput.value) || 0) - (parseFloat(earningsInput.value) || 0);
            if (remaining > 0) {
                remainingDisplay.innerHTML = `<span style="color:var(--brand-warning);">⚠️ Remaining: ₦${remaining.toLocaleString()}</span>`;
                remainingDisplay.className = 'remaining-display needs-funding';
            } else {
                remainingDisplay.innerHTML = `<span style="color:var(--brand-success);">✅ Fully funded!</span>`;
                remainingDisplay.className = 'remaining-display fully-funded';
            }
        }

        // ==========================================
        // BUY PACKAGE - FIXED NaN ERROR
        // ==========================================
        function buyPackage(packageId, price, name) {
            const source = selectedPaymentSource[packageId] || 'wallet';
            
            const btn = document.getElementById('investBtn-' + packageId);
            if (btn) {
                btn.classList.add('loading');
                btn.disabled = true;
            }

            let requestData = {
                package_id: packageId,
                payment_source: source
            };

            if (source === 'combined') {
                const walletInput = document.getElementById('walletAmount-' + packageId);
                const earningsInput = document.getElementById('earningsAmount-' + packageId);
                
                if (walletInput && earningsInput) {
                    requestData.wallet_amount = parseFloat(walletInput.value) || 0;
                    requestData.earnings_amount = parseFloat(earningsInput.value) || 0;
                }
            }

            fetch('{{ route("dashboard.invest") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(requestData)
            })
            .then(response => response.json())
            .then(data => {
                if (btn) {
                    btn.classList.remove('loading');
                    btn.disabled = false;
                }

                if (data.success) {
                    // FIXED: Use parseCurrency to remove commas
                    const walletDeducted = parseCurrency(data.wallet_deducted);
                    const earningsDeducted = parseCurrency(data.earnings_deducted);
                    const newBalance = parseCurrency(data.new_balance);
                    const newEarnings = parseCurrency(data.new_earnings);
                    const firstEarning = parseCurrency(data.first_earning);

                    let message = data.message || 'Investment successful!';
                    
                    if (walletDeducted > 0 && earningsDeducted > 0) {
                        message += '<br><br>💰 Paid: ₦' + walletDeducted.toLocaleString() + ' from wallet + ₦' + earningsDeducted.toLocaleString() + ' from earnings';
                    } else if (walletDeducted > 0) {
                        message += '<br><br>💰 Paid: ₦' + walletDeducted.toLocaleString() + ' from wallet';
                    } else if (earningsDeducted > 0) {
                        message += '<br><br>💰 Paid: ₦' + earningsDeducted.toLocaleString() + ' from earnings';
                    }
                    
                    message += '<br><br>💵 New Wallet Balance: <strong>₦' + newBalance.toLocaleString('en', {minimumFractionDigits: 2}) + '</strong>';
                    message += '<br>📈 New Earnings: <strong>₦' + newEarnings.toLocaleString('en', {minimumFractionDigits: 2}) + '</strong>';
                    if (firstEarning > 0) {
                        message += '<br>🎉 First Earning: <strong>₦' + firstEarning.toLocaleString('en', {minimumFractionDigits: 2}) + '</strong>';
                    }
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Investment Successful! 🎉',
                        html: message,
                        timer: 5000,
                        showConfirmButton: true,
                        confirmButtonColor: '#07245D'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Investment Failed',
                        text: data.message || 'An error occurred.',
                        confirmButtonColor: '#07245D'
                    });
                }
            })
            .catch(error => {
                if (btn) {
                    btn.classList.remove('loading');
                    btn.disabled = false;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#07245D'
                });
                console.error('Error:', error);
            });
        }

        // ==========================================
        // MARK NOTIFICATION AS READ
        // ==========================================
        function markAsRead(notificationId) {
            const element = document.querySelector(`.notification-item[data-id="${notificationId}"]`);
            if (!element) return;

            if (!element.classList.contains('unread')) return;

            fetch('{{ route("notifications.mark-read") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ id: notificationId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    element.classList.remove('unread');
                    const statusSpan = element.querySelector('.notif-status');
                    if (statusSpan) {
                        statusSpan.textContent = '✅ Read';
                        statusSpan.className = 'notif-status read';
                    }
                    const hint = element.querySelector('.notif-header:last-child span:last-child');
                    if (hint && hint.textContent.includes('Click to mark as read')) {
                        hint.remove();
                    }
                    const badge = document.querySelector('.sidebar-nav .badge');
                    if (badge) {
                        const count = parseInt(badge.textContent) - 1;
                        if (count > 0) {
                            badge.textContent = count;
                        } else {
                            badge.remove();
                        }
                    }
                }
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
        }

        // ==========================================
        // DEPOSIT - FIXED NaN ERROR
        // ==========================================
        const depositMethodsConfig = {
            opay: { label: 'Phone Number', placeholder: '08012345678', type: 'tel', icon: '📱' },
            monnify: { label: 'Email Address', placeholder: 'you@example.com', type: 'email', icon: '🏦' },
            paga: { label: 'Phone Number', placeholder: '08012345678', type: 'tel', icon: '💳' }
        };

        const depositMethodSelect = document.getElementById('depositMethodSelect');
        const dynamicFieldsContainer = document.getElementById('depositDynamicFields');
        const methodIconPrefix = document.getElementById('methodIconPrefix');

        depositMethodSelect.addEventListener('change', function() {
            const selected = this.value;
            if (selected && depositMethodsConfig[selected]) {
                const config = depositMethodsConfig[selected];
                methodIconPrefix.textContent = config.icon;
                dynamicFieldsContainer.innerHTML = `
                    <div class="form-group">
                        <label class="form-label" id="depositIdentifierLabel">${config.label} <span style="color:var(--brand-danger);">*</span></label>
                        <input type="${config.type}" class="form-control" id="depositIdentifier" placeholder="${config.placeholder}" required>
                        <div class="form-hint">We'll send payment instructions to this ${config.label.toLowerCase()}</div>
                    </div>
                `;
            } else {
                methodIconPrefix.textContent = '💳';
                dynamicFieldsContainer.innerHTML = `
                    <div class="form-group">
                        <label class="form-label" id="depositIdentifierLabel">Phone Number <span style="color:var(--brand-danger);">*</span></label>
                        <input type="tel" class="form-control" id="depositIdentifier" placeholder="08012345678" required>
                        <div class="form-hint">Enter your phone number for payment confirmation</div>
                    </div>
                `;
            }
        });

        document.getElementById('depositForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('depositBtn');
            btn.classList.add('loading');
            btn.disabled = true;

            const method = document.getElementById('depositMethodSelect').value;
            const identifier = document.getElementById('depositIdentifier')?.value || '';
            const amount = document.getElementById('depositAmountPage').value;

            if (!method || !identifier || !amount || parseInt(amount) < 3600) {
                btn.classList.remove('loading');
                btn.disabled = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Input',
                    text: 'Please fill in all fields correctly. Minimum deposit is ₦3,600.',
                    confirmButtonColor: '#07245D'
                });
                return;
            }

            fetch('{{ route("dashboard.deposit") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    method: method,
                    identifier: identifier,
                    amount: parseInt(amount)
                })
            })
            .then(response => response.json())
            .then(data => {
                btn.classList.remove('loading');
                btn.disabled = false;
                if (data.success) {
                    // FIXED: Use parseCurrency
                    const newBalance = parseCurrency(data.new_balance);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Deposit Successful! 💰',
                        html: data.message + '<br><br>💵 New Balance: <strong>₦' + newBalance.toLocaleString('en', {minimumFractionDigits: 2}) + '</strong>',
                        timer: 4000,
                        showConfirmButton: true,
                        confirmButtonColor: '#F6613C'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Deposit Failed',
                        text: data.message,
                        confirmButtonColor: '#07245D'
                    });
                }
            })
            .catch(error => {
                btn.classList.remove('loading');
                btn.disabled = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#07245D'
                });
                console.error('Error:', error);
            });
        });

        // ==========================================
        // WITHDRAWAL - FIXED NaN ERROR
        // ==========================================
        document.getElementById('withdrawPreviewBtn').addEventListener('click', function() {
            const amount = parseFloat(document.getElementById('withdrawAmount').value);
            const bank = document.getElementById('withdrawBank').value.trim();
            const account = document.getElementById('withdrawAccount').value.trim();
            const name = document.getElementById('withdrawName').value.trim();

            if (!amount || amount < 1000) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Amount',
                    text: 'Minimum withdrawal is ₦1,000',
                    confirmButtonColor: '#07245D'
                });
                return;
            }

            if (!bank || !account || !name) {
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Details',
                    text: 'Please fill in all bank details.',
                    confirmButtonColor: '#07245D'
                });
                return;
            }

            const charge = amount * 0.15;
            const netAmount = amount - charge;

            document.getElementById('modalAmount').textContent = '₦' + amount.toLocaleString('en', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('modalCharge').textContent = '₦' + charge.toLocaleString('en', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('modalBank').textContent = bank;
            document.getElementById('modalAccount').textContent = account + ' (' + name + ')';
            document.getElementById('modalNet').textContent = '₦' + netAmount.toLocaleString('en', {minimumFractionDigits: 2, maximumFractionDigits: 2});

            document.getElementById('withdrawalModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        function closeWithdrawalModal() {
            document.getElementById('withdrawalModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.getElementById('confirmWithdrawBtn').addEventListener('click', function() {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

            const amount = document.getElementById('withdrawAmount').value;
            const bank = document.getElementById('withdrawBank').value.trim();
            const account = document.getElementById('withdrawAccount').value.trim();
            const name = document.getElementById('withdrawName').value.trim();

            fetch('{{ route("dashboard.withdraw") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    amount: parseInt(amount),
                    bank_name: bank,
                    account_number: account,
                    account_name: name
                })
            })
            .then(response => response.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> Confirm Withdrawal';
                closeWithdrawalModal();

                if (data.success) {
                    // FIXED: Use parseCurrency
                    const netAmount = parseCurrency(data.net_amount);
                    const charge = parseCurrency(data.charge);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Withdrawal Requested! 💰',
                        html: data.message + '<br><br>💵 Net Amount: <strong>₦' + netAmount.toLocaleString('en', {minimumFractionDigits: 2}) + '</strong><br>⚡ Charge: <strong>₦' + charge.toLocaleString('en', {minimumFractionDigits: 2}) + '</strong>',
                        timer: 5000,
                        showConfirmButton: true,
                        confirmButtonColor: '#F6613C'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Withdrawal Failed',
                        text: data.message || 'An error occurred. Please try again.',
                        confirmButtonColor: '#07245D'
                    });
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> Confirm Withdrawal';
                closeWithdrawalModal();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#07245D'
                });
                console.error('Error:', error);
            });
        });

        document.getElementById('withdrawalModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeWithdrawalModal();
            }
        });

        // ==========================================
        // BANK DETAILS
        // ==========================================
        function openBankDetails() {
            document.getElementById('bankDetailsOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
            document.getElementById('bankName').value = '{{ $user->bank_name ?? '' }}';
            document.getElementById('bankAccount').value = '{{ $user->account_number ?? '' }}';
            document.getElementById('bankAccountName').value = '{{ $user->account_name ?? '' }}';
        }

        function closeBankDetails() {
            document.getElementById('bankDetailsOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.getElementById('bankDetailsForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('bankDetailsBtn');
            btn.classList.add('loading');
            btn.disabled = true;

            const bankName = document.getElementById('bankName').value.trim();
            const accountNumber = document.getElementById('bankAccount').value.trim();
            const accountName = document.getElementById('bankAccountName').value.trim();

            if (!bankName || !accountNumber || !accountName) {
                btn.classList.remove('loading');
                btn.disabled = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Fields',
                    text: 'Please fill in all bank details.',
                    confirmButtonColor: '#07245D'
                });
                return;
            }

            fetch('{{ route("dashboard.bank-details") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    bank_name: bankName,
                    account_number: accountNumber,
                    account_name: accountName
                })
            })
            .then(response => response.json())
            .then(data => {
                btn.classList.remove('loading');
                btn.disabled = false;
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Bank Details Saved!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false,
                        confirmButtonColor: '#F6613C'
                    }).then(() => {
                        closeBankDetails();
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'An error occurred. Please try again.',
                        confirmButtonColor: '#07245D'
                    });
                }
            })
            .catch(error => {
                btn.classList.remove('loading');
                btn.disabled = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#07245D'
                });
                console.error('Error:', error);
            });
        });

        // ==========================================
        // EDIT PROFILE
        // ==========================================
        function openEditProfile() {
            document.getElementById('editProfileOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeEditProfile() {
            document.getElementById('editProfileOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.getElementById('editProfileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('editProfileBtn');
            btn.classList.add('loading');
            btn.disabled = true;

            const formData = {
                name: document.getElementById('editName').value.trim(),
                email: document.getElementById('editEmail').value.trim(),
                phone: document.getElementById('editPhone').value.trim(),
                bank_name: document.getElementById('editBank').value.trim(),
                account_number: document.getElementById('editAccount').value.trim(),
                account_name: document.getElementById('editAccountName').value.trim(),
            };

            const password = document.getElementById('editPassword').value;
            if (password) {
                formData.password = password;
            }

            fetch('{{ route("dashboard.profile") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                btn.classList.remove('loading');
                btn.disabled = false;
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Profile Updated!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false,
                        confirmButtonColor: '#F6613C'
                    }).then(() => {
                        closeEditProfile();
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Update Failed',
                        text: data.message || 'An error occurred. Please try again.',
                        confirmButtonColor: '#07245D'
                    });
                }
            })
            .catch(error => {
                btn.classList.remove('loading');
                btn.disabled = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#07245D'
                });
                console.error('Error:', error);
            });
        });

        // ==========================================
        // TASKS / MISSIONS
        // ==========================================
        function loadTasks() {
            const container = document.getElementById('tasksContainer');
            
            fetch('{{ route("tasks.index") }}', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                const referralCount = data.referral_count || 0;
                document.getElementById('taskReferralCount').textContent = referralCount;

                let html = '';
                const tasks = data.tasks || {};

                Object.values(tasks).forEach(item => {
                    const task = item.task;
                    const isCompleted = item.is_completed;
                    const isClaimed = item.is_claimed;
                    const canClaim = item.can_claim;
                    const progress = item.progress || 0;
                    const target = item.target || 0;
                    const percent = Math.min((progress / target) * 100, 100);

                    let statusClass = 'pending';
                    let statusText = '⏳ In Progress';
                    let statusColor = 'var(--text-light)';
                    
                    if (isClaimed) {
                        statusClass = 'claimed';
                        statusText = '✅ Claimed';
                        statusColor = 'var(--brand-success)';
                    } else if (isCompleted) {
                        statusClass = 'completed';
                        statusText = '🎯 Ready to Claim';
                        statusColor = 'var(--brand-accent)';
                    }

                    html += `
                        <div class="task-card" style="background:var(--bg-white); border-radius:var(--radius); padding:20px; box-shadow:var(--shadow-sm); border:1px solid ${isClaimed ? 'var(--brand-success)' : (isCompleted ? 'var(--brand-accent)' : 'rgba(7,36,93,0.06)')}; transition:var(--transition);">
                            <div class="task-header" style="display:flex; align-items:center; gap:12px; margin-bottom:10px;">
                                <div class="task-icon" style="font-size:32px;">${task.icon || '🎯'}</div>
                                <div>
                                    <div class="task-title" style="font-size:15px; font-weight:700; color:var(--brand-primary);">${task.name}</div>
                                    <div class="task-desc" style="font-size:12px; color:var(--text-light);">${task.description || ''}</div>
                                </div>
                            </div>

                            <div class="task-progress" style="margin:10px 0;">
                                <div class="progress-labels" style="display:flex; justify-content:space-between; font-size:12px; color:var(--text-light); margin-bottom:4px;">
                                    <span>Progress: ${progress}/${target}</span>
                                    <span>${Math.round(percent)}%</span>
                                </div>
                                <div class="progress-bar" style="width:100%; height:8px; background:var(--bg-light); border-radius:8px; overflow:hidden;">
                                    <div class="fill" style="height:100%; width:${percent}%; background:${isClaimed ? 'var(--brand-success)' : (isCompleted ? 'var(--brand-accent)' : 'var(--brand-primary)')}; border-radius:8px; transition:width 0.5s ease;"></div>
                                </div>
                            </div>

                            <div class="task-footer" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-top:10px;">
                                <div>
                                    <span class="reward" style="font-size:20px; font-weight:800; color:var(--brand-accent);">₦${Number(task.reward_amount).toLocaleString()}</span>
                                    <span style="font-size:11px; color:var(--text-light); margin-left:4px;">reward</span>
                                </div>
                                <span class="status ${statusClass}" style="font-size:12px; font-weight:600; color:${statusColor};">${statusText}</span>
                            </div>

                            ${canClaim ? `
                                <button class="btn-claim" onclick="claimTask(${task.id})" style="width:100%; margin-top:12px; padding:10px; border:none; border-radius:8px; background:var(--gradient-accent); color:#fff; font-weight:700; font-size:14px; cursor:pointer; transition:var(--transition); font-family:var(--font);">
                                    <i class="fas fa-gift"></i> Claim Reward
                                </button>
                            ` : ''}

                            ${isClaimed ? `
                                <div class="claimed-badge" style="margin-top:12px; padding:8px; background:rgba(39,174,96,0.08); border-radius:8px; text-align:center; font-size:12px; color:var(--brand-success);">
                                    <i class="fas fa-check-circle"></i> Reward claimed on ${new Date(item.user_task?.claimed_at).toLocaleDateString()}
                                </div>
                            ` : ''}
                        </div>
                    `;
                });

                container.innerHTML = html || `
                    <div class="empty-state" style="grid-column:1/-1; text-align:center; padding:30px 16px;">
                        <div class="empty-icon" style="font-size:48px; margin-bottom:8px; opacity:0.3;">🎯</div>
                        <div class="empty-title" style="font-size:16px; font-weight:700; color:var(--brand-primary);">No Missions Available</div>
                        <div class="empty-text" style="color:var(--text-light); font-size:13px; margin-top:2px;">Check back later for new missions to earn rewards!</div>
                    </div>
                `;
            })
            .catch(error => {
                console.error('Error loading tasks:', error);
                container.innerHTML = `
                    <div class="empty-state" style="grid-column:1/-1; text-align:center; padding:30px 16px;">
                        <div class="empty-icon" style="font-size:48px; margin-bottom:8px; opacity:0.3;">⚠️</div>
                        <div class="empty-title" style="font-size:16px; font-weight:700; color:var(--brand-primary);">Error Loading Missions</div>
                        <div class="empty-text" style="color:var(--text-light); font-size:13px; margin-top:2px;">Please refresh the page and try again.</div>
                    </div>
                `;
            });
        }

        function claimTask(taskId) {
            Swal.fire({
                title: 'Claim Reward?',
                text: 'Are you sure you want to claim this reward?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#F6613C',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Claim it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait while we process your reward.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

                    fetch('/tasks/claim', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ task_id: taskId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // FIXED: Use parseCurrency
                            const newEarnings = parseCurrency(data.new_earnings);
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Reward Claimed! 🎉',
                                html: data.message + '<br><br>💵 New Earnings: <strong>₦' + newEarnings.toLocaleString('en', {minimumFractionDigits: 2}) + '</strong>',
                                timer: 4000,
                                showConfirmButton: true,
                                confirmButtonColor: '#F6613C'
                            }).then(() => {
                                loadTasks();
                                refreshBalances(data.new_earnings);
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Claim Failed',
                                text: data.message || 'An error occurred. Please try again.',
                                confirmButtonColor: '#07245D'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Claim error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: error.message || 'An error occurred. Please try again.',
                            confirmButtonColor: '#07245D'
                        });
                    });
                }
            });
        }

        function claimAllTasks() {
            Swal.fire({
                title: 'Claim All Rewards?',
                text: 'This will claim all available rewards you have earned.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#F6613C',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Claim All!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait while we process all your rewards.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    fetch('{{ route("tasks.claim-all") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // FIXED: Use parseCurrency
                            const newEarnings = parseCurrency(data.new_earnings);
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'All Rewards Claimed! 🎉',
                                html: data.message + '<br><br>💵 New Earnings: <strong>₦' + newEarnings.toLocaleString('en', {minimumFractionDigits: 2}) + '</strong>',
                                timer: 5000,
                                showConfirmButton: true,
                                confirmButtonColor: '#F6613C'
                            }).then(() => {
                                loadTasks();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Claim Failed',
                                text: data.message,
                                confirmButtonColor: '#07245D'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred. Please try again.',
                            confirmButtonColor: '#07245D'
                        });
                        console.error('Error:', error);
                    });
                }
            });
        }

        // ==========================================
        // NEXT EARNING TIMER
        // ==========================================
        function updateNextEarningTimers() {
            const timers = document.querySelectorAll('[id^="timer-"]');
            const now = Math.floor(Date.now() / 1000);
            
            timers.forEach(el => {
                const nextTimestamp = parseInt(el.dataset.next);
                if (!nextTimestamp || isNaN(nextTimestamp)) return;
                
                const diff = nextTimestamp - now;
                
                if (diff <= 0) {
                    el.textContent = '🔔 Processing...';
                    el.style.color = '#F6613C';
                    const investmentId = el.id.replace('timer-', '');
                    if (investmentId && !el.dataset.processing) {
                        el.dataset.processing = 'true';
                        processEarning(investmentId, el);
                    }
                    return;
                }
                
                const hours = Math.floor(diff / 3600);
                const minutes = Math.floor((diff % 3600) / 60);
                const seconds = Math.floor(diff % 60);
                
                let timeString = '';
                if (hours > 0) timeString += `${hours}h `;
                if (minutes > 0 || hours > 0) timeString += `${minutes}m `;
                timeString += `${seconds}s`;
                
                el.textContent = timeString;
                el.style.color = '';
                el.dataset.processing = 'false';
            });

            const mainTimer = document.getElementById('nextEarningCountdown');
            if (mainTimer) {
                const activeInvestments = document.querySelectorAll('[id^="timer-"]');
                if (activeInvestments.length > 0) {
                    let shortest = null;
                    let shortestDiff = Infinity;
                    
                    activeInvestments.forEach(el => {
                        const nextTimestamp = parseInt(el.dataset.next);
                        if (nextTimestamp) {
                            const diff = nextTimestamp - now;
                            if (diff < shortestDiff) {
                                shortestDiff = diff;
                                shortest = el;
                            }
                        }
                    });
                    
                    if (shortest) {
                        mainTimer.textContent = shortest.textContent;
                        mainTimer.style.color = shortestDiff <= 0 ? '#F6613C' : '';
                    } else {
                        mainTimer.textContent = 'No active investments';
                    }
                } else {
                    mainTimer.textContent = 'No active investments';
                }
            }
        }

        // ==========================================
        // PROCESS EARNING
        // ==========================================
        function processEarning(investmentId, timerElement) {
            fetch('{{ route("dashboard.check-earning") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ investment_id: investmentId })
            })
            .then(response => response.json())
            .then(data => {
                delete timerElement.dataset.processing;
                
                if (data.success && data.processed) {
                    const newTimestamp = Math.floor(Date.now() / 1000) + (24 * 3600);
                    timerElement.dataset.next = newTimestamp;
                    timerElement.textContent = '24h 0m 0s';
                    timerElement.style.color = '';
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Earning Credited! 💰',
                        text: `₦${data.amount} has been added to your balance`,
                        timer: 3000,
                        showConfirmButton: false
                    });
                    
                    refreshBalances(data.new_earnings);
                    
                } else if (data.success && !data.processed && data.next_human) {
                    if (data.next_time) {
                        timerElement.dataset.next = data.next_time;
                        timerElement.textContent = data.next_human;
                        timerElement.style.color = '';
                    }
                }
            })
            .catch(error => {
                delete timerElement.dataset.processing;
                console.error('Error processing earning:', error);
                timerElement.textContent = 'Error';
                timerElement.style.color = '#e74c3c';
            });
        }

        // ==========================================
        // REFRESH BALANCES - FIXED
        // ==========================================
        function refreshBalances(newBalance) {
            const balanceElements = document.querySelectorAll('#heroBalanceValue, #walletBalanceValue, #walletHeroBalanceValue, #profileBalanceValue, #totalEarningsValue, #walletTotalEarningsValue, #walletReferralEarningsValue, #walletInvestmentEarningsValue');
            balanceElements.forEach(el => {
                if (newBalance !== undefined) {
                    const parsed = parseCurrency(newBalance);
                    el.textContent = parsed.toLocaleString('en', {minimumFractionDigits: 2});
                } else {
                    fetch('{{ route("dashboard.data") }}')
                        .then(response => response.json())
                        .then(data => {
                            if (data.stats) {
                                const balance = data.stats.wallet_balance || 0;
                                el.textContent = balance.toLocaleString('en', {minimumFractionDigits: 2});
                            }
                        })
                        .catch(error => console.error('Error fetching balance:', error));
                }
            });
        }

        // ==========================================
        // AFFILIATE & TEAM SHARING
        // ==========================================
        function copyReferralLink() {
            const link = '{{ $referralLink }}';
            navigator.clipboard.writeText(link).then(() => {
                Swal.fire({ icon: 'success', title: 'Copied!', text: 'Referral link copied', timer: 1500, showConfirmButton: false, confirmButtonColor: '#F6613C' });
            }).catch(() => {
                const textarea = document.createElement('textarea');
                textarea.value = link;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                Swal.fire({ icon: 'success', title: 'Copied!', text: 'Referral link copied', timer: 1500, showConfirmButton: false, confirmButtonColor: '#F6613C' });
            });
        }

        function shareOnFacebook() {
            const url = encodeURIComponent('{{ $referralLink }}');
            window.open('https://www.facebook.com/sharer/sharer.php?u=' + url, '_blank', 'width=600,height=400');
        }

        function shareOnTwitter() {
            const text = encodeURIComponent('Join Monnified and start earning daily! Get ₦300 welcome bonus! 🚀💰');
            const url = encodeURIComponent('{{ $referralLink }}');
            window.open('https://twitter.com/intent/tweet?text=' + text + '&url=' + url, '_blank', 'width=600,height=400');
        }

        function shareOnWhatsApp() {
            const text = encodeURIComponent('Join Monnified and start earning daily! Get ₦300 welcome bonus! 🚀💰 {{ $referralLink }}');
            window.open('https://wa.me/?text=' + text, '_blank', 'width=600,height=400');
        }

        // ==========================================
        // LOGOUT
        // ==========================================
        function confirmLogout() {
            Swal.fire({
                title: 'Logout?',
                text: 'Are you sure you want to logout?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('logout-form').submit();
            });
        }

        // ==========================================
        // INITIALIZE
        // ==========================================
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.payment-source-btn').forEach(btn => {
                const packageId = btn.dataset.package;
                if (btn.classList.contains('active')) {
                    selectedPaymentSource[packageId] = btn.dataset.source;
                }
            });

            updateNextEarningTimers();
            setInterval(updateNextEarningTimers, 1000);
            setInterval(() => refreshBalances(), 30000);

            console.log('🚀 Monnified Dashboard v12.0 - Auto Earning System Active');
            console.log('💰 Wallet: ₦{{ number_format($stats['wallet_balance'] ?? 0, 2) }}');
            console.log('👥 Referrals: {{ $stats['total_referrals'] ?? 0 }}');
            console.log('📂 My Investments: {{ $activeInvestments->count() }}');
            console.log('🏦 Bank: {{ $user->bank_name ?? 'Not set' }}');
            console.log('🎯 Missions: Ready');
            console.log('🎨 Brand: #07245D, #F6613C');
        });
    </script>

</body>
</html>