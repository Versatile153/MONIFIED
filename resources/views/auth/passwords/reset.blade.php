<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <meta name="description" content="Reset your Monnified account password securely. Create a new password for your account.">
    <meta name="theme-color" content="#07245D">
    
    <!-- ===== FAVICON ===== -->
    <link rel="icon" type="image/png" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💰</text></svg>">
    <link rel="apple-touch-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💰</text></svg>">
    
    <title>Reset Password - Monnified</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* ======================================== */
        /* ===== BRAND COLORS ===== */
        /* ======================================== */
        :root {
            --brand-primary: #07245D;
            --brand-primary-dark: #051a45;
            --brand-primary-light: #0a3a8a;
            --brand-accent: #F6613C;
            --brand-accent-hover: #d94d2a;
            --text-dark: #1a1a2e;
            --text-light: #6b7280;
            --white: #ffffff;
            --shadow: 0 20px 60px rgba(7, 36, 93, 0.08);
            --border-radius: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --gradient-primary: linear-gradient(135deg, #07245D, #0a3a8a);
            --gradient-accent: linear-gradient(135deg, #F6613C, #d94d2a);
            --bg-input: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', system-ui, sans-serif;
            background: var(--white);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-dark);
            padding: 20px;
            opacity: 0;
            animation: fadeInBody 0.6s ease 0.3s forwards;
        }

        @keyframes fadeInBody {
            to { opacity: 1; }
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
            background: var(--white);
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
        }
        .preloader-logo {
            font-size: 36px;
            font-weight: 900;
            font-family: 'Poppins', sans-serif;
            color: var(--brand-primary);
            margin-bottom: 24px;
            letter-spacing: -0.5px;
        }
        .preloader-logo span {
            color: var(--brand-accent);
        }
        .preloader-spinner {
            width: 50px;
            height: 50px;
            margin: 0 auto 16px;
            position: relative;
        }
        .preloader-spinner .circle {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 3px solid transparent;
            border-top-color: var(--brand-accent);
            animation: spinCircle 0.8s cubic-bezier(0.5, 0, 0.5, 1) infinite;
        }
        .preloader-spinner .circle:nth-child(2) {
            animation-delay: -0.3s;
            border-top-color: var(--brand-primary);
        }
        .preloader-spinner .circle:nth-child(3) {
            animation-delay: -0.6s;
            border-top-color: var(--brand-primary-light);
        }
        .preloader-text {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 300;
            color: var(--text-light);
            letter-spacing: 2px;
            animation: pulseText 1.5s ease-in-out infinite;
        }
        .preloader-progress {
            width: 160px;
            height: 3px;
            background: #e8ecf1;
            border-radius: 3px;
            margin: 12px auto 0;
            overflow: hidden;
        }
        .preloader-progress .bar {
            height: 100%;
            width: 0%;
            background: var(--gradient-accent);
            border-radius: 3px;
            animation: progressBar 1.8s ease-in-out forwards;
        }

        @keyframes spinCircle {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes pulseText {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 0.3; }
        }
        @keyframes progressBar {
            0% { width: 0%; }
            30% { width: 30%; }
            60% { width: 65%; }
            90% { width: 85%; }
            100% { width: 100%; }
        }

        /* ======================================== */
        /* ===== MAIN CONTAINER ===== */
        /* ======================================== */
        .reset-wrapper {
            width: 100%;
            max-width: 1000px;
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: 0 25px 80px rgba(7, 36, 93, 0.08);
            overflow: hidden;
            display: flex;
            animation: slideUp 0.6s ease;
            border: 1px solid rgba(7, 36, 93, 0.06);
            min-height: 550px;
            position: relative;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ======================================== */
        /* ===== WATERMARK ===== */
        /* ======================================== */
        .watermark {
            position: absolute;
            font-size: 60px;
            font-weight: 900;
            color: var(--brand-primary);
            opacity: 0.03;
            pointer-events: none;
            letter-spacing: 12px;
            transform: rotate(-12deg);
            font-family: 'Poppins', sans-serif;
            user-select: none;
            z-index: 0;
        }
        .watermark.w1 {
            top: 5%;
            right: -10px;
        }
        .watermark.w2 {
            bottom: 5%;
            left: -10px;
            transform: rotate(12deg);
            font-size: 40px;
        }

        /* ======================================== */
        /* ===== LEFT SIDE - IMAGE ===== */
        /* ======================================== */
        .reset-image {
            flex: 1;
            background: var(--gradient-primary);
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--white);
            position: relative;
            overflow: hidden;
            min-height: 500px;
        }

        .reset-image::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(246, 97, 60, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }

        .reset-image::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            border-radius: 50%;
        }

        .reset-image .image-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .reset-image .image-icon {
            font-size: 80px;
            margin-bottom: 20px;
            display: block;
            animation: floatIcon 3s ease-in-out infinite;
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .reset-image h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .reset-image p {
            font-size: 15px;
            opacity: 0.85;
            line-height: 1.6;
            max-width: 320px;
            margin: 0 auto;
            font-weight: 300;
        }

        .reset-image .features {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
            max-width: 320px;
        }

        .reset-image .features .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            opacity: 0.9;
            background: rgba(255, 255, 255, 0.06);
            padding: 10px 16px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: var(--transition);
        }

        .reset-image .features .feature:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(4px);
        }

        .reset-image .features .feature i {
            color: var(--brand-accent);
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* ======================================== */
        /* ===== RIGHT SIDE - FORM ===== */
        /* ======================================== */
        .reset-form {
            flex: 1;
            padding: 45px 50px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 500px;
            max-width: 480px;
            position: relative;
            z-index: 1;
        }

        /* ===== BRAND LOGO ===== */
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
        }

        .brand-logo .logo-icon {
            font-size: 32px;
        }

        .brand-logo .logo-text {
            font-size: 24px;
            font-weight: 800;
            color: var(--brand-primary);
        }

        .brand-logo .logo-text span {
            color: var(--brand-accent);
        }

        /* ===== FORM HEADER ===== */
        .form-header {
            margin-bottom: 20px;
        }

        .form-header h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .form-header p {
            color: var(--text-light);
            font-size: 14px;
            font-weight: 300;
        }

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: 16px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 13px;
            color: var(--text-dark);
        }

        .form-label .required {
            color: var(--brand-accent);
            margin-left: 2px;
        }

        .form-control-wrapper {
            position: relative;
        }

        .form-control-wrapper .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 15px;
            transition: var(--transition);
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 13px 16px 13px 44px;
            border: 2px solid #e8ecf1;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', system-ui, sans-serif;
            transition: var(--transition);
            background: var(--bg-input);
            color: var(--text-dark);
        }

        .form-control:focus {
            border-color: var(--brand-accent);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(246, 97, 60, 0.08);
            outline: none;
        }

        .form-control:focus ~ .input-icon,
        .form-control-wrapper:focus-within .input-icon {
            color: var(--brand-accent);
        }

        .form-control::placeholder {
            color: #aab8c8;
            font-weight: 300;
        }

        .form-control.is-invalid {
            border-color: #e74c3c;
        }

        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.08);
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            font-size: 15px;
            padding: 4px;
            transition: var(--transition);
            z-index: 2;
        }

        .password-toggle:hover {
            color: var(--brand-primary);
        }

        .error-text {
            font-size: 12px;
            color: #e74c3c;
            margin-top: 3px;
            display: block;
            font-weight: 500;
        }

        /* ===== PASSWORD STRENGTH ===== */
        .password-strength {
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .password-strength .strength-bar {
            flex: 1;
            height: 4px;
            background: #e8ecf1;
            border-radius: 4px;
            overflow: hidden;
        }

        .password-strength .strength-bar .fill {
            height: 100%;
            width: 0%;
            border-radius: 4px;
            transition: var(--transition);
        }

        .password-strength .strength-text {
            font-size: 11px;
            font-weight: 600;
            min-width: 60px;
            text-align: right;
        }

        .password-strength .strength-text.weak { color: #e74c3c; }
        .password-strength .strength-text.medium { color: #f39c12; }
        .password-strength .strength-text.strong { color: #27ae60; }
        .password-strength .strength-text.very-strong { color: #2ecc71; }

        /* ===== BUTTON ===== */
        .btn-reset {
            width: 100%;
            padding: 15px;
            background: var(--gradient-accent);
            color: var(--white);
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Poppins', system-ui, sans-serif;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-reset::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: var(--transition);
        }

        .btn-reset:hover::before {
            left: 100%;
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(246, 97, 60, 0.3);
        }

        .btn-reset:active {
            transform: translateY(0);
        }

        .btn-reset:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-reset .spinner {
            display: none;
            animation: spin 0.8s linear infinite;
        }

        .btn-reset.loading .spinner {
            display: inline-block;
        }

        .btn-reset.loading .btn-text {
            display: none;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ===== FOOTER ===== */
        .form-footer {
            margin-top: 20px;
            text-align: center;
        }

        .form-footer .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            color: var(--text-light);
            font-size: 13px;
            margin-bottom: 14px;
        }

        .form-footer .divider::before,
        .form-footer .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e8ecf1;
        }

        .form-footer .back-link {
            color: var(--text-light);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .form-footer .back-link:hover {
            color: var(--brand-accent);
        }

        .form-footer .support-link {
            display: block;
            color: var(--text-light);
            text-decoration: none;
            font-size: 13px;
            transition: var(--transition);
            margin-top: 10px;
        }

        .form-footer .support-link:hover {
            color: var(--brand-primary);
        }

        .form-footer .support-link i {
            margin-right: 6px;
        }

        /* ======================================== */
        /* ===== RESPONSIVE ===== */
        /* ======================================== */
        @media (max-width: 820px) {
            .reset-wrapper {
                flex-direction: column;
                max-width: 100%;
                min-height: auto;
                border-radius: 16px;
                margin: 0 10px;
                box-shadow: 0 15px 40px rgba(7, 36, 93, 0.06);
            }

            .watermark {
                display: none;
            }

            .reset-image {
                padding: 35px 30px;
                min-height: 220px;
                border-radius: 16px 16px 0 0;
            }

            .reset-image .image-icon {
                font-size: 48px;
                margin-bottom: 10px;
            }

            .reset-image h2 {
                font-size: 20px;
            }

            .reset-image p {
                font-size: 13px;
                max-width: 100%;
            }

            .reset-image .features {
                display: none;
            }

            .reset-form {
                padding: 28px 24px 32px;
                max-width: 100%;
                min-height: auto;
                width: 100%;
            }

            .brand-logo {
                margin-bottom: 18px;
            }

            .brand-logo .logo-text {
                font-size: 22px;
            }

            .form-header h1 {
                font-size: 22px;
            }

            .form-control {
                padding: 12px 14px 12px 40px;
                font-size: 14px;
            }

            .btn-reset {
                padding: 14px;
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .reset-wrapper {
                margin: 0;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(7, 36, 93, 0.05);
            }

            .reset-image {
                padding: 25px 20px;
                min-height: 170px;
            }

            .reset-image .image-icon {
                font-size: 36px;
                margin-bottom: 8px;
            }

            .reset-image h2 {
                font-size: 17px;
                margin-bottom: 4px;
            }

            .reset-image p {
                font-size: 12px;
            }

            .reset-form {
                padding: 20px 16px 24px;
                width: 100%;
            }

            .brand-logo {
                margin-bottom: 14px;
            }

            .brand-logo .logo-text {
                font-size: 20px;
            }

            .brand-logo .logo-icon {
                font-size: 26px;
            }

            .form-header {
                margin-bottom: 16px;
            }

            .form-header h1 {
                font-size: 20px;
            }

            .form-header p {
                font-size: 13px;
            }

            .form-group {
                margin-bottom: 14px;
            }

            .form-label {
                font-size: 12px;
            }

            .form-control {
                padding: 11px 12px 11px 38px;
                font-size: 14px;
                border-radius: 10px;
            }

            .password-toggle {
                font-size: 14px;
                right: 12px;
            }

            .btn-reset {
                padding: 13px;
                font-size: 15px;
                border-radius: 10px;
            }

            .form-footer {
                margin-top: 16px;
            }

            .form-footer .divider {
                font-size: 12px;
                gap: 10px;
                margin-bottom: 12px;
            }

            .form-footer .back-link {
                font-size: 13px;
            }

            .form-footer .support-link {
                font-size: 12px;
                margin-top: 8px;
            }
        }

        @media (max-width: 360px) {
            .reset-image {
                padding: 18px 16px;
                min-height: 140px;
            }

            .reset-image .image-icon {
                font-size: 28px;
                margin-bottom: 6px;
            }

            .reset-image h2 {
                font-size: 15px;
            }

            .reset-image p {
                font-size: 11px;
            }

            .reset-form {
                padding: 16px 14px 20px;
            }

            .brand-logo .logo-text {
                font-size: 18px;
            }

            .form-header h1 {
                font-size: 18px;
            }

            .form-header p {
                font-size: 12px;
            }

            .form-control {
                padding: 10px 10px 10px 34px;
                font-size: 13px;
                border-radius: 8px;
            }

            .btn-reset {
                padding: 11px;
                font-size: 14px;
                border-radius: 8px;
            }
        }

        /* ======================================== */
        /* ===== DARK MODE SUPPORT ===== */
        /* ======================================== */
        @media (prefers-color-scheme: dark) {
            body {
                background: #0a0e1a;
            }

            #preloader {
                background: #141828;
            }

            .preloader-logo {
                color: #e8edf5;
            }

            .preloader-text {
                color: #a0aec0;
            }

            .preloader-progress {
                background: #2a3a5a;
            }

            .reset-wrapper {
                background: #141828;
                border-color: rgba(255, 255, 255, 0.05);
                box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3);
            }

            .watermark {
                color: #e8edf5;
                opacity: 0.04;
            }

            .brand-logo .logo-text {
                color: #e8edf5;
            }

            .form-header h1 {
                color: #e8edf5;
            }

            .form-header p {
                color: #a0aec0;
            }

            .form-label {
                color: #e8edf5;
            }

            .form-control {
                background: #1a2240;
                border-color: #2a3a5a;
                color: #e8edf5;
            }

            .form-control:focus {
                background: #1a2240;
            }

            .form-control::placeholder {
                color: #5a6a8a;
            }

            .form-footer .divider {
                color: #5a6a8a;
            }

            .form-footer .divider::before,
            .form-footer .divider::after {
                background: #2a3a5a;
            }

            .form-footer .back-link {
                color: #a0aec0;
            }

            .form-footer .back-link:hover {
                color: var(--brand-accent);
            }

            .form-footer .support-link {
                color: #a0aec0;
            }

            .form-footer .support-link:hover {
                color: #e8edf5;
            }
        }

        /* ======================================== */
        /* ===== SWEET ALERT OVERRIDES ===== */
        /* ======================================== */
        .swal2-popup {
            border-radius: 16px !important;
            font-family: 'Poppins', system-ui, sans-serif !important;
        }

        .swal2-confirm {
            background: var(--gradient-accent) !important;
            border-radius: 50px !important;
            padding: 12px 32px !important;
            font-weight: 600 !important;
            font-family: 'Poppins', system-ui, sans-serif !important;
        }

        .swal2-confirm:hover {
            background: var(--brand-accent-hover) !important;
        }

        .swal2-cancel {
            border-radius: 50px !important;
            font-family: 'Poppins', system-ui, sans-serif !important;
        }

        .swal2-title {
            font-family: 'Poppins', system-ui, sans-serif !important;
        }

        .swal2-html-container {
            font-family: 'Poppins', system-ui, sans-serif !important;
        }
    </style>
</head>

<body style="background:white !important;">

    <!-- ======================================== -->
    <!-- ===== PRELOADER ===== -->
    <!-- ======================================== -->
    <div id="preloader">
        <div class="preloader-content">
            <div class="preloader-logo">Monni<span>fied</span></div>
            <div class="preloader-spinner">
                <div class="circle"></div>
                <div class="circle"></div>
                <div class="circle"></div>
            </div>
            <div class="preloader-text">Loading...</div>
            <div class="preloader-progress">
                <div class="bar"></div>
            </div>
        </div>
    </div>

    <!-- ======================================== -->
    <!-- ===== MAIN CONTAINER ===== -->
    <!-- ======================================== -->
    <div class="reset-wrapper">

        <!-- ===== WATERMARKS ===== -->
        <div class="watermark w1">MONNIFIED</div>
        <div class="watermark w2">RESET</div>

        <!-- ======================================== -->
        <!-- ===== LEFT SIDE - IMAGE ===== -->
        <!-- ======================================== -->
        <div class="reset-image">
            <div class="image-content">
                <span class="image-icon">🔑</span>
                <h2>Create New Password</h2>
                <p>Set a strong password to keep your account secure.</p>

                <div class="features">
                    <div class="feature">
                        <i class="fas fa-shield-alt"></i>
                        <span>Strong password protection</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Password strength indicator</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-sync-alt"></i>
                        <span>Secure account recovery</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================== -->
        <!-- ===== RIGHT SIDE - FORM ===== -->
        <!-- ======================================== -->
        <div class="reset-form">

            <!-- Brand Logo -->
            <div class="brand-logo">
                <span class="logo-icon">💰</span>
                <span class="logo-text">Monni<span>fied</span></span>
            </div>

            <!-- Form Header -->
            <div class="form-header">
                <h1>Reset Password</h1>
                <p>Create a new secure password for your account</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('password.update') }}" id="resetForm">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">
                        Email Address <span class="required">*</span>
                    </label>
                    <div class="form-control-wrapper">
                        <input id="email" 
                               type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               name="email" 
                               value="{{ $email ?? old('email') }}" 
                               required 
                               autocomplete="email" 
                               autofocus
                               placeholder="you@example.com">
                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                    </div>
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="form-group">
                    <label class="form-label" for="password">
                        New Password <span class="required">*</span>
                    </label>
                    <div class="form-control-wrapper">
                        <input id="password" 
                               type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               name="password" 
                               required 
                               autocomplete="new-password"
                               placeholder="Enter new password"
                               oninput="checkPasswordStrength(this.value)">
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <button type="button" class="password-toggle" onclick="togglePassword('password')" aria-label="Toggle password visibility">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </button>
                    </div>

                    <!-- Password Strength -->
                    <div class="password-strength" id="strengthContainer">
                        <div class="strength-bar">
                            <div class="fill" id="strengthFill"></div>
                        </div>
                        <span class="strength-text" id="strengthText">Weak</span>
                    </div>

                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label class="form-label" for="password-confirm">
                        Confirm Password <span class="required">*</span>
                    </label>
                    <div class="form-control-wrapper">
                        <input id="password-confirm" 
                               type="password" 
                               class="form-control" 
                               name="password_confirmation" 
                               required 
                               autocomplete="new-password"
                               placeholder="Confirm your password"
                               oninput="checkPasswordMatch()">
                        <span class="input-icon"><i class="fas fa-check-circle"></i></span>
                        <button type="button" class="password-toggle" onclick="togglePassword('password-confirm')" aria-label="Toggle password visibility">
                            <i class="fas fa-eye" id="password-confirm-icon"></i>
                        </button>
                    </div>
                    <span class="error-text" id="matchMessage"></span>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-reset" id="resetBtn">
                    <span class="btn-text"><i class="fas fa-key"></i> Reset Password</span>
                    <i class="fas fa-spinner spinner"></i>
                </button>
            </form>

            <!-- Footer -->
            <div class="form-footer">
                <div class="divider">or</div>
                <a href="{{ route('login') }}" class="back-link">
                    <i class="fas fa-arrow-left"></i> Back to Login
                </a>
                <a href="#" class="support-link" onclick="showSupport()">
                    <i class="fas fa-headset"></i> Need help? Contact Support
                </a>
            </div>

        </div>
    </div>

    <!-- ======================================== -->
    <!-- ===== SCRIPTS ===== -->
    <!-- ======================================== -->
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

        setTimeout(function() {
            const preloader = document.getElementById('preloader');
            if (!preloader.classList.contains('hidden')) {
                preloader.classList.add('hidden');
            }
        }, 5000);

        // ======================================== */
        // ===== TOGGLE PASSWORD ===== */
        // ======================================== */
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
            if (field.type === "password") {
                field.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // ======================================== */
        // ===== PASSWORD STRENGTH ===== */
        // ======================================== */
        function checkPasswordStrength(password) {
            const fill = document.getElementById('strengthFill');
            const text = document.getElementById('strengthText');

            let strength = 'Weak';
            let color = '#e74c3c';
            let width = '20%';

            const hasLength = password.length >= 8;
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);

            const score = [hasLength, hasUpper, hasLower, hasNumber, hasSpecial].filter(Boolean).length;

            if (password.length === 0) {
                strength = '';
                color = '#e8ecf1';
                width = '0%';
            } else if (score <= 2) {
                strength = 'Weak';
                color = '#e74c3c';
                width = '30%';
            } else if (score === 3) {
                strength = 'Medium';
                color = '#f39c12';
                width = '60%';
            } else if (score === 4) {
                strength = 'Strong';
                color = '#27ae60';
                width = '85%';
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
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('password-confirm').value;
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
        // ===== FORM SUBMISSION ===== */
        // ======================================== */
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('resetBtn');
            
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('password-confirm').value;
            
            if (pass !== confirm) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Passwords Mismatch',
                    text: 'Please make sure both passwords match.',
                    confirmButtonColor: '#F6613C'
                });
                return;
            }

            if (pass.length < 8) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Weak Password',
                    text: 'Password must be at least 8 characters long.',
                    confirmButtonColor: '#F6613C'
                });
                return;
            }

            btn.classList.add('loading');
        });

        // ======================================== */
        // ===== SUPPORT ===== */
        // ======================================== */
        function showSupport() {
            Swal.fire({
                icon: 'info',
                title: 'Need Help?',
                html: `
                    <p style="margin-bottom:8px;">If you're having trouble resetting your password, please contact our support team.</p>
                    <p style="color:var(--brand-primary); font-weight:600; margin-top:8px;">
                        <i class="fas fa-envelope"></i> support@monnified.com
                    </p>
                `,
                confirmButtonText: 'Got it',
                confirmButtonColor: '#F6613C'
            });
        }

        // ======================================== */
        // ===== SESSION MESSAGES ===== */
        // ======================================== */
        @if(session('status'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session("status") }}',
                timer: 5000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: `<ul style="text-align:left; padding-left:20px;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>`,
                confirmButtonColor: '#F6613C'
            });
        @endif
    </script>

</body>
</html>