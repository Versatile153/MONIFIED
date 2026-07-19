<!DOCTYPE html>
<html lang="en">
<head>
    <!-- ===== META TAGS ===== -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <meta name="description" content="Monnified - Nigeria's Premier Daily Earnings Platform. Start earning daily with secure investments and referral bonuses.">
    <meta name="keywords" content="Monnified, earnings, daily income, Nigeria, investment, referral, wealth, financial freedom">
    <meta name="author" content="Monnified">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#07245D">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ===== OPEN GRAPH / FACEBOOK META TAGS ===== -->
    <meta property="og:title" content="Monnified - Start Earning Daily | Nigeria's Premier Platform">
    <meta property="og:description" content="Join Monnified and start earning daily in Naira. Secure investments, referral bonuses, and team rewards. Grow your wealth with us!">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Monnified">
    <meta property="og:locale" content="en_NG">

    <!-- ===== TWITTER CARD META TAGS ===== -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Monnified - Start Earning Daily | Nigeria's Premier Platform">
    <meta name="twitter:description" content="Join Monnified and start earning daily in Naira. Secure investments, referral bonuses, and team rewards.">
    <meta name="twitter:site" content="@monnified">
    <meta name="twitter:creator" content="@monnified">

    <!-- ===== FAVICON ===== -->
    <link rel="icon" type="image/png" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💰</text></svg>">
    <link rel="apple-touch-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💰</text></svg>">

    <title>Monnified - Login & Register | Start Earning Daily in Nigeria</title>

    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        /* ======================================== */
        /* ===== CUSTOM SCROLLBAR ===== */
        /* ======================================== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-light);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
            transition: var(--transition);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-light);
        }

        /* Firefox Scrollbar */
        * {
            scrollbar-width: thin;
            scrollbar-color: var(--primary) var(--bg-light);
        }

        /* ======================================== */
        /* ===== PRELOADER ===== */
        /* ======================================== */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #07245D, #051a45);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }

        #preloader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .preloader-content {
            text-align: center;
            color: #fff;
        }

        .preloader-logo {
            font-size: 48px;
            font-weight: 900;
            font-family: 'Poppins', sans-serif;
            letter-spacing: -1px;
            margin-bottom: 30px;
            animation: pulseLogo 1.5s ease-in-out infinite;
        }

        .preloader-logo span {
            color: #F15E39;
        }

        .preloader-spinner {
            width: 60px;
            height: 60px;
            margin: 0 auto 20px;
            position: relative;
            animation: rotateSpinner 2s linear infinite;
        }

        .preloader-spinner .circle {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 4px solid transparent;
            border-top-color: #F15E39;
            animation: spinCircle 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
        }

        .preloader-spinner .circle:nth-child(2) {
            animation-delay: -0.4s;
            border-top-color: #ffffff;
        }

        .preloader-spinner .circle:nth-child(3) {
            animation-delay: -0.8s;
            border-top-color: #4a7bc4;
        }

        .preloader-text {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 300;
            opacity: 0.8;
            letter-spacing: 2px;
            animation: pulseText 2s ease-in-out infinite;
        }

        .preloader-progress {
            width: 200px;
            height: 3px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            margin: 20px auto 0;
            overflow: hidden;
        }

        .preloader-progress .bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #F15E39, #ffffff);
            border-radius: 3px;
            animation: progressBar 2s ease-in-out forwards;
        }

        @keyframes rotateSpinner {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes spinCircle {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulseLogo {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        @keyframes pulseText {
            0%, 100% {
                opacity: 0.8;
            }
            50% {
                opacity: 0.4;
            }
        }

        @keyframes progressBar {
            0% {
                width: 0%;
            }
            30% {
                width: 30%;
            }
            60% {
                width: 65%;
            }
            90% {
                width: 85%;
            }
            100% {
                width: 100%;
            }
        }

        .preloader-dots {
            display: flex;
            gap: 10px;
            margin: 15px 0;
            justify-content: center;
        }

        .preloader-dots .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #F15E39;
            animation: dotBounce 1.4s ease-in-out infinite both;
        }

        .preloader-dots .dot:nth-child(1) {
            animation-delay: -0.32s;
        }
        .preloader-dots .dot:nth-child(2) {
            animation-delay: -0.16s;
        }
        .preloader-dots .dot:nth-child(3) {
            animation-delay: 0s;
        }

        @keyframes dotBounce {
            0%, 80%, 100% {
                transform: scale(0);
                opacity: 0.3;
            }
            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* ======================================== */
        /* ===== CSS VARIABLES & RESET ===== */
        /* ======================================== */
        :root {
            --primary: #07245D;
            --primary-dark: #051a45;
            --primary-light: #0a3a8a;
            --accent: #F15E39;
            --accent-hover: #d94d2a;
            --success: #27ae60;
            --danger: #e74c3c;
            --warning: #f39c12;
            --text-dark: #1a1a2e;
            --text-light: #6b7280;
            --bg-light: #edf3fb;
            --bg-white: #ffffff;
            --shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
            --border-radius: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --font: 'Poppins', sans-serif;
            --input-bg: #f8fafc;
            --gradient-accent: linear-gradient(135deg, #F15E39, #d94d2a);
        }

        /* Dark Mode Variables */
        [data-theme="dark"] {
            --primary: #4a7bc4;
            --primary-dark: #1a2a4a;
            --primary-light: #6a9be4;
            --bg-light: #0a0e1a;
            --bg-white: #141828;
            --text-dark: #e8edf5;
            --text-light: #a0aec0;
            --shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            --border-color: #2a3a5a;
            --input-bg: #1a2240;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font);
            background: var(--bg-light);
            color: var(--text-dark);
            transition: var(--transition);
            min-height: 100vh;
            overflow-x: hidden;
            width: 100%;
            opacity: 0;
            animation: fadeInBody 0.6s ease 0.3s forwards;
        }

        @keyframes fadeInBody {
            to {
                opacity: 1;
            }
        }

        /* ======================================== */
        /* ===== THEME TOGGLE ===== */
        /* ======================================== */
        .theme-toggle {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 1000;
            background: var(--bg-white);
            border: 2px solid var(--primary);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 22px;
            color: var(--primary);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .theme-toggle:hover {
            transform: scale(1.1) rotate(20deg);
            box-shadow: 0 8px 30px rgba(7, 36, 93, 0.25);
        }

        /* ======================================== */
        /* ===== BACK TO HOME BUTTON ===== */
        /* ======================================== */
        .back-home {
            position: fixed;
            top: 25px;
            left: 25px;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: var(--bg-white);
            border: 2px solid var(--primary);
            border-radius: 50px;
            color: var(--primary);
            font-family: var(--font);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .back-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(7, 36, 93, 0.25);
            background: var(--primary);
            color: #fff;
        }

        .back-home i {
            font-size: 16px;
        }

        /* Mobile: Only Icon */
        .back-home .back-text {
            display: inline;
        }

        /* ======================================== */
        /* ===== MOBILE BRAND HEADER ===== */
        /* ======================================== */
        .mobile-brand {
            display: none;
            text-align: center;
            padding: 30px 20px 25px;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .mobile-brand::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .mobile-brand .brand-content {
            position: relative;
            z-index: 2;
            color: #fff;
        }

        .mobile-brand .brand-content .big-logo {
            font-size: 42px;
            font-weight: 900;
            letter-spacing: -1px;
            line-height: 1.1;
            margin-bottom: 8px;
            font-family: var(--font);
        }

        .mobile-brand .brand-content .big-logo span {
            color: var(--accent);
        }

        .mobile-brand .brand-content .tagline {
            font-size: 16px;
            font-weight: 300;
            opacity: 0.9;
            line-height: 1.5;
            margin-bottom: 12px;
            font-family: var(--font);
        }

        .mobile-brand .brand-content .stats-mini {
            display: flex;
            justify-content: center;
            gap: 25px;
            font-size: 13px;
            opacity: 0.8;
            flex-wrap: wrap;
            font-family: var(--font);
        }

        .mobile-brand .brand-content .stats-mini span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .mobile-brand .brand-content .stats-mini i {
            color: var(--accent);
        }

        .mobile-brand .brand-content .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 12px;
            padding: 8px 16px;
            background: rgba(255,255,255,0.12);
            border-radius: 50px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            font-family: var(--font);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255,255,255,0.06);
        }

        .mobile-brand .brand-content .back-link:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-1px);
        }

        .mobile-brand .brand-content .back-link .back-text {
            display: inline;
        }

        .mobile-brand .watermark-mobile {
            position: absolute;
            font-size: 80px;
            font-weight: 900;
            color: #fff;
            opacity: 0.04;
            pointer-events: none;
            right: -20px;
            bottom: -20px;
            transform: rotate(-15deg);
            letter-spacing: 10px;
            font-family: var(--font);
        }

        /* ======================================== */
        /* ===== DESKTOP LAYOUT ===== */
        /* ======================================== */
        .desktop-layout {
            display: flex;
            min-height: 100vh;
            align-items: stretch;
            width: 100%;
        }

        .desktop-layout .image-side {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        .desktop-layout .image-side::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .desktop-layout .image-side .watermark-left {
            position: absolute;
            font-size: 100px;
            font-weight: 900;
            color: #fff;
            opacity: 0.04;
            pointer-events: none;
            letter-spacing: 15px;
            font-family: var(--font);
            z-index: 1;
        }

        .desktop-layout .image-side .watermark-left.wm1 {
            top: 15%;
            right: -20px;
            transform: rotate(-12deg);
        }

        .desktop-layout .image-side .watermark-left.wm2 {
            bottom: 15%;
            left: -20px;
            transform: rotate(12deg);
            font-size: 70px;
        }

        .desktop-layout .image-side .watermark-left.wm3 {
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-5deg);
            font-size: 140px;
            opacity: 0.025;
        }

        .desktop-layout .image-side .content {
            position: relative;
            z-index: 2;
            color: #fff;
            max-width: 480px;
            text-align: center;
        }

        .desktop-layout .image-side .content .big-logo {
            font-size: 72px;
            font-weight: 900;
            letter-spacing: -2px;
            line-height: 1.1;
            margin-bottom: 20px;
            font-family: var(--font);
        }

        .desktop-layout .image-side .content .big-logo span {
            color: var(--accent);
        }

        .desktop-layout .image-side .content .tagline {
            font-size: 22px;
            font-weight: 300;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 30px;
            font-family: var(--font);
        }

        .desktop-layout .image-side .content .tagline .sub {
            font-size: 16px;
            opacity: 0.6;
            display: block;
            margin-top: 4px;
            font-weight: 300;
        }

        .desktop-layout .image-side .content .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 50px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            font-family: var(--font);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255,255,255,0.08);
            margin-top: 8px;
        }

        .desktop-layout .image-side .content .back-link:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .desktop-layout .image-side .content .back-link i {
            font-size: 14px;
        }

        .desktop-layout .image-side .content .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .desktop-layout .image-side .content .stats .stat {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            padding: 20px 15px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: var(--transition);
        }

        .desktop-layout .image-side .content .stats .stat:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-3px);
        }

        .desktop-layout .image-side .content .stats .stat .number {
            font-size: 28px;
            font-weight: 800;
            color: var(--accent);
            font-family: var(--font);
        }

        .desktop-layout .image-side .content .stats .stat .label {
            font-size: 14px;
            opacity: 0.7;
            margin-top: 4px;
            font-family: var(--font);
            font-weight: 300;
        }

        /* ======================================== */
        /* ===== FORM SIDE ===== */
        /* ======================================== */
        .desktop-layout .form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: var(--bg-white);
            min-height: 100vh;
            position: relative;
        }

        .desktop-layout .form-side .watermark-right {
            position: absolute;
            font-size: 80px;
            font-weight: 900;
            color: var(--primary);
            opacity: 0.04;
            pointer-events: none;
            letter-spacing: 12px;
            font-family: var(--font);
            z-index: 0;
        }

        .desktop-layout .form-side .watermark-right.wm1 {
            top: 10%;
            right: 10%;
            transform: rotate(-10deg);
        }

        .desktop-layout .form-side .watermark-right.wm2 {
            bottom: 10%;
            left: 10%;
            transform: rotate(10deg);
            font-size: 60px;
        }

        .desktop-layout .form-side .card {
            max-width: 520px;
            width: 100%;
            margin: 0;
            padding: 50px 45px;
            position: relative;
            z-index: 1;
            background: var(--bg-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* ======================================== */
        /* ===== TABS ===== */
        /* ======================================== */
        .tabs {
            display: flex;
            justify-content: space-between;
            margin-bottom: 35px;
            position: relative;
            gap: 10px;
            background: var(--bg-light);
            padding: 6px;
            border-radius: 16px;
        }

        .tabs button {
            background: none;
            border: none;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            color: var(--text-light);
            padding: 12px 20px;
            transition: var(--transition);
            font-family: var(--font);
            flex: 1;
            text-align: center;
            border-radius: 12px;
            position: relative;
        }

        .tabs button.active {
            background: var(--bg-white);
            color: var(--primary);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .tabs button:hover {
            color: var(--text-dark);
        }

        /* ======================================== */
        /* ===== LOGIN OPTIONS ===== */
        /* ======================================== */
        .login-options {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            background: var(--bg-light);
            padding: 5px;
            border-radius: 12px;
        }

        .login-options button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 10px;
            font-family: var(--font);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            background: transparent;
            color: var(--text-light);
        }

        .login-options button.active {
            background: var(--bg-white);
            color: var(--primary);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .login-options button:hover {
            color: var(--text-dark);
        }

        .login-options button i {
            margin-right: 6px;
        }

        /* ======================================== */
        /* ===== FORM ELEMENTS ===== */
        /* ======================================== */
        .form-group {
            margin-bottom: 22px;
        }

        .form-group .input-wrapper {
            display: flex;
            align-items: center;
            border: 2px solid #e8ecf1;
            border-radius: 14px;
            background: var(--input-bg);
            transition: var(--transition);
            overflow: hidden;
        }

        .form-group .input-wrapper:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(241, 94, 57, 0.15);
            background: var(--bg-white);
        }

        .form-group .input-wrapper .input-icon {
            padding: 0 0 0 18px;
            color: var(--text-light);
            font-size: 16px;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .form-group .input-wrapper:focus-within .input-icon {
            color: var(--accent);
        }

        .form-group .input-wrapper .country-code {
            padding: 16px 0 16px 18px;
            font-size: 16px;
            color: var(--text-dark);
            font-weight: 600;
            border-right: 2px solid #e8ecf1;
            min-width: 75px;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            background: transparent;
            font-family: var(--font);
        }

        .form-group .input-wrapper .country-code i {
            font-size: 12px;
            color: var(--text-light);
        }

        .form-group .input-wrapper input {
            flex: 1;
            padding: 16px 18px;
            border: none;
            background: transparent;
            font-size: 16px;
            color: var(--text-dark);
            outline: none;
            font-family: var(--font);
            width: 100%;
            min-width: 0;
            font-weight: 400;
        }

        .form-group .input-wrapper input::placeholder {
            color: var(--text-light);
            font-size: 15px;
            font-weight: 300;
        }

        .form-group .input-wrapper .toggle-password {
            padding: 0 18px 0 0;
            color: var(--text-light);
            font-size: 18px;
            cursor: pointer;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .form-group .input-wrapper .toggle-password:hover {
            color: var(--accent);
        }

        /* ===== PASSWORD STRENGTH ===== */
        .password-strength {
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .password-strength .strength-bar {
            flex: 1;
            height: 5px;
            background: #e8ecf1;
            border-radius: 5px;
            overflow: hidden;
            min-width: 80px;
        }

        .password-strength .strength-bar .fill {
            height: 100%;
            width: 0;
            border-radius: 5px;
            transition: var(--transition);
        }

        .password-strength .strength-text {
            font-size: 13px;
            font-weight: 600;
            min-width: 80px;
            font-family: var(--font);
        }

        .password-strength .strength-text.weak {
            color: var(--danger);
        }
        .password-strength .strength-text.medium {
            color: var(--warning);
        }
        .password-strength .strength-text.strong {
            color: var(--success);
        }
        .password-strength .strength-text.very-strong {
            color: #2ecc71;
        }

        .password-requirements {
            margin-top: 12px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 20px;
        }

        .password-requirements .req {
            font-size: 13px;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
            font-family: var(--font);
        }

        .password-requirements .req i {
            font-size: 14px;
            width: 18px;
            color: var(--text-light);
            transition: var(--transition);
        }

        .password-requirements .req.valid {
            color: var(--success);
        }

        .password-requirements .req.valid i {
            color: var(--success);
        }

        /* ===== BUTTON ===== */
        .btn-submit {
            width: 100%;
            padding: 18px;
            background: var(--gradient-accent);
            border: none;
            border-radius: 50px;
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
            font-family: var(--font);
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(241, 94, 57, 0.35);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit.loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .btn-submit .spinner {
            display: none;
            animation: spin 0.8s linear infinite;
        }

        .btn-submit.loading .spinner {
            display: inline-block;
        }

        .btn-submit.loading .btn-text {
            display: none;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ===== FOOTER ===== */
        .form-footer {
            margin-top: 22px;
            text-align: center;
        }

        .form-footer a {
            color: var(--primary);
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: var(--transition);
            display: inline-block;
            padding: 4px 8px;
            font-family: var(--font);
        }

        .form-footer a:hover {
            color: var(--accent);
            text-decoration: underline;
        }

        .form-footer .divider {
            color: var(--text-light);
            margin: 0 12px;
        }

        /* ======================================== */
        /* ===== EARNINGS TICKER ===== */
        /* ======================================== */
        .earnings-ticker {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            padding: 16px 22px;
            border-radius: 16px;
            margin-top: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            overflow: hidden;
        }

        .earnings-ticker::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(100%);
            }
        }

        .earnings-ticker .label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            z-index: 1;
            font-family: var(--font);
        }

        .earnings-ticker .label i {
            font-size: 18px;
        }

        .earnings-ticker .amount {
            color: #fff;
            font-size: 24px;
            font-weight: 800;
            font-family: 'Courier New', monospace;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .earnings-ticker .amount .live-dot {
            width: 10px;
            height: 10px;
            background: #2ecc71;
            border-radius: 50%;
            animation: pulse-dot 1.5s ease-in-out infinite;
            display: inline-block;
        }

        @keyframes pulse-dot {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.4;
                transform: scale(0.8);
            }
        }

        /* ======================================== */
        /* ===== SOCIAL SHARING BUTTONS ===== */
        /* ======================================== */
        .social-share {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .social-share a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            color: #fff;
            font-size: 18px;
            transition: var(--transition);
            text-decoration: none;
        }

        .social-share a:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .social-share .facebook {
            background: #1877f2;
        }
        .social-share .twitter {
            background: #000000;
        }
        .social-share .whatsapp {
            background: #25d366;
        }
        .social-share .linkedin {
            background: #0a66c2;
        }
        .social-share .telegram {
            background: #0088cc;
        }

        .social-share .share-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 50px;
            background: var(--bg-light);
            color: var(--text-light);
            font-size: 13px;
            font-weight: 500;
            font-family: var(--font);
        }

        /* ======================================== */
        /* ===== RESPONSIVE ===== */
        /* ======================================== */
        @media (max-width: 991px) {
            .back-home {
                top: 15px;
                left: 15px;
                padding: 10px 12px;
                z-index: 1001;
                border-radius: 50%;
                width: 44px;
                height: 44px;
                justify-content: center;
            }
            
            .back-home .back-text {
                display: none !important;
            }
            
            .back-home i {
                font-size: 18px;
                margin: 0;
            }
            
            .theme-toggle {
                top: 15px;
                right: 15px;
                width: 44px;
                height: 44px;
                font-size: 18px;
                z-index: 1001;
            }
            
            .mobile-brand {
                display: block;
            }

            .desktop-layout .image-side {
                display: none;
            }

            .desktop-layout .form-side {
                padding: 0;
                background: transparent;
                min-height: auto;
                width: 100%;
            }

            .desktop-layout .form-side .watermark-right {
                display: none;
            }

            .desktop-layout .form-side .card {
                max-width: 560px;
                width: 100%;
                margin: 10px auto 30px;
                padding: 35px 28px;
                position: relative;
                z-index: 2;
                border-radius: 24px;
                overflow: hidden;
            }

            .tabs button {
                font-size: 16px;
                padding: 10px 16px;
            }

            .login-options button {
                font-size: 13px;
                padding: 8px;
            }

            .form-group .input-wrapper input {
                font-size: 15px;
                padding: 14px 16px;
            }

            .form-group .input-wrapper .country-code {
                font-size: 15px;
                padding: 14px 0 14px 16px;
                min-width: 65px;
            }

            .btn-submit {
                font-size: 17px;
                padding: 16px;
            }

            .password-requirements {
                grid-template-columns: 1fr;
            }

            .earnings-ticker {
                padding: 14px 18px;
                margin-top: 24px;
            }

            .social-share a {
                width: 38px;
                height: 38px;
                font-size: 15px;
            }
            
            .mobile-brand .brand-content .back-link .back-text {
                display: inline !important;
            }
        }

        @media (max-width: 480px) {
            .back-home {
                top: 10px;
                left: 10px;
                padding: 8px 10px;
                width: 38px;
                height: 38px;
            }
            
            .back-home i {
                font-size: 16px;
            }
            
            .theme-toggle {
                top: 10px;
                right: 10px;
                width: 38px;
                height: 38px;
                font-size: 16px;
            }
            
            .mobile-brand {
                padding: 25px 16px 20px;
            }

            .mobile-brand .brand-content .big-logo {
                font-size: 32px;
            }

            .mobile-brand .brand-content .tagline {
                font-size: 14px;
            }

            .mobile-brand .brand-content .stats-mini {
                font-size: 11px;
                gap: 15px;
            }

            .desktop-layout .form-side .card {
                padding: 24px 16px;
                border-radius: 20px;
                margin: 8px 14px 25px;
            }

            .tabs {
                padding: 4px;
                border-radius: 12px;
                margin-bottom: 20px;
            }

            .tabs button {
                font-size: 14px;
                padding: 8px 12px;
                border-radius: 10px;
            }

            .login-options {
                gap: 6px;
                padding: 4px;
                border-radius: 10px;
                margin-bottom: 20px;
            }

            .login-options button {
                font-size: 12px;
                padding: 8px 6px;
                border-radius: 8px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-group .input-wrapper {
                border-radius: 12px;
            }

            .form-group .input-wrapper input {
                font-size: 14px;
                padding: 12px 14px;
            }

            .form-group .input-wrapper .country-code {
                font-size: 14px;
                padding: 12px 0 12px 14px;
                min-width: 55px;
            }

            .form-group .input-wrapper .input-icon {
                padding: 0 0 0 14px;
                font-size: 14px;
            }

            .btn-submit {
                font-size: 15px;
                padding: 14px;
                border-radius: 40px;
            }

            .form-footer a {
                font-size: 13px;
            }

            .earnings-ticker {
                padding: 12px 14px;
                border-radius: 12px;
                margin-top: 18px;
            }

            .earnings-ticker .amount {
                font-size: 17px;
            }

            .password-strength {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }

            .password-requirements .req {
                font-size: 12px;
            }

            .social-share a {
                width: 34px;
                height: 34px;
                font-size: 13px;
            }

            .social-share .share-label {
                font-size: 11px;
                padding: 6px 14px;
            }
            
            .mobile-brand .brand-content .back-link .back-text {
                display: none !important;
            }
            
            .mobile-brand .brand-content .back-link {
                padding: 8px 12px;
                border-radius: 50%;
                width: 38px;
                height: 38px;
                justify-content: center;
            }
            
            .mobile-brand .brand-content .back-link i {
                margin: 0;
                font-size: 16px;
            }
        }

        /* ======================================== */
        /* ===== UTILITY ===== */
        /* ======================================== */
        .d-none {
            display: none !important;
        }

        .text-center {
            text-align: center;
        }

        .text-danger {
            color: var(--danger);
        }

        .text-success {
            color: var(--success);
        }

        .mt-2 {
            margin-top: 12px;
        }

        .mb-2 {
            margin-bottom: 12px;
        }

        /* Alert messages */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-family: var(--font);
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        [data-theme="dark"] .alert-success {
            background: #1a3a2a;
            color: #8fdf9f;
            border-color: #2a5a3a;
        }

        [data-theme="dark"] .alert-danger {
            background: #3a1a1a;
            color: #df8f8f;
            border-color: #5a2a2a;
        }

        /* ======================================== */
        /* ===== SWEET ALERT OVERRIDES ===== */
        /* ======================================== */
        .swal2-popup {
            border-radius: 16px !important;
            font-family: var(--font) !important;
        }

        .swal2-confirm {
            background: var(--gradient-accent) !important;
            border-radius: 50px !important;
            padding: 12px 32px !important;
            font-weight: 600 !important;
            font-family: var(--font) !important;
        }

        .swal2-cancel {
            border-radius: 50px !important;
            font-family: var(--font) !important;
        }
    </style>
</head>

<body>

    <!-- ======================================== -->
    <!-- ===== PRELOADER ===== */
    <!-- ======================================== -->
    <div id="preloader">
        <div class="preloader-content">
            <div class="preloader-logo">
                Monni<span>fied</span>
            </div>
            <div class="preloader-spinner">
                <div class="circle"></div>
                <div class="circle"></div>
                <div class="circle"></div>
            </div>
            <div class="preloader-dots">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
            <div class="preloader-text">Loading...</div>
            <div class="preloader-progress">
                <div class="bar"></div>
            </div>
        </div>
    </div>

    <!-- ===== BACK TO HOME BUTTON ===== -->
    <a href="{{ route('home') }}" class="back-home" aria-label="Back to Home">
        <i class="fas fa-arrow-left"></i>
        <span class="back-text">Back</span>
    </a>

    <!-- ===== THEME TOGGLE ===== -->
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
        <i class="fas fa-moon" id="themeIcon"></i>
    </button>

    <!-- ======================================== -->
    <!-- ===== MOBILE BRAND HEADER ===== -->
    <!-- ======================================== -->
    <div class="mobile-brand">
        <div class="watermark-mobile">MONNIFIED</div>
        <div class="brand-content">
            <div class="big-logo">
                Monni<span>fied</span>
            </div>
            <div class="tagline">
                Nigeria's Premier Daily Earnings Platform
                <span style="display:block; font-size:13px; opacity:0.6; margin-top:2px;">Secure • Reliable • Profitable</span>
            </div>
            <div class="stats-mini">
                <span><i class="fas fa-users"></i> 5K+ Users</span>
                <span><i class="fas fa-naira-sign"></i> 2.4M+ Paid</span>
                <span><i class="fas fa-chart-line"></i> ₦15K Daily</span>
            </div>
            <a href="{{ route('home') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span class="back-text">Back</span>
            </a>
        </div>
    </div>

    <!-- ======================================== -->
    <!-- ===== DESKTOP LAYOUT ===== -->
    <!-- ======================================== -->
    <div class="desktop-layout">

        <!-- ===== LEFT IMAGE SIDE ===== -->
        <div class="image-side">
            <div class="watermark-left wm1">MONNIFIED</div>
            <div class="watermark-left wm2">EARN</div>
            <div class="watermark-left wm3">₦</div>

            <div class="content">
                <div class="big-logo">
                    Monni<span>fied</span>
                </div>
                <div class="tagline">
                    Nigeria's Premier Daily Earnings Platform
                    <span class="sub">Secure • Reliable • Profitable</span>
                </div>

                <a href="{{ route('home') }}" class="back-link">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>

                <div class="stats">
                    <div class="stat">
                        <div class="number">₦2.4M+</div>
                        <div class="label">Total Paid Out</div>
                    </div>
                    <div class="stat">
                        <div class="number">5K+</div>
                        <div class="label">Active Users</div>
                    </div>
                    <div class="stat">
                        <div class="number">₦15K</div>
                        <div class="label">Avg. Daily Earnings</div>
                    </div>
                </div>

                <div class="earnings-ticker" style="margin-top: 40px; background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.12);">
                    <div class="label">
                        <i class="fas fa-chart-line"></i> Live Earnings
                    </div>
                    <div class="amount">
                        <span class="live-dot"></span>
                        <span class="naira-sign">₦</span>
                        <span id="desktopEarnings">0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== RIGHT FORM SIDE ===== -->
        <div class="form-side">
            <div class="watermark-right wm1">MONNIFIED</div>
            <div class="watermark-right wm2">EARN</div>

            <div class="card" id="mainCard">

                <!-- Display Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @foreach($errors->all() as $error)
                                <li><i class="fas fa-times-circle" style="margin-right: 6px;"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- ===== TABS ===== -->
                <div class="tabs">
                    <button class="active" id="loginTab" onclick="switchTab('login')">
                        <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i> Login
                    </button>
                    <button id="registerTab" onclick="switchTab('register')">
                        <i class="fas fa-user-plus" style="margin-right: 8px;"></i> Register
                    </button>
                </div>

                <!-- ======================================== -->
                <!-- ===== LOGIN FORM ===== -->
                <!-- ======================================== -->
                <form id="loginForm" method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Login Options: Phone / Email -->
                    <div class="login-options">
                        <button type="button" class="active" id="loginPhoneTab" onclick="switchLoginMethod('phone')">
                            <i class="fas fa-phone"></i> Phone
                        </button>
                        <button type="button" id="loginEmailTab" onclick="switchLoginMethod('email')">
                            <i class="fas fa-envelope"></i> Email
                        </button>
                    </div>

                    <!-- Phone Login Field -->
                    <div class="form-group" id="loginPhoneGroup">
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-phone-alt"></i></span>
                            <span class="country-code">
                                +234 <i class="fas fa-chevron-down"></i>
                            </span>
                            <input type="tel" name="phone" placeholder="08012345678" id="loginPhone" value="{{ old('phone') }}" required maxlength="10" autocomplete="tel">
                            <small style="font-size: 11px; color: var(--text-light); padding-right: 12px;">10 digits</small>
                        </div>
                    </div>

                    <!-- Email Login Field -->
                    <div class="form-group d-none" id="loginEmailGroup">
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" placeholder="Email Address" id="loginEmail" value="{{ old('email') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" placeholder="Password" id="loginPassword" required>
                            <span class="toggle-password" onclick="togglePassword('loginPassword')">
                                <i class="fas fa-eye-slash"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="loginBtn">
                        <span class="btn-text"><i class="fas fa-arrow-right" style="margin-right: 8px;"></i> Login</span>
                        <i class="fas fa-spinner spinner"></i>
                    </button>

                    <div class="form-footer">
                        <a href="{{ route('password.request') }}">Forgot Password?</a>
                        <span class="divider">|</span>
                        <a href="#" onclick="switchTab('register')">Create Account</a>
                        <span class="divider">|</span>
                        <a href="{{ route('home') }}">Home</a>
                    </div>
                </form>

                <!-- ======================================== -->
                <!-- ===== REGISTER FORM ===== -->
                <!-- ======================================== -->
                <form id="registerForm" method="POST" action="{{ route('register') }}" class="d-none">
                    @csrf

                    <div class="form-group">
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-user"></i></span>
                            <input type="text" name="name" placeholder="Full Name" id="registerName" value="{{ old('name') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-phone-alt"></i></span>
                            <span class="country-code">
                                +234 <i class="fas fa-chevron-down"></i>
                            </span>
                            <input type="tel" name="phone" placeholder="08012345678" id="registerPhone" value="{{ old('phone') }}" required maxlength="10" autocomplete="tel">
                            <small style="font-size: 11px; color: var(--text-light); padding-right: 12px;">10 digits</small>
                        </div>
                        <small style="color: var(--text-light); font-size: 12px; display: block; margin-top: 4px;">
                            <i class="fas fa-info-circle"></i> Enter 10 digits (e.g., 08012345678)
                        </small>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" placeholder="Email Address" id="registerEmail" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" placeholder="Create Password" id="registerPassword" oninput="checkPasswordStrength(this.value)" required minlength="8">
                            <span class="toggle-password" onclick="togglePassword('registerPassword')">
                                <i class="fas fa-eye-slash"></i>
                            </span>
                        </div>

                        <div class="password-strength" id="strengthContainer">
                            <div class="strength-bar">
                                <div class="fill" id="strengthFill"></div>
                            </div>
                            <span class="strength-text" id="strengthText">Weak</span>
                        </div>

                        <div class="password-requirements" id="requirements">
                            <span class="req" id="reqLength"><i class="fas fa-circle"></i> Min 8 characters</span>
                            <span class="req" id="reqUpper"><i class="fas fa-circle"></i> Uppercase letter</span>
                            <span class="req" id="reqLower"><i class="fas fa-circle"></i> Lowercase letter</span>
                            <span class="req" id="reqNumber"><i class="fas fa-circle"></i> Number</span>
                            <span class="req" id="reqSpecial"><i class="fas fa-circle"></i> Special character</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-check-circle"></i></span>
                            <input type="password" name="password_confirmation" placeholder="Confirm Password" id="registerConfirm" oninput="checkPasswordMatch()" required minlength="8">
                            <span class="toggle-password" onclick="togglePassword('registerConfirm')">
                                <i class="fas fa-eye-slash"></i>
                            </span>
                        </div>
                        <small id="matchMessage" style="color: var(--text-light); font-size: 13px; margin-top: 4px; display: block; font-family: var(--font);"></small>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="fas fa-ticket-alt"></i></span>
                            <input type="text" name="referral_code" placeholder="Referral Code (Optional)" id="inviteCode" value="{{ old('referral_code') ?? request()->get('ref') }}">
                        </div>
                        <small style="color: var(--text-light); font-size: 12px; display: block; margin-top: 4px;">
                            <i class="fas fa-info-circle"></i> Enter a referral code if you have one
                        </small>
                    </div>

                    <button type="submit" class="btn-submit" id="registerBtn">
                        <span class="btn-text"><i class="fas fa-user-plus" style="margin-right: 8px;"></i> Create Account</span>
                        <i class="fas fa-spinner spinner"></i>
                    </button>

                    <div class="form-footer">
                        <a href="#" onclick="switchTab('login')">I already have an account</a>
                        <span class="divider">|</span>
                        <a href="{{ route('home') }}">Home</a>
                    </div>
                </form>

                <!-- ===== SOCIAL SHARING ===== -->
                <div class="social-share">
                    <span class="share-label">
                        <i class="fas fa-share-alt"></i> Share
                    </span>
                    <a href="#" class="facebook" onclick="shareOnFacebook(event)" title="Share on Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="twitter" onclick="shareOnTwitter(event)" title="Share on Twitter">
                        <i class="fab fa-x-twitter"></i>
                    </a>
                    <a href="#" class="whatsapp" onclick="shareOnWhatsApp(event)" title="Share on WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="#" class="linkedin" onclick="shareOnLinkedIn(event)" title="Share on LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="telegram" onclick="shareOnTelegram(event)" title="Share on Telegram">
                        <i class="fab fa-telegram-plane"></i>
                    </a>
                </div>

                <!-- ===== EARNINGS TICKER (Mobile) ===== -->
                <div class="earnings-ticker" id="mobileTicker">
                    <div class="label">
                        <i class="fas fa-chart-line"></i> Daily Earnings
                    </div>
                    <div class="amount">
                        <span class="live-dot"></span>
                        <span class="naira-sign">₦</span>
                        <span id="mobileEarnings">0</span>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- ======================================== -->
    <!-- ===== SCRIPTS ===== -->
    <!-- ======================================== -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // ======================================== */
        // ===== PRELOADER ===== */
        // ======================================== */
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            setTimeout(function() {
                preloader.classList.add('hidden');
            }, 800);
        });

        // Fallback: hide preloader after 5 seconds if not loaded
        setTimeout(function() {
            const preloader = document.getElementById('preloader');
            if (!preloader.classList.contains('hidden')) {
                preloader.classList.add('hidden');
            }
        }, 5000);

        // ======================================== */
        // ===== THEME TOGGLE ===== */
        // ======================================== */
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        let isDark = false;

        themeToggle.addEventListener('click', () => {
            isDark = !isDark;
            document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
            themeIcon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
        });

        // ======================================== */
        // ===== TAB SWITCHING ===== */
        // ======================================== */
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const loginTab = document.getElementById('loginTab');
        const registerTab = document.getElementById('registerTab');

        function switchTab(tab) {
            if (tab === 'login') {
                loginForm.classList.remove('d-none');
                registerForm.classList.add('d-none');
                loginTab.classList.add('active');
                registerTab.classList.remove('active');
                switchLoginMethod('phone');
            } else {
                loginForm.classList.add('d-none');
                registerForm.classList.remove('d-none');
                registerTab.classList.add('active');
                loginTab.classList.remove('active');
            }
        }

        // ======================================== */
        // ===== LOGIN METHOD SWITCHING ===== */
        // ======================================== */
        const loginPhoneGroup = document.getElementById('loginPhoneGroup');
        const loginEmailGroup = document.getElementById('loginEmailGroup');
        const loginPhoneTab = document.getElementById('loginPhoneTab');
        const loginEmailTab = document.getElementById('loginEmailTab');
        const loginPhone = document.getElementById('loginPhone');
        const loginEmail = document.getElementById('loginEmail');

        function switchLoginMethod(method) {
            if (method === 'phone') {
                loginPhoneGroup.classList.remove('d-none');
                loginEmailGroup.classList.add('d-none');
                loginPhoneTab.classList.add('active');
                loginEmailTab.classList.remove('active');
                loginPhone.required = true;
                loginEmail.required = false;
                loginEmail.removeAttribute('name');
                loginPhone.setAttribute('name', 'phone');
            } else {
                loginPhoneGroup.classList.add('d-none');
                loginEmailGroup.classList.remove('d-none');
                loginEmailTab.classList.add('active');
                loginPhoneTab.classList.remove('active');
                loginPhone.required = false;
                loginEmail.required = true;
                loginPhone.removeAttribute('name');
                loginEmail.setAttribute('name', 'email');
            }
        }

        // ======================================== */
        // ===== PHONE NUMBER VALIDATION & FORMATTING ===== */
        // ======================================== */

        function formatPhoneNumber(phone) {
            if (!phone) return '';
            
            let cleaned = phone.replace(/[\s\-\(\)\+]/g, '');
            
            if (cleaned.startsWith('234')) {
                cleaned = cleaned.substring(3);
            } else if (cleaned.startsWith('0')) {
                cleaned = cleaned.substring(1);
            }
            
            if (cleaned.length > 10) {
                cleaned = cleaned.slice(-10);
            }
            
            return cleaned;
        }

        function validatePhoneInput(input) {
            let value = input.value.replace(/\D/g, '');
            
            if (value.startsWith('234')) {
                value = value.substring(3);
            } else if (value.startsWith('0')) {
                value = value.substring(1);
            }
            
            if (value.length > 10) {
                value = value.slice(0, 10);
            }
            
            input.value = value;
            input.dataset.cleanPhone = value;
            
            return value;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const phoneInputs = document.querySelectorAll('input[type="tel"]');
            
            phoneInputs.forEach(function(input) {
                input.addEventListener('input', function() {
                    validatePhoneInput(this);
                });
                
                input.addEventListener('blur', function() {
                    const value = validatePhoneInput(this);
                    if (value && value.length !== 10) {
                        this.style.borderColor = '#f39c12';
                    } else if (value && value.length === 10) {
                        this.style.borderColor = '#27ae60';
                    }
                });
                
                input.addEventListener('focus', function() {
                    this.style.borderColor = '';
                });
                
                if (input.value) {
                    validatePhoneInput(input);
                }
            });
        });

        // ======================================== */
        // ===== PASSWORD TOGGLE ===== */
        // ======================================== */
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = input.parentElement.querySelector('.toggle-password i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye-slash';
            }
        }

        // ======================================== */
        // ===== PASSWORD STRENGTH ===== */
        // ======================================== */
        function checkPasswordStrength(password) {
            const fill = document.getElementById('strengthFill');
            const text = document.getElementById('strengthText');

            const reqs = {
                length: password.length >= 8,
                upper: /[A-Z]/.test(password),
                lower: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
            };

            document.getElementById('reqLength').className = 'req' + (reqs.length ? ' valid' : '');
            document.getElementById('reqUpper').className = 'req' + (reqs.upper ? ' valid' : '');
            document.getElementById('reqLower').className = 'req' + (reqs.lower ? ' valid' : '');
            document.getElementById('reqNumber').className = 'req' + (reqs.number ? ' valid' : '');
            document.getElementById('reqSpecial').className = 'req' + (reqs.special ? ' valid' : '');

            document.querySelectorAll('#requirements .req i').forEach((el, i) => {
                const keys = ['length', 'upper', 'lower', 'number', 'special'];
                el.className = reqs[keys[i]] ? 'fas fa-check-circle' : 'fas fa-circle';
            });

            const score = Object.values(reqs).filter(Boolean).length;
            let strength = 'Weak';
            let color = '#e74c3c';
            let width = '20%';

            if (score <= 2) {
                strength = 'Weak';
                color = '#e74c3c';
                width = '25%';
            } else if (score === 3) {
                strength = 'Medium';
                color = '#f39c12';
                width = '50%';
            } else if (score === 4) {
                strength = 'Strong';
                color = '#27ae60';
                width = '75%';
            } else if (score === 5) {
                strength = 'Very Strong';
                color = '#2ecc71';
                width = '100%';
            }

            fill.style.width = width;
            fill.style.background = color;
            text.textContent = strength;
            text.className = 'strength-text ' + strength.toLowerCase().replace(' ', '-');

            checkPasswordMatch();
        }

        // ======================================== */
        // ===== PASSWORD MATCH ===== */
        // ======================================== */
        function checkPasswordMatch() {
            const pass = document.getElementById('registerPassword').value;
            const confirm = document.getElementById('registerConfirm').value;
            const msg = document.getElementById('matchMessage');

            if (!confirm) {
                msg.textContent = '';
                return;
            }

            if (pass === confirm) {
                msg.textContent = '✓ Passwords match';
                msg.style.color = '#27ae60';
            } else {
                msg.textContent = '✗ Passwords do not match';
                msg.style.color = '#e74c3c';
            }
        }

        // ======================================== */
        // ===== SOCIAL SHARING FUNCTIONS ===== */
        // ======================================== */
        const shareUrl = encodeURIComponent(window.location.href);
        const shareText = encodeURIComponent('Join Monnified - Nigeria\'s Premier Daily Earnings Platform! Start earning daily with secure investments. Get ₦300 welcome bonus! 🚀💰');

        function shareOnFacebook(e) {
            e.preventDefault();
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${shareUrl}`, '_blank', 'width=600,height=400');
        }

        function shareOnTwitter(e) {
            e.preventDefault();
            window.open(`https://twitter.com/intent/tweet?text=${shareText}&url=${shareUrl}`, '_blank', 'width=600,height=400');
        }

        function shareOnWhatsApp(e) {
            e.preventDefault();
            window.open(`https://wa.me/?text=${shareText}%20${shareUrl}`, '_blank', 'width=600,height=400');
        }

        function shareOnLinkedIn(e) {
            e.preventDefault();
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${shareUrl}`, '_blank', 'width=600,height=400');
        }

        function shareOnTelegram(e) {
            e.preventDefault();
            window.open(`https://t.me/share/url?url=${shareUrl}&text=${shareText}`, '_blank', 'width=600,height=400');
        }

        // ======================================== */
        // ===== FORM SUBMISSIONS ===== */
        // ======================================== */

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const phoneInput = this.querySelector('input[name="phone"]');
            if (phoneInput && phoneInput.value) {
                const clean = validatePhoneInput(phoneInput);
                if (clean && clean.length !== 10) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Phone Number',
                        text: 'Please enter a valid 10-digit phone number (e.g., 08012345678)',
                        confirmButtonColor: '#F15E39'
                    });
                    return;
                }
                phoneInput.value = clean;
            }
            
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
        });

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const phoneInput = this.querySelector('input[name="phone"]');
            if (phoneInput) {
                const clean = validatePhoneInput(phoneInput);
                if (clean && clean.length !== 10) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Phone Number',
                        text: 'Please enter a valid 10-digit phone number (e.g., 08012345678)',
                        confirmButtonColor: '#F15E39'
                    });
                    return;
                }
                phoneInput.value = clean;
            }
            
            const pass = document.getElementById('registerPassword').value;
            const confirm = document.getElementById('registerConfirm').value;

            if (pass.length < 8) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Weak Password',
                    text: 'Password must be at least 8 characters long.',
                    confirmButtonColor: '#F15E39'
                });
                return;
            }

            if (pass !== confirm) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Passwords Mismatch',
                    text: 'Please make sure both passwords match.',
                    confirmButtonColor: '#F15E39'
                });
                return;
            }

            const btn = document.getElementById('registerBtn');
            btn.classList.add('loading');
        });

        // ======================================== */
        // ===== EARNINGS TICKER ===== */
        // ======================================== */
        function updateEarnings() {
            const base = 15000;
            const variance = Math.floor(Math.random() * 2000) - 1000;
            const amount = base + variance;
            const formatted = amount.toLocaleString();

            document.getElementById('mobileEarnings').textContent = formatted;
            document.getElementById('desktopEarnings').textContent = formatted;
        }

        setInterval(updateEarnings, 3000);
        updateEarnings();

        // ======================================== */
        // ===== INITIAL SETUP ===== */
        // ======================================== */

        const urlParams = new URLSearchParams(window.location.search);
        const refCode = urlParams.get('ref');
        if (refCode) {
            const inviteInput = document.getElementById('inviteCode');
            if (inviteInput) {
                inviteInput.value = refCode;
            }
        }

        switchLoginMethod('phone');

        document.querySelectorAll('input[type="tel"]').forEach(function(input) {
            if (input.value) {
                validatePhoneInput(input);
            }
        });

        console.log('🚀 Monnified Auth Page Loaded');
        console.log('📱 Phone/Email login options available');
        console.log('📱 Phone number auto-formatting active');
        console.log('💡 Referral system active');
        console.log('🎨 Theme toggle available');
        console.log('📤 Social sharing buttons active');
        console.log('🔄 Live earnings ticker active');
        console.log('🔐 Forgot password redirects to Laravel password reset');
        console.log('🏠 Back to Home button added (mobile: icon only)');
        console.log('🎨 Brand color: #F15E39');
    </script>

</body>
</html>