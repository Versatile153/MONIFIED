<!-- resources/views/emails/withdrawal-confirmation.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdrawal Request Confirmation - {{ $platformName }}</title>
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #1a1a2e;
            background-color: #f0f2f6;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(7, 36, 93, 0.08);
        }
        .header {
            background: linear-gradient(135deg, #07245D, #0a3a8a);
            padding: 40px 25px 35px;
            border-radius: 20px 20px 0 0;
            text-align: center;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 200px;
            height: 200px;
            background: rgba(246, 97, 60, 0.1);
            border-radius: 50%;
        }
        .header::after {
            content: '🏦';
            position: absolute;
            right: -10px;
            bottom: -30px;
            font-size: 100px;
            opacity: 0.06;
            transform: rotate(-10deg);
        }
        .header .logo-icon {
            font-size: 36px;
            display: block;
            margin-bottom: 8px;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.5px;
            position: relative;
            z-index: 1;
        }
        .header h1 span {
            color: #F6613C;
        }
        .header .subtitle {
            margin: 8px 0 0;
            opacity: 0.75;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
            position: relative;
            z-index: 1;
        }
        .content {
            padding: 40px 32px 32px;
        }
        .greeting {
            font-size: 22px;
            font-weight: 700;
            color: #07245D;
            margin-bottom: 4px;
        }
        .greeting-sub {
            color: #6b7280;
            font-size: 15px;
            margin-bottom: 25px;
        }
        .status-icon {
            text-align: center;
            font-size: 72px;
            margin: 5px 0 20px;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .withdrawal-details {
            background: linear-gradient(135deg, #f8f9fc, #eef1f5);
            border-radius: 14px;
            padding: 24px 28px;
            margin: 25px 0 28px;
            border-left: 5px solid #F6613C;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.02);
        }
        .withdrawal-details .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(7, 36, 93, 0.06);
        }
        .withdrawal-details .row:last-child {
            border-bottom: none;
        }
        .withdrawal-details .label {
            color: #6b7280;
            font-weight: 500;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .withdrawal-details .value {
            font-weight: 600;
            color: #07245D;
            font-size: 14px;
        }
        .withdrawal-details .value.amount {
            color: #F6613C;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .withdrawal-details .value.net-amount {
            color: #27ae60;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .withdrawal-details .value.charge {
            color: #e74c3c;
            font-weight: 700;
        }
        .withdrawal-details .value.status-pending {
            color: #f39c12;
            font-weight: 700;
        }
        .withdrawal-details .value.status-pending::before {
            content: '⏳ ';
        }
        .divider {
            height: 2px;
            background: linear-gradient(to right, #07245D, #F6613C, #07245D);
            margin: 28px 0 25px;
            border-radius: 2px;
            opacity: 0.12;
        }
        .message-box {
            background: linear-gradient(135deg, #fef9f7, #fdf0ec);
            border-radius: 12px;
            padding: 20px 24px;
            margin: 20px 0 28px;
            text-align: center;
            border: 1px solid #fde8e2;
            position: relative;
        }
        .message-box::before {
            content: '⏰';
            position: absolute;
            top: -12px;
            left: 20px;
            font-size: 20px;
            background: #ffffff;
            padding: 0 6px;
        }
        .message-box p {
            margin: 0;
            color: #4a5568;
            font-size: 15px;
            line-height: 1.7;
        }
        .message-box .highlight {
            color: #F6613C;
            font-weight: 700;
        }
        .message-box .highlight-green {
            color: #27ae60;
            font-weight: 700;
        }
        .btn-group {
            text-align: center;
            margin: 28px 0 12px;
        }
        .btn {
            display: inline-block;
            padding: 16px 44px;
            background: linear-gradient(135deg, #07245D, #0a3a8a);
            color: #ffffff;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(7, 36, 93, 0.2);
            border: none;
            cursor: pointer;
            letter-spacing: 0.3px;
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(7, 36, 93, 0.3);
        }
        .btn .icon {
            margin-right: 8px;
        }
        .support-section {
            background: #f8fafc;
            border-radius: 12px;
            padding: 18px 22px;
            margin: 25px 0 5px;
            text-align: center;
            border: 1px solid #e8ecf1;
        }
        .support-section p {
            margin: 0;
            color: #4a5568;
            font-size: 14px;
        }
        .support-section .support-icon {
            margin-right: 6px;
        }
        .support-section a {
            color: #F6613C;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s;
        }
        .support-section a:hover {
            color: #d94d2a;
            text-decoration: underline;
        }
        .footer {
            text-align: center;
            padding: 25px 25px 10px;
            color: #a0aec0;
            font-size: 12px;
            border-top: 1px solid #eef1f5;
            margin-top: 15px;
        }
        .footer .social-links {
            margin: 10px 0 12px;
        }
        .footer .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #b0bec5;
            font-size: 20px;
            text-decoration: none;
            transition: all 0.3s;
            width: 40px;
            height: 40px;
            line-height: 40px;
            border-radius: 50%;
            background: #f8f9fc;
        }
        .footer .social-links a:hover {
            color: #07245D;
            background: #eef1f5;
            transform: translateY(-2px);
        }
        .footer .brand-name {
            color: #07245D;
            font-weight: 700;
        }
        .footer .brand-name span {
            color: #F6613C;
        }
        .footer a {
            color: #07245D;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .footer .copyright {
            margin: 5px 0;
            font-size: 11px;
            color: #b0bec5;
        }
        .footer .email-info {
            margin: 3px 0;
            font-size: 11px;
            color: #c5cbd8;
        }
        @media only screen and (max-width: 480px) {
            .container { padding: 10px; border-radius: 12px; }
            .header { padding: 28px 15px 25px; border-radius: 12px 12px 0 0; }
            .header h1 { font-size: 26px; }
            .header .logo-icon { font-size: 28px; }
            .content { padding: 25px 16px 20px; }
            .withdrawal-details { padding: 18px 16px; margin: 20px 0 22px; }
            .withdrawal-details .row { flex-direction: column; align-items: flex-start; gap: 2px; padding: 8px 0; }
            .withdrawal-details .value.amount { font-size: 20px; }
            .withdrawal-details .value.net-amount { font-size: 20px; }
            .withdrawal-details .label { font-size: 11px; }
            .btn { display: block; padding: 14px 20px; font-size: 15px; width: 100%; box-sizing: border-box; }
            .greeting { font-size: 20px; }
            .message-box { padding: 16px 18px; }
            .message-box p { font-size: 14px; }
            .support-section { padding: 14px 16px; }
            .support-section p { font-size: 13px; }
            .footer .social-links a { width: 34px; height: 34px; line-height: 34px; font-size: 16px; margin: 0 6px; }
        }
        @media only screen and (max-width: 360px) {
            .header h1 { font-size: 22px; }
            .withdrawal-details .value { font-size: 13px; }
            .withdrawal-details .value.amount { font-size: 18px; }
            .withdrawal-details .value.net-amount { font-size: 18px; }
            .btn { font-size: 14px; padding: 12px 16px; }
            .greeting { font-size: 18px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <span class="logo-icon">💰</span>
            <h1>Monni<span>fied</span></h1>
            <p class="subtitle">Nigeria's Premier Daily Earnings Platform</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Status Icon -->
            <div class="status-icon">🏦</div>

            <!-- Greeting -->
            <div class="greeting">Hello {{ $user->name }},</div>
            <p class="greeting-sub">Your withdrawal request has been received and is being processed.</p>

            <!-- Withdrawal Details -->
            <div class="withdrawal-details">
                <div class="row">
                    <span class="label">📋 Request ID</span>
                    <span class="value">#{{ $withdrawal->id }}</span>
                </div>
                <div class="row">
                    <span class="label">💰 Gross Amount</span>
                    <span class="value amount">₦{{ $amount }}</span>
                </div>
                <div class="row">
                    <span class="label">⚡ Processing Fee (15%)</span>
                    <span class="value charge">-₦{{ $charge }}</span>
                </div>
                <div class="row">
                    <span class="label">💵 Net Amount</span>
                    <span class="value net-amount">₦{{ $netAmount }}</span>
                </div>
                <div class="row">
                    <span class="label">🏦 Bank</span>
                    <span class="value">{{ $bankName }}</span>
                </div>
                <div class="row">
                    <span class="label">🔢 Account Number</span>
                    <span class="value">{{ $accountNumber }}</span>
                </div>
                <div class="row">
                    <span class="label">👤 Account Name</span>
                    <span class="value">{{ $accountName }}</span>
                </div>
                <div class="row">
                    <span class="label">📅 Requested At</span>
                    <span class="value">{{ $date }}</span>
                </div>
                <div class="row">
                    <span class="label">📊 Status</span>
                    <span class="value status-pending">{{ $status }}</span>
                </div>
            </div>

            <div class="divider"></div>

            <!-- Message Box -->
            <div class="message-box">
                <p>
                    ⏳ Your withdrawal request of <span class="highlight">₦{{ $netAmount }}</span> 
                    (after <span class="highlight">15%</span> processing fee) is <span class="highlight-green">pending</span>.
                    <br>
                    <strong>It will be processed at midnight.</strong>
                </p>
            </div>

            <!-- Action Button -->
            <div class="btn-group">
                <a href="{{ url('/dashboard') }}" class="btn">
                    <span class="icon">📊</span> Go to Dashboard
                </a>
            </div>

            <!-- Support Section -->
            <div class="support-section">
                <p>
                    <span class="support-icon">💬</span>
                    Need help? Contact our support team at 
                    <a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="social-links">
                <a href="#" title="Facebook">📘</a>
                <a href="#" title="Twitter">🐦</a>
                <a href="#" title="Instagram">📸</a>
                <a href="#" title="Telegram">✈️</a>
                <a href="#" title="YouTube">▶️</a>
            </div>
            <p style="margin: 5px 0;">
                <strong class="brand-name">Monni<span>fied</span></strong> — Nigeria's Premier Daily Earnings Platform
            </p>
            <p class="copyright">
                &copy; {{ date('Y') }} Monnified. All rights reserved.
            </p>
            <p class="email-info">
                This email was sent to <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
            </p>
        </div>
    </div>
</body>
</html>