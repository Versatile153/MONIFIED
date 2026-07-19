<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <meta name="description" content="Monnified - Nigeria's Premier Daily Earnings Platform. Start earning daily returns on your investments with our secure and transparent platform.">
    <meta name="keywords" content="Monnified, daily earnings, investments, Nigeria, passive income, referral program">
    <meta name="author" content="Monnified">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#07245D">

    <meta property="og:title" content="Monnified - Start Earning Daily">
    <meta property="og:description" content="Nigeria's Premier Daily Earnings Platform. Invest and earn daily returns securely.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="Monnified">
    <meta property="og:locale" content="en_NG">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Monnified - Start Earning Daily">
    <meta name="twitter:description" content="Nigeria's Premier Daily Earnings Platform.">

    <link rel="icon" type="image/png" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💰</text></svg>">
    <link rel="apple-touch-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💰</text></svg>">

    <title>Monnified - Nigeria's Premier Daily Earnings Platform</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        /* ============================================
           ROOT VARIABLES
           ============================================ */
        :root {
            --brand-primary: #07245D;
            --brand-primary-light: #0a3a8a;
            --brand-primary-dark: #051a45;
            --brand-accent: #F6613C;
            --brand-accent-hover: #d94d2a;
            --brand-success: #27ae60;
            --brand-success-light: #d4edda;
            --text-dark: #1a1a2e;
            --text-light: #6b7280;
            --bg-white: #ffffff;
            --bg-light: #f8f9fc;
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
        }

        /* ============================================
           BASE STYLES
           ============================================ */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--font);
            background: var(--bg-white);
            color: var(--text-dark);
            transition: var(--transition);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* --- Watermark --- */
        .watermark-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .watermark-text {
            position: absolute;
            font-size: 120px;
            font-weight: 900;
            color: var(--brand-primary);
            opacity: 0.02;
            letter-spacing: 30px;
            transform: rotate(-15deg);
            font-family: var(--font);
            white-space: nowrap;
            user-select: none;
        }
        .watermark-text:nth-child(1) { top: 5%; right: -30px; }
        .watermark-text:nth-child(2) { bottom: 10%; left: -30px; transform: rotate(12deg); font-size: 80px; }
        .watermark-text:nth-child(3) {
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-5deg);
            font-size: 160px;
            opacity: 0.015;
        }
        .watermark-text:nth-child(4) { top: 25%; left: 10%; transform: rotate(8deg); font-size: 60px; opacity: 0.015; }
        .watermark-text:nth-child(5) { bottom: 30%; right: 10%; transform: rotate(-8deg); font-size: 60px; opacity: 0.015; }

        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }

        /* ============================================
           PRELOADER
           ============================================ */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }
        #preloader.hidden { opacity: 0; visibility: hidden; }
        .preloader-content { text-align: center; color: #fff; }
        .preloader-logo { font-size: 42px; font-weight: 900; letter-spacing: -1px; margin-bottom: 24px; animation: pulseLogo 1.5s ease-in-out infinite; }
        .preloader-logo span { color: var(--brand-accent); }
        .preloader-spinner { width: 50px; height: 50px; margin: 0 auto 16px; position: relative; animation: rotateSpinner 2s linear infinite; }
        .preloader-spinner .circle {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 3px solid transparent;
            border-top-color: var(--brand-accent);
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

        /* ============================================
           SCROLLBAR
           ============================================ */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-light); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--brand-primary); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--brand-primary-light); }
        * { scrollbar-width: thin; scrollbar-color: var(--brand-primary) var(--bg-light); }

        /* ============================================
           BUTTONS
           ============================================ */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 28px;
            border: none;
            border-radius: 12px;
            font-family: var(--font);
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
        .btn-primary { background: var(--gradient-primary); color: #fff; }
        .btn-primary:hover { box-shadow: 0 8px 30px rgba(7,36,93,0.3); }
        .btn-accent { background: var(--gradient-accent); color: #fff; }
        .btn-accent:hover { box-shadow: 0 8px 30px rgba(246,97,60,0.3); }
        .btn-success { background: var(--gradient-success); color: #fff; }
        .btn-outline {
            background: transparent;
            color: var(--brand-primary);
            border: 2px solid var(--brand-primary);
        }
        .btn-outline:hover { background: var(--brand-primary); color: #fff; }
        .btn-white { background: #fff; color: var(--brand-primary); }
        .btn-white:hover { background: var(--bg-light); box-shadow: 0 8px 30px rgba(0,0,0,0.1); }
        .btn-sm { padding: 8px 18px; font-size: 12px; border-radius: 10px; }
        .btn-lg { padding: 16px 36px; font-size: 16px; border-radius: 12px; }

        /* ============================================
           NAVIGATION - Minimal
           ============================================ */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 18px 0;
            transition: var(--transition);
            background: transparent;
        }
        .navbar.scrolled {
            background: var(--bg-white);
            box-shadow: var(--shadow-sm);
            padding: 12px 0;
        }
        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar .logo {
            font-size: 24px;
            font-weight: 900;
            color: #fff;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .navbar .logo span { color: var(--brand-accent); }
        .navbar .logo .logo-icon { font-size: 28px; }
        .navbar.scrolled .logo { color: var(--brand-primary); }

        .navbar .nav-links {
            display: flex;
            align-items: center;
            gap: 36px;
            list-style: none;
        }
        .navbar .nav-links a {
            color: rgba(255,255,255,0.85);
            font-weight: 500;
            font-size: 14px;
            transition: var(--transition);
            position: relative;
        }
        .navbar .nav-links a:hover { color: #fff; }
        .navbar .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--brand-accent);
            transition: var(--transition);
        }
        .navbar .nav-links a:hover::after { width: 100%; }
        .navbar.scrolled .nav-links a { color: var(--text-light); }
        .navbar.scrolled .nav-links a:hover { color: var(--brand-primary); }

        .navbar .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .navbar .nav-actions .btn { font-size: 13px; padding: 8px 20px; }

        /* --- Mobile Navigation - Modern Bottom Tab Bar --- */
        .mobile-nav-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #fff;
            cursor: pointer;
            transition: var(--transition);
            padding: 8px;
        }
        .navbar.scrolled .mobile-nav-toggle { color: var(--brand-primary); }

        /* Modern Bottom Navigation */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--bg-white);
            border-top: 1px solid rgba(7,36,93,0.06);
            padding: 8px 0 12px;
            z-index: 999;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.06);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .bottom-nav .nav-items {
            display: flex;
            justify-content: space-around;
            align-items: center;
            max-width: 500px;
            margin: 0 auto;
        }
        .bottom-nav .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            padding: 4px 8px;
            border: none;
            background: none;
            color: var(--text-light);
            font-family: var(--font);
            font-size: 10px;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            min-width: 44px;
        }
        .bottom-nav .nav-item i {
            font-size: 20px;
            transition: var(--transition);
        }
        .bottom-nav .nav-item.active {
            color: var(--brand-primary);
        }
        .bottom-nav .nav-item.active i {
            transform: scale(1.1);
        }
        .bottom-nav .nav-item .badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--brand-accent);
            color: #fff;
            font-size: 8px;
            padding: 1px 5px;
            border-radius: 10px;
            font-weight: 700;
        }
        .bottom-nav .nav-item.logout-item { color: var(--brand-danger); }

        /* Overlay for mobile menu */
        .mobile-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.4);
            z-index: 998;
            backdrop-filter: blur(4px);
        }
        .mobile-overlay.active { display: block; }

        /* Slide-up mobile menu */
        .mobile-menu-slide {
            display: none;
            position: fixed;
            bottom: -100%;
            left: 0;
            right: 0;
            background: var(--bg-white);
            border-radius: 24px 24px 0 0;
            z-index: 999;
            padding: 24px 20px 32px;
            transition: var(--transition);
            box-shadow: 0 -10px 40px rgba(0,0,0,0.15);
            max-height: 80vh;
            overflow-y: auto;
        }
        .mobile-menu-slide.active {
            bottom: 0;
        }
        .mobile-menu-slide .menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(7,36,93,0.06);
            margin-bottom: 16px;
        }
        .mobile-menu-slide .menu-header .logo {
            font-size: 20px;
            font-weight: 900;
            color: var(--brand-primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .mobile-menu-slide .menu-header .logo span { color: var(--brand-accent); }
        .mobile-menu-slide .menu-header .logo .logo-icon { font-size: 24px; }
        .mobile-menu-slide .menu-header .close-btn {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: var(--text-light);
            padding: 4px;
        }
        .mobile-menu-slide ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .mobile-menu-slide ul a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: var(--radius-sm);
            color: var(--text-dark);
            font-weight: 500;
            transition: var(--transition);
            font-size: 15px;
        }
        .mobile-menu-slide ul a i {
            width: 24px;
            color: var(--brand-accent);
            font-size: 18px;
        }
        .mobile-menu-slide ul a:hover {
            background: rgba(7,36,93,0.06);
            color: var(--brand-primary);
        }
        .mobile-menu-slide .menu-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid rgba(7,36,93,0.06);
        }
        .mobile-menu-slide .menu-actions .btn { width: 100%; border-radius: 12px; }
        .mobile-menu-slide .handle {
            width: 40px;
            height: 4px;
            background: #d1d5db;
            border-radius: 4px;
            margin: 0 auto 16px;
        }

        /* ============================================
           HERO SECTION
           ============================================ */
        .hero {
            min-height: 100vh;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(246,97,60,0.12) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        .hero-content h1 {
            font-size: 52px;
            font-weight: 900;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 16px;
            letter-spacing: -1px;
        }
        .hero-content h1 span { color: var(--brand-accent); }
        .hero-content p {
            font-size: 18px;
            color: rgba(255,255,255,0.8);
            line-height: 1.7;
            margin-bottom: 28px;
            max-width: 500px;
        }
        .hero-content .hero-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .hero-content .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 40px;
            padding-top: 32px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .hero-content .hero-stats .stat h3 {
            font-size: 28px;
            font-weight: 800;
            color: #fff;
        }
        .hero-content .hero-stats .stat p {
            font-size: 13px;
            color: rgba(255,255,255,0.6);
            margin-bottom: 0;
        }

        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .hero-image .hero-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: var(--radius-lg);
            padding: 36px;
            width: 100%;
            max-width: 420px;
            color: #fff;
        }
        .hero-image .hero-card .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .hero-image .hero-card .card-header .badge {
            background: rgba(246,97,60,0.2);
            color: var(--brand-accent);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .hero-image .hero-card .amount {
            font-size: 38px;
            font-weight: 900;
            margin-bottom: 2px;
        }
        .hero-image .hero-card .amount small {
            font-size: 15px;
            font-weight: 400;
            opacity: 0.6;
        }
        .hero-image .hero-card .label {
            font-size: 13px;
            opacity: 0.6;
        }
        .hero-image .hero-card .divider {
            height: 1px;
            background: rgba(255,255,255,0.08);
            margin: 14px 0;
        }
        .hero-image .hero-card .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            font-size: 14px;
        }
        .hero-image .hero-card .row .label { opacity: 0.6; }
        .hero-image .hero-card .row .value { font-weight: 600; }
        .hero-image .hero-card .row .value.positive { color: var(--brand-accent); }
        .hero-image .hero-card .progress-bar {
            width: 100%;
            height: 4px;
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
            margin-top: 8px;
            overflow: hidden;
        }
        .hero-image .hero-card .progress-bar .fill {
            height: 100%;
            width: 6.7%;
            background: var(--brand-accent);
            border-radius: 4px;
        }

        /* ============================================
           SECTION HEADERS
           ============================================ */
        .section-header {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 48px;
        }
        .section-header .tag {
            display: inline-block;
            background: rgba(246,97,60,0.08);
            color: var(--brand-accent);
            padding: 4px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }
        .section-header h2 {
            font-size: 38px;
            font-weight: 800;
            color: var(--brand-primary);
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }
        .section-header p {
            font-size: 16px;
            color: var(--text-light);
            line-height: 1.7;
        }

        /* ============================================
           FEATURES SECTION
           ============================================ */
        .features {
            padding: 80px 0;
            background: var(--bg-white);
            position: relative;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .feature-card {
            background: var(--bg-white);
            border: 1px solid rgba(7,36,93,0.06);
            border-radius: var(--radius);
            padding: 28px 24px;
            transition: var(--transition);
            position: relative;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: var(--brand-accent);
        }
        .feature-card .icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
            background: rgba(7,36,93,0.06);
            color: var(--brand-primary);
        }
        .feature-card .icon.accent { background: rgba(246,97,60,0.08); color: var(--brand-accent); }
        .feature-card .icon.success { background: rgba(39,174,96,0.08); color: var(--brand-success); }
        .feature-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--brand-primary);
            margin-bottom: 6px;
        }
        .feature-card p {
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.6;
        }

        /* ============================================
           INVESTMENT PLANS
           ============================================ */
        .plans {
            padding: 80px 0;
            background: var(--bg-light);
            position: relative;
        }
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .plan-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            padding: 28px 24px;
            text-align: center;
            transition: var(--transition);
            border: 2px solid transparent;
            position: relative;
            box-shadow: var(--shadow-sm);
        }
        .plan-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
        }
        .plan-card.popular {
            border-color: var(--brand-accent);
            transform: scale(1.02);
        }
        .plan-card.popular:hover { transform: scale(1.02) translateY(-6px); }
        .plan-card .popular-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: var(--brand-accent);
            color: #fff;
            padding: 2px 14px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .plan-card .plan-name {
            font-size: 20px;
            font-weight: 800;
            color: var(--brand-primary);
            margin-bottom: 2px;
        }
        .plan-card .plan-sub {
            font-size: 13px;
            color: var(--text-light);
            margin-bottom: 12px;
        }
        .plan-card .plan-price {
            font-size: 36px;
            font-weight: 900;
            color: var(--brand-accent);
        }
        .plan-card .plan-price small {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-light);
        }
        .plan-card .plan-details {
            margin: 14px 0 16px;
            text-align: left;
        }
        .plan-card .plan-details .detail {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid rgba(7,36,93,0.05);
            font-size: 13px;
        }
        .plan-card .plan-details .detail:last-child { border-bottom: none; }
        .plan-card .plan-details .detail .label { color: var(--text-light); }
        .plan-card .plan-details .detail .value { font-weight: 600; color: var(--brand-primary); }
        .plan-card .plan-features {
            list-style: none;
            text-align: left;
            margin: 10px 0 16px;
        }
        .plan-card .plan-features li {
            padding: 4px 0;
            font-size: 13px;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .plan-card .plan-features li i { color: var(--brand-success); font-size: 12px; }
        .plan-card .btn { width: 100%; border-radius: 12px; }

        /* ============================================
           STATS SECTION
           ============================================ */
        .stats-section {
            padding: 60px 0;
            background: var(--gradient-primary);
            color: #fff;
            position: relative;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            text-align: center;
        }
        .stats-grid .stat h3 {
            font-size: 40px;
            font-weight: 900;
        }
        .stats-grid .stat p {
            font-size: 14px;
            opacity: 0.7;
            margin-top: 4px;
        }

        /* ============================================
           REFERRAL PROGRAM
           ============================================ */
        .referral {
            padding: 80px 0;
            background: var(--bg-white);
            position: relative;
        }
        .referral .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        .referral-content h2 {
            font-size: 36px;
            font-weight: 800;
            color: var(--brand-primary);
            margin-bottom: 12px;
        }
        .referral-content h2 span { color: var(--brand-accent); }
        .referral-content p {
            font-size: 16px;
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 16px;
        }
        .referral-content .commission-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: 20px 0;
            max-width: 300px;
        }
        .referral-content .commission-grid .item {
            background: var(--bg-light);
            padding: 16px;
            border-radius: var(--radius-sm);
            text-align: center;
        }
        .referral-content .commission-grid .item .percent {
            font-size: 28px;
            font-weight: 900;
            color: var(--brand-accent);
        }
        .referral-content .commission-grid .item .level {
            font-size: 12px;
            color: var(--text-light);
        }
        .referral-image .card {
            background: var(--bg-white);
            border: 1px solid rgba(7,36,93,0.06);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-md);
            width: 100%;
            max-width: 400px;
        }
        .referral-image .card .link-box {
            background: var(--bg-light);
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            color: var(--brand-primary);
            border: 1px dashed var(--brand-accent);
            word-break: break-all;
            margin: 8px 0 14px;
        }
        .referral-image .card .referral-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .referral-image .card .referral-stats .rs {
            background: var(--bg-light);
            padding: 12px;
            border-radius: var(--radius-sm);
            text-align: center;
        }
        .referral-image .card .referral-stats .rs .num {
            font-size: 20px;
            font-weight: 800;
            color: var(--brand-primary);
        }
        .referral-image .card .referral-stats .rs .lbl {
            font-size: 11px;
            color: var(--text-light);
        }

        /* ============================================
           TESTIMONIALS
           ============================================ */
        .testimonials {
            padding: 80px 0;
            background: var(--bg-light);
            position: relative;
        }
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .testimonial-card {
            background: var(--bg-white);
            padding: 24px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid rgba(7,36,93,0.04);
        }
        .testimonial-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }
        .testimonial-card .stars {
            color: #f59e0b;
            margin-bottom: 8px;
            font-size: 13px;
        }
        .testimonial-card blockquote {
            font-size: 15px;
            line-height: 1.7;
            color: var(--text-dark);
            margin-bottom: 14px;
        }
        .testimonial-card .author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .testimonial-card .author .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
        }
        .testimonial-card .author .info .name {
            font-weight: 600;
            font-size: 14px;
            color: var(--brand-primary);
        }
        .testimonial-card .author .info .role {
            font-size: 12px;
            color: var(--text-light);
        }

        /* ============================================
           FAQ SECTION
           ============================================ */
        .faq {
            padding: 80px 0;
            background: var(--bg-white);
            position: relative;
        }
        .faq-list { max-width: 760px; margin: 0 auto; }
        .faq-item {
            border: 1px solid rgba(7,36,93,0.06);
            border-radius: var(--radius-sm);
            margin-bottom: 10px;
            overflow: hidden;
            transition: var(--transition);
        }
        .faq-item:hover { border-color: rgba(7,36,93,0.12); }
        .faq-item .faq-question {
            width: 100%;
            padding: 16px 20px;
            background: none;
            border: none;
            text-align: left;
            font-family: var(--font);
            font-size: 15px;
            font-weight: 600;
            color: var(--brand-primary);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: var(--transition);
        }
        .faq-item .faq-question:hover { background: rgba(7,36,93,0.02); }
        .faq-item .faq-question .icon { transition: var(--transition); font-size: 14px; }
        .faq-item.active .faq-question .icon { transform: rotate(180deg); }
        .faq-item .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding: 0 20px;
        }
        .faq-item.active .faq-answer {
            max-height: 300px;
            padding: 0 20px 18px;
        }
        .faq-item .faq-answer p {
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.7;
        }

        /* ============================================
           CTA SECTION
           ============================================ */
        .cta {
            padding: 80px 0;
            background: var(--gradient-primary);
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .cta::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(246,97,60,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        .cta h2 {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 12px;
        }
        .cta p {
            font-size: 18px;
            opacity: 0.8;
            margin-bottom: 28px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .cta .cta-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }
        .cta .cta-buttons .btn { border-radius: 12px; }

        /* ============================================
           FOOTER
           ============================================ */
        .footer {
            background: var(--brand-primary-dark);
            color: rgba(255,255,255,0.7);
            padding: 60px 0 30px;
            position: relative;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }
        .footer .brand .logo {
            font-size: 24px;
            font-weight: 900;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }
        .footer .brand .logo span { color: var(--brand-accent); }
        .footer .brand .logo .logo-icon { font-size: 28px; }
        .footer .brand p {
            font-size: 14px;
            line-height: 1.7;
            max-width: 300px;
        }
        .footer h4 {
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .footer ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .footer ul a {
            font-size: 14px;
            transition: var(--transition);
        }
        .footer ul a:hover { color: #fff; }
        .footer .social {
            display: flex;
            gap: 10px;
            margin-top: 12px;
        }
        .footer .social a {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            color: rgba(255,255,255,0.7);
        }
        .footer .social a:hover {
            background: var(--brand-accent);
            border-color: var(--brand-accent);
            color: #fff;
        }
        .footer .bottom {
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13px;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 1024px) {
            .hero .container {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .hero-content p { max-width: 100%; }
            .hero-content .hero-buttons { justify-content: center; }
            .hero-content .hero-stats { justify-content: center; }
            .hero-image .hero-card { max-width: 100%; }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
            .plans-grid { grid-template-columns: repeat(2, 1fr); }
            .testimonials-grid { grid-template-columns: repeat(2, 1fr); }
            .referral .container { grid-template-columns: 1fr; text-align: center; }
            .referral-content .commission-grid { justify-content: center; margin: 20px auto; }
            .referral-image .card { max-width: 100%; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .navbar .nav-links { display: none; }
            .navbar .nav-actions { display: none; }
            .mobile-nav-toggle { display: block; }
            .bottom-nav { display: block; }
            .mobile-menu-slide { display: block; }

            .hero { padding: 100px 0 60px; }
            .hero-content h1 { font-size: 32px; }
            .hero-content .hero-stats { gap: 20px; flex-wrap: wrap; }
            .hero-image .hero-card { padding: 20px; }
            .hero-image .hero-card .amount { font-size: 28px; }
            
            .hero-content .hero-buttons .btn { border-radius: 12px; }
            .hero-content .hero-buttons .btn-lg { padding: 14px 28px; font-size: 15px; }

            .section-header h2 { font-size: 28px; }
            .features-grid { grid-template-columns: 1fr; }
            .plans-grid { grid-template-columns: 1fr; }
            .plan-card.popular { transform: scale(1); }
            .plan-card.popular:hover { transform: translateY(-6px); }
            .testimonials-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .stats-grid .stat h3 { font-size: 28px; }

            .referral-content .commission-grid {
                grid-template-columns: 1fr 1fr;
                max-width: 100%;
            }
            .referral-image .card .referral-stats { grid-template-columns: 1fr 1fr; }

            .footer-grid { grid-template-columns: 1fr; }
            .footer .bottom { flex-direction: column; text-align: center; }

            .cta h2 { font-size: 28px; }
            .cta .cta-buttons .btn { border-radius: 12px; }
            .watermark-text { font-size: 60px !important; }
            .watermark-text:nth-child(3) { font-size: 80px !important; }
        }

        @media (max-width: 480px) {
            .hero-content h1 { font-size: 26px; }
            .hero-content .hero-stats .stat h3 { font-size: 20px; }
            .hero-image .hero-card .amount { font-size: 24px; }
            .hero-content .hero-buttons .btn-lg { padding: 12px 20px; font-size: 13px; }
            .referral-content .commission-grid { grid-template-columns: 1fr 1fr; }
            .referral-image .card .referral-stats { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .stats-grid .stat h3 { font-size: 22px; }
            .bottom-nav .nav-item { font-size: 9px; min-width: 36px; }
            .bottom-nav .nav-item i { font-size: 18px; }
            .watermark-text { font-size: 40px !important; }
            .watermark-text:nth-child(3) { font-size: 60px !important; }
            .mobile-menu-slide .menu-actions .btn { border-radius: 12px; }
        }
    </style>
</head>
<body>

    <!-- ==========================================
    WATERMARK
    ========================================== -->
    <div class="watermark-container">
        <div class="watermark-text">MONNIFIED</div>
        <div class="watermark-text">EARN</div>
        <div class="watermark-text">MONNIFIED</div>
        <div class="watermark-text">INVEST</div>
        <div class="watermark-text">GROW</div>
    </div>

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
    NAVIGATION
    ========================================== -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-icon">💰</span> Monni<span>fied</span>
            </a>
            <ul class="nav-links">
                <li><a href="#features">Features</a></li>
                <li><a href="#plans">Plans</a></li>
                <li><a href="#referral">Referral</a></li>
                <li><a href="#testimonials">Testimonials</a></li>
                <li><a href="#faq">FAQ</a></li>
            </ul>
            <div class="nav-actions">
                <a href="{{ route('login') }}" class="btn btn-white btn-sm">Login</a>
                <a href="{{ route('login') }}" class="btn btn-accent btn-sm">Get Started</a>
            </div>
            <button class="mobile-nav-toggle" id="mobileToggle" aria-label="Toggle menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- ==========================================
    MOBILE OVERLAY
    ========================================== -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- ==========================================
    MOBILE SLIDE-UP MENU
    ========================================== -->
    <div class="mobile-menu-slide" id="mobileMenuSlide">
        <div class="handle"></div>
        <div class="menu-header">
            <div class="logo">
                <span class="logo-icon">💰</span> Monni<span>fied</span>
            </div>
            <button class="close-btn" id="closeMobileMenu">&times;</button>
        </div>
        <ul>
            <li><a href="#features" onclick="closeMobileMenu()"><i class="fas fa-th-large"></i> Features</a></li>
            <li><a href="#plans" onclick="closeMobileMenu()"><i class="fas fa-chart-line"></i> Investment Plans</a></li>
            <li><a href="#referral" onclick="closeMobileMenu()"><i class="fas fa-share-alt"></i> Referral Program</a></li>
            <li><a href="#testimonials" onclick="closeMobileMenu()"><i class="fas fa-comment"></i> Testimonials</a></li>
            <li><a href="#faq" onclick="closeMobileMenu()"><i class="fas fa-question-circle"></i> FAQ</a></li>
        </ul>
        <div class="menu-actions">
            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
            <a href="{{ route('login') }}" class="btn btn-accent">Get Started</a>
        </div>
    </div>

    <!-- ==========================================
    BOTTOM NAVIGATION (Mobile)
    ========================================== -->
    <nav class="bottom-nav" id="bottomNav">
        <div class="nav-items">
            <a href="#home" class="nav-item active" onclick="closeMobileMenu()">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="#features" class="nav-item" onclick="closeMobileMenu()">
                <i class="fas fa-th-large"></i>
                <span>Features</span>
            </a>
            <a href="#plans" class="nav-item" onclick="closeMobileMenu()">
                <i class="fas fa-chart-line"></i>
                <span>Plans</span>
            </a>
            <a href="#referral" class="nav-item" onclick="closeMobileMenu()">
                <i class="fas fa-share-alt"></i>
                <span>Referral</span>
            </a>
            <a href="{{ route('login') }}" class="nav-item">
                <i class="fas fa-user"></i>
                <span>Login</span>
            </a>
        </div>
    </nav>

    <!-- ==========================================
    HERO SECTION
    ========================================== -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>Start Earning <span>Daily</span> Returns on Your Investments</h1>
                <p>Nigeria's Premier Daily Earnings Platform. Invest securely and earn daily returns with transparent, automated systems.</p>
                <div class="hero-buttons">
                    <a href="{{ route('login') }}" class="btn btn-accent btn-lg">
                        <i class="fas fa-rocket"></i> Get Started
                    </a>
                    <a href="#plans" class="btn btn-white btn-lg">
                        <i class="fas fa-chart-line"></i> View Plans
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <h3>₦50M+</h3>
                        <p>Total Invested</p>
                    </div>
                    <div class="stat">
                        <h3>5,000+</h3>
                        <p>Active Users</p>
                    </div>
                    <div class="stat">
                        <h3>98.5%</h3>
                        <p>Payout Rate</p>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <div class="hero-card">
                    <div class="card-header">
                        <span class="badge">Active Investment</span>
                        <span><i class="fas fa-check-circle" style="color:var(--brand-success);"></i> Earning Daily</span>
                    </div>
                    <div class="amount">₦1,050 <small>/ day</small></div>
                    <div class="label">Monni Starter • 60 Days</div>
                    <div class="divider"></div>
                    <div class="row">
                        <span class="label">Invested</span>
                        <span class="value">₦15,000</span>
                    </div>
                    <div class="row">
                        <span class="label">Total Earned</span>
                        <span class="value positive">₦4,200</span>
                    </div>
                    <div class="row">
                        <span class="label">Progress</span>
                        <span class="value">4/60 Days</span>
                    </div>
                    <div class="progress-bar">
                        <div class="fill"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
    FEATURES SECTION
    ========================================== -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header">
                <span class="tag">Why Monnified</span>
                <h2>Built for Your Financial Growth</h2>
                <p>We provide a secure, transparent, and automated platform to help you grow your wealth through daily earnings.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon accent"><i class="fas fa-coins"></i></div>
                    <h3>Daily Earnings</h3>
                    <p>Earn returns every 24 hours automatically. No manual claims needed — your earnings are credited instantly.</p>
                </div>
                <div class="feature-card">
                    <div class="icon success"><i class="fas fa-shield-alt"></i></div>
                    <h3>Secure & Transparent</h3>
                    <p>Your investments are protected with advanced security protocols. All transactions are fully transparent.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <h3>Referral Program</h3>
                    <p>Earn up to 20% commission on your referrals. Build your team and earn from multiple levels.</p>
                </div>
                <div class="feature-card">
                    <div class="icon accent"><i class="fas fa-wallet"></i></div>
                    <h3>Easy Withdrawals</h3>
                    <p>Withdraw your earnings directly to your bank account. Processed daily at midnight.</p>
                </div>
                <div class="feature-card">
                    <div class="icon success"><i class="fas fa-layer-group"></i></div>
                    <h3>13 Investment Plans</h3>
                    <p>Choose from a wide variety of investment packages ranging from ₦3,000 to ₦1,000,000.</p>
                </div>
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-headset"></i></div>
                    <h3>24/7 Support</h3>
                    <p>Our dedicated support team is always available to help you with any questions or concerns.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
    INVESTMENT PLANS
    ========================================== -->
    <section class="plans" id="plans">
        <div class="container">
            <div class="section-header">
                <span class="tag">Investment Plans</span>
                <h2>Choose Your Plan</h2>
                <p>Select from 13 carefully crafted plans starting from ₦3,000 to ₦1,000,000.</p>
            </div>
            <div class="plans-grid">
                <!-- Plan 1 - Starter -->
                <div class="plan-card">
                    <div class="plan-name">Monni Starter</div>
                    <div class="plan-sub">Begin your investment journey</div>
                    <div class="plan-price">₦3,000 <small>/ plan</small></div>
                    <div class="plan-details">
                        <div class="detail"><span class="label">Daily Return</span><span class="value">₦1,050</span></div>
                        <div class="detail"><span class="label">Duration</span><span class="value">60 Days</span></div>
                        <div class="detail"><span class="label">Total Return</span><span class="value">₦63,000</span></div>
                        <div class="detail"><span class="label">ROI</span><span class="value">2,000%</span></div>
                    </div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check-circle"></i> Instant activation</li>
                        <li><i class="fas fa-check-circle"></i> Auto earnings every 24hrs</li>
                        <li><i class="fas fa-check-circle"></i> Capital protected</li>
                    </ul>
                    <a href="{{ route('login') }}" class="btn btn-primary">Get Started</a>
                </div>

                <!-- Plan 2 - Popular -->
                <div class="plan-card popular">
                    <span class="popular-badge">🔥 Popular</span>
                    <div class="plan-name">Monni Gold</div>
                    <div class="plan-sub">Maximize your earnings</div>
                    <div class="plan-price">₦15,000 <small>/ plan</small></div>
                    <div class="plan-details">
                        <div class="detail"><span class="label">Daily Return</span><span class="value">₦5,250</span></div>
                        <div class="detail"><span class="label">Duration</span><span class="value">60 Days</span></div>
                        <div class="detail"><span class="label">Total Return</span><span class="value">₦315,000</span></div>
                        <div class="detail"><span class="label">ROI</span><span class="value">2,000%</span></div>
                    </div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check-circle"></i> Instant activation</li>
                        <li><i class="fas fa-check-circle"></i> Auto earnings every 24hrs</li>
                        <li><i class="fas fa-check-circle"></i> Capital protected</li>
                        <li><i class="fas fa-check-circle"></i> Priority support</li>
                    </ul>
                    <a href="{{ route('login') }}" class="btn btn-accent">Get Started</a>
                </div>

                <!-- Plan 3 - Premium -->
                <div class="plan-card">
                    <div class="plan-name">Monni Elite</div>
                    <div class="plan-sub">Elite investment experience</div>
                    <div class="plan-price">₦100,000 <small>/ plan</small></div>
                    <div class="plan-details">
                        <div class="detail"><span class="label">Daily Return</span><span class="value">₦35,000</span></div>
                        <div class="detail"><span class="label">Duration</span><span class="value">60 Days</span></div>
                        <div class="detail"><span class="label">Total Return</span><span class="value">₦2,100,000</span></div>
                        <div class="detail"><span class="label">ROI</span><span class="value">2,000%</span></div>
                    </div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check-circle"></i> Instant activation</li>
                        <li><i class="fas fa-check-circle"></i> Auto earnings every 24hrs</li>
                        <li><i class="fas fa-check-circle"></i> Capital protected</li>
                        <li><i class="fas fa-check-circle"></i> VIP support</li>
                        <li><i class="fas fa-check-circle"></i> Exclusive bonuses</li>
                    </ul>
                    <a href="{{ route('login') }}" class="btn btn-primary">Get Started</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
    STATS SECTION
    ========================================== -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat">
                    <h3 id="statUsers">5,000+</h3>
                    <p>Active Users</p>
                </div>
                <div class="stat">
                    <h3 id="statInvested">₦50M+</h3>
                    <p>Total Invested</p>
                </div>
                <div class="stat">
                    <h3 id="statPayout">₦35M+</h3>
                    <p>Total Payouts</p>
                </div>
                <div class="stat">
                    <h3 id="statDaily">₦500K+</h3>
                    <p>Daily Earnings</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
    REFERRAL PROGRAM
    ========================================== -->
    <section class="referral" id="referral">
        <div class="container">
            <div class="referral-content">
                <span class="tag" style="display:inline-block; background:rgba(246,97,60,0.08); color:var(--brand-accent); padding:4px 16px; border-radius:20px; font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:12px;">Referral Program</span>
                <h2>Earn More with <span>Referrals</span></h2>
                <p>Share your referral link and earn commissions on every investment made by your referrals. Build your team and earn from multiple levels.</p>
                <div class="commission-grid">
                    <div class="item">
                        <div class="percent">20%</div>
                        <div class="level">Level 1</div>
                    </div>
                    <div class="item">
                        <div class="percent">2%</div>
                        <div class="level">Level 2</div>
                    </div>
                    <div class="item">
                        <div class="percent">1%</div>
                        <div class="level">Level 3</div>
                    </div>
                </div>
                <a href="{{ route('login') }}" class="btn btn-accent">
                    <i class="fas fa-share-alt"></i> Start Referring Today
                </a>
            </div>
            <div class="referral-image">
                <div class="card">
                    <h4 style="color:var(--brand-primary); font-size:18px; margin-bottom:4px;">🔗 Your Referral Link</h4>
                    <p style="font-size:13px; color:var(--text-light); margin-bottom:8px;">Share this link and earn commissions</p>
                    <div class="link-box">https://monnified.com/register?ref=JVVZTBIC</div>
                    <div class="referral-stats">
                        <div class="rs">
                            <div class="num">12</div>
                            <div class="lbl">Total Referrals</div>
                        </div>
                        <div class="rs">
                            <div class="num">₦6,200</div>
                            <div class="lbl">Referral Earnings</div>
                        </div>
                        <div class="rs">
                            <div class="num">8</div>
                            <div class="lbl">Level 1</div>
                        </div>
                        <div class="rs">
                            <div class="num">3</div>
                            <div class="lbl">Level 2</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
    TESTIMONIALS
    ========================================== -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-header">
                <span class="tag">Testimonials</span>
                <h2>What Our Users Say</h2>
                <p>Real stories from real people who have grown their wealth with Monnified.</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <blockquote>"Monnified has completely changed my financial life. I've been earning daily returns consistently for 3 months now."</blockquote>
                    <div class="author">
                        <div class="avatar">CA</div>
                        <div class="info">
                            <div class="name">Chioma Adebayo</div>
                            <div class="role">Lagos, Nigeria</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <blockquote>"The referral program is amazing! I've earned over ₦50,000 just from referring friends and family."</blockquote>
                    <div class="author">
                        <div class="avatar">JO</div>
                        <div class="info">
                            <div class="name">John Okonkwo</div>
                            <div class="role">Abuja, Nigeria</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <blockquote>"I was skeptical at first, but Monnified exceeded my expectations. The daily earnings are consistent and withdrawals are always on time."</blockquote>
                    <div class="author">
                        <div class="avatar">FA</div>
                        <div class="info">
                            <div class="name">Folake Adeyemi</div>
                            <div class="role">Port Harcourt, Nigeria</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
    FAQ SECTION
    ========================================== -->
    <section class="faq" id="faq">
        <div class="container">
            <div class="section-header">
                <span class="tag">FAQ</span>
                <h2>Frequently Asked Questions</h2>
                <p>Find answers to the most common questions about Monnified.</p>
            </div>
            <div class="faq-list">
                <div class="faq-item active">
                    <button class="faq-question">
                        What is Monnified?
                        <span class="icon"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="faq-answer">
                        <p>Monnified is Nigeria's Premier Daily Earnings Platform. We provide a secure and transparent investment platform where you can earn daily returns on your investments.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        How do I start investing?
                        <span class="icon"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="faq-answer">
                        <p>Simply create an account, choose your investment plan, and make a deposit. Your investment will start earning daily returns within 24 hours.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        How do I withdraw my earnings?
                        <span class="icon"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="faq-answer">
                        <p>You can request a withdrawal from your dashboard. Withdrawals are processed daily at midnight and sent directly to your registered bank account.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        Is my investment secure?
                        <span class="icon"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="faq-answer">
                        <p>Yes! We use advanced security protocols to protect your investments and personal information. All transactions are fully transparent and encrypted.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        How does the referral program work?
                        <span class="icon"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="faq-answer">
                        <p>Share your referral link with friends and family. You earn 20% commission on Level 1 referrals, 2% on Level 2, and 1% on Level 3 investments.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        What are the investment plans available?
                        <span class="icon"><i class="fas fa-chevron-down"></i></span>
                    </button>
                    <div class="faq-answer">
                        <p>We offer 13 investment plans ranging from ₦3,000 (Monni Starter) to ₦1,000,000 (Monni Legacy). Each plan offers daily returns with a 60-day duration.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
    CTA SECTION
    ========================================== -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Start Earning Daily?</h2>
            <p>Join thousands of Nigerians already earning daily returns on their investments. Get started today!</p>
            <div class="cta-buttons">
                <a href="{{ route('login') }}" class="btn btn-accent btn-lg">
                    <i class="fas fa-rocket"></i> Create Account
                </a>
                <a href="#plans" class="btn btn-white btn-lg">
                    <i class="fas fa-chart-line"></i> View Plans
                </a>
            </div>
        </div>
    </section>

    <!-- ==========================================
    FOOTER
    ========================================== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="brand">
                    <div class="logo">
                        <span class="logo-icon">💰</span> Monni<span>fied</span>
                    </div>
                    <p>Nigeria's Premier Daily Earnings Platform. Invest securely and earn daily returns with transparent, automated systems.</p>
                    <div class="social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Telegram"><i class="fab fa-telegram-plane"></i></a>
                    </div>
                </div>
                <div>
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#plans">Investment Plans</a></li>
                        <li><a href="#referral">Referral Program</a></li>
                        <li><a href="#faq">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="mailto:support@monnified.com">support@monnified.com</a></li>
                        <li><a href="tel:+2341234567890">+234 123 456 7890</a></li>
                        <li><span style="font-size:14px;">Lagos, Nigeria</span></li>
                    </ul>
                </div>
            </div>
            <div class="bottom">
                <span>&copy; 2026 Monnified. All rights reserved.</span>
                <span>Made with <i class="fas fa-heart" style="color:var(--brand-accent);"></i> in Nigeria</span>
            </div>
        </div>
    </footer>

    <!-- ==========================================
    JAVASCRIPT
    ========================================== -->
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
        // NAVBAR SCROLL
        // ==========================================
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // ==========================================
        // MOBILE SLIDE-UP MENU
        // ==========================================
        const mobileToggle = document.getElementById('mobileToggle');
        const closeMobileBtn = document.getElementById('closeMobileMenu');
        const mobileMenu = document.getElementById('mobileMenuSlide');
        const mobileOverlay = document.getElementById('mobileOverlay');

        function openMobileMenu() {
            mobileMenu.classList.add('active');
            mobileOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileMenu.classList.remove('active');
            mobileOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        mobileToggle.addEventListener('click', openMobileMenu);
        closeMobileBtn.addEventListener('click', closeMobileMenu);
        mobileOverlay.addEventListener('click', closeMobileMenu);

        // Close mobile menu on link click
        document.querySelectorAll('.mobile-menu-slide ul a').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });

        // ==========================================
        // BOTTOM NAV ACTIVE STATE
        // ==========================================
        const bottomNavItems = document.querySelectorAll('.bottom-nav .nav-item');
        bottomNavItems.forEach(item => {
            item.addEventListener('click', function(e) {
                bottomNavItems.forEach(n => n.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Update bottom nav on scroll
        const sections = document.querySelectorAll('section[id]');
        window.addEventListener('scroll', function() {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                if (window.scrollY >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });
            bottomNavItems.forEach(item => {
                item.classList.remove('active');
                const href = item.getAttribute('href');
                if (href && href === '#' + current) {
                    item.classList.add('active');
                }
                if (current === 'home' && href === '#home') {
                    item.classList.add('active');
                }
            });
        });

        // ==========================================
        // FAQ ACCORDION
        // ==========================================
        document.querySelectorAll('.faq-item .faq-question').forEach(button => {
            button.addEventListener('click', function() {
                const item = this.parentElement;
                const isActive = item.classList.contains('active');

                document.querySelectorAll('.faq-item').forEach(faq => {
                    faq.classList.remove('active');
                });

                if (!isActive) {
                    item.classList.add('active');
                }
            });
        });

        // ==========================================
        // SMOOTH SCROLL
        // ==========================================
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // ==========================================
        // STATS COUNTER
        // ==========================================
        function animateCounters() {
            const statsSection = document.querySelector('.stats-section');
            if (!statsSection) return;

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counters = document.querySelectorAll('.stats-grid .stat h3');
                        counters.forEach(counter => {
                            const text = counter.textContent;
                            const num = parseInt(text.replace(/[₦,KM+]/g, ''));
                            if (num) {
                                let current = 0;
                                const increment = Math.ceil(num / 50);
                                const duration = 2000;
                                const stepTime = duration / 50;

                                const timer = setInterval(() => {
                                    current += increment;
                                    if (current >= num) {
                                        current = num;
                                        clearInterval(timer);
                                    }
                                    counter.textContent = text.replace(/\d+/, current);
                                }, stepTime);
                            }
                        });
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });

            observer.observe(statsSection);
        }

        document.addEventListener('DOMContentLoaded', animateCounters);

        // ==========================================
        // CONSOLE
        // ==========================================
        console.log('🚀 Welcome to Monnified!');
        console.log('💰 Nigeria\'s Premier Daily Earnings Platform');
        console.log('📈 13 Investment Plans Available');
        console.log('🏦 Start earning today at monnified.com');
    </script>

</body>
</html>