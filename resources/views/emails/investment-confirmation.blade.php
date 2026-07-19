<!-- resources/views/emails/investment-confirmation.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investment Confirmation - {{ $platformName }}</title>
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #1a1a2e;
            background: linear-gradient(135deg, #f0f2f6 0%, #e8ecf1 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(7, 36, 93, 0.12);
            transition: all 0.3s ease;
        }
        .header {
            background: linear-gradient(135deg, #07245D, #0a3a8a);
            padding: 45px 30px 40px;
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
            width: 250px;
            height: 250px;
            background: rgba(246, 97, 60, 0.08);
            border-radius: 50%;
        }
        .header::after {
            content: '📈';
            position: absolute;
            right: -20px;
            bottom: -40px;
            font-size: 120px;
            opacity: 0.06;
            transform: rotate(-15deg);
        }
        .header .logo-icon {
            font-size: 42px;
            display: block;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }
        .header h1 {
            margin: 0;
            font-size: 36px;
            font-weight: 900;
            letter-spacing: -0.5px;
            position: relative;
            z-index: 1;
        }
        .header h1 span {
            color: #F6613C;
        }
        .header .subtitle {
            margin: 10px 0 0;
            opacity: 0.7;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 3px;
            text-transform: uppercase;
            position: relative;
            z-index: 1;
        }
        .content {
            padding: 40px 35px 35px;
        }
        .greeting {
            font-size: 24px;
            font-weight: 800;
            color: #07245D;
            margin-bottom: 4px;
        }
        .greeting-sub {
            color: #6b7280;
            font-size: 15px;
            margin-bottom: 30px;
            line-height: 1.7;
        }
        .success-icon {
            text-align: center;
            font-size: 80px;
            margin: 5px 0 20px;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.08) rotate(-3deg); }
        }
        .investment-details {
            background: linear-gradient(135deg, #f8fafc, #f1f4f9);
            border-radius: 16px;
            padding: 28px 30px;
            margin: 25px 0 30px;
            border-left: 6px solid #27ae60;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
        }
        .investment-details .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(7, 36, 93, 0.06);
        }
        .investment-details .row:last-child {
            border-bottom: none;
        }
        .investment-details .label {
            color: #6b7280;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .investment-details .value {
            font-weight: 600;
            color: #07245D;
            font-size: 14px;
            text-align: right;
        }
        .investment-details .value.amount {
            color: #27ae60;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .investment-details .value.earning {
            color: #F6613C;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .investment-details .value.status-active {
            color: #27ae60;
            font-weight: 700;
        }
        .investment-details .value.status-active::before {
            content: '✅ ';
        }
        .investment-details .value.roi-value {
            color: #8b5cf6;
            font-weight: 800;
            font-size: 16px;
        }
        .divider {
            height: 3px;
            background: linear-gradient(to right, #07245D, #F6613C, #27ae60);
            margin: 30px 0 28px;
            border-radius: 3px;
            opacity: 0.15;
        }
        .message-box {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border-radius: 14px;
            padding: 24px 28px;
            margin: 20px 0 30px;
            text-align: center;
            border: 2px solid #86efac;
            position: relative;
        }
        .message-box::before {
            content: '🎉';
            position: absolute;
            top: -14px;
            left: 24px;
            font-size: 22px;
            background: #ffffff;
            padding: 0 8px;
            border-radius: 8px;
        }
        .message-box p {
            margin: 0;
            color: #166534;
            font-size: 16px;
            line-height: 1.8;
            font-weight: 500;
        }
        .message-box .highlight {
            color: #F6613C;
            font-weight: 700;
        }
        .message-box .highlight-green {
            color: #16a34a;
            font-weight: 700;
        }
        .message-box .highlight-blue {
            color: #07245D;
            font-weight: 700;
        }
        .btn-group {
            text-align: center;
            margin: 30px 0 15px;
        }
        .btn {
            display: inline-block;
            padding: 18px 50px;
            background: linear-gradient(135deg, #07245D, #0a3a8a);
            color: #ffffff;
            text-decoration: none;
            border-radius: 60px;
            font-weight: 700;
            font-size: 17px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(7, 36, 93, 0.25);
            border: none;
            cursor: pointer;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        .btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.05), transparent);
            transform: rotate(45deg);
            transition: all 0.5s ease;
        }
        .btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 35px rgba(7, 36, 93, 0.35);
        }
        .btn:hover::after {
            left: 100%;
        }
        .btn .icon {
            margin-right: 10px;
        }
        .support-section {
            background: linear-gradient(135deg, #fef9f7, #fdf0ec);
            border-radius: 14px;
            padding: 20px 24px;
            margin: 25px 0 5px;
            text-align: center;
            border: 2px solid #fde8e2;
            transition: all 0.3s ease;
        }
        .support-section:hover {
            border-color: #F6613C;
        }
        .support-section p {
            margin: 0;
            color: #4a5568;
            font-size: 14px;
            font-weight: 500;
        }
        .support-section .support-icon {
            margin-right: 8px;
            font-size: 18px;
        }
        .support-section a {
            color: #F6613C;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            border-bottom: 2px solid transparent;
        }
        .support-section a:hover {
            color: #d94d2a;
            border-bottom-color: #F6613C;
        }
        .footer {
            text-align: center;
            padding: 25px 25px 10px;
            color: #a0aec0;
            font-size: 12px;
            border-top: 2px solid #eef1f5;
            margin-top: 15px;
        }
        .footer .social-links {
            margin: 12px 0 15px;
        }
        .footer .social-links a {
            display: inline-block;
            margin: 0 8px;
            color: #b0bec5;
            font-size: 20px;
            text-decoration: none;
            transition: all 0.3s;
            width: 44px;
            height: 44px;
            line-height: 44px;
            border-radius: 50%;
            background: #f8f9fc;
            border: 1px solid #e8ecf1;
        }
        .footer .social-links a:hover {
            color: #07245D;
            background: #e8ecf1;
            transform: translateY(-3px);
            border-color: #07245D;
        }
        .footer .brand-name {
            color: #07245D;
            font-weight: 800;
            font-size: 14px;
        }
        .footer .brand-name span {
            color: #F6613C;
        }
        .footer a {
            color: #07245D;
            text-decoration: none;
            font-weight: 600;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .footer .copyright {
            margin: 6px 0;
            font-size: 11px;
            color: #b0bec5;
        }
        .footer .email-info {
            margin: 4px 0;
            font-size: 11px;
            color: #c5cbd8;
        }
        .roi-badge {
            display: inline-block;
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            color: #fff;
            padding: 3px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            margin-left: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .roi-badge.high {
            background: linear-gradient(135deg, #F6613C, #d94d2a);
        }
        .badge-success {
            display: inline-block;
            background: #dcfce7;
            color: #16a34a;
            padding: 2px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }
        @media only screen and (max-width: 480px) {
            body { padding: 10px; }
            .container { padding: 10px; border-radius: 16px; margin: 10px; }
            .header { padding: 30px 20px 25px; border-radius: 16px 16px 0 0; }
            .header h1 { font-size: 28px; }
            .header .logo-icon { font-size: 34px; }
            .content { padding: 25px 18px 20px; }
            .investment-details { padding: 18px 16px; margin: 20px 0 22px; border-left-width: 4px; }
            .investment-details .row { flex-direction: column; align-items: flex-start; gap: 4px; padding: 10px 0; }
            .investment-details .value { text-align: left; width: 100%; }
            .investment-details .value.amount { font-size: 22px; }
            .investment-details .value.earning { font-size: 20px; }
            .investment-details .label { font-size: 11px; }
            .btn { display: block; padding: 16px 24px; font-size: 16px; width: 100%; box-sizing: border-box; }
            .greeting { font-size: 22px; }
            .greeting-sub { font-size: 14px; }
            .message-box { padding: 18px 16px; }
            .message-box p { font-size: 14px; }
            .message-box::before { left: 16px; font-size: 18px; }
            .support-section { padding: 14px 16px; }
            .support-section p { font-size: 13px; }
            .footer .social-links a { width: 38px; height: 38px; line-height: 38px; font-size: 17px; margin: 0 5px; }
            .success-icon { font-size: 60px; }
        }
        @media only screen and (max-width: 360px) {
            .header h1 { font-size: 24px; }
            .investment-details .value { font-size: 13px; }
            .investment-details .value.amount { font-size: 20px; }
            .investment-details .value.earning { font-size: 18px; }
            .btn { font-size: 15px; padding: 14px 20px; }
            .greeting { font-size: 20px; }
            .content { padding: 20px 14px 16px; }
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
            <!-- Success Icon -->
            <div class="success-icon">📈</div>

            <!-- Greeting -->
            <div class="greeting">Hello {{ $user->name }},</div>
            <p class="greeting-sub">
                🎯 Your investment has been successfully activated and is now earning daily returns!
            </p>

            <!-- Investment Details -->
            <div class="investment-details">
                <div class="row">
                    <span class="label">📋 Investment ID</span>
                    <span class="value">#{{ $investment->id }}</span>
                </div>
                <div class="row">
                    <span class="label">📊 Package</span>
                    <span class="value">{{ $package->name }}</span>
                </div>
                <div class="row">
                    <span class="label">💰 Amount Invested</span>
                    <span class="value amount">₦{{ $amountInvested }}</span>
                </div>
                <div class="row">
                    <span class="label">📈 Daily Return</span>
                    <span class="value earning">₦{{ $dailyReturn }}</span>
                </div>
                <div class="row">
                    <span class="label">⏱️ Duration</span>
                    <span class="value">{{ $durationDays }} Days</span>
                </div>
                <div class="row">
                    <span class="label">💵 Total Return</span>
                    <span class="value amount">₦{{ $totalReturn }}</span>
                </div>
                <div class="row">
                    <span class="label">🎯 ROI</span>
                    <span class="value roi-value">
                        {{ round(($package->total_return / $package->price) * 100, 0) }}%
                        @php
                            $roi = round(($package->total_return / $package->price) * 100, 0);
                        @endphp
                        <span class="roi-badge {{ $roi >= 200 ? 'high' : '' }}">
                            @if($roi >= 200) 🔥 @endif {{ $roi }}% ROI
                        </span>
                    </span>
                </div>
                <div class="row">
                    <span class="label">💳 Payment Method</span>
                    <span class="value">{{ $paymentMethod }}</span>
                </div>
                <div class="row">
                    <span class="label">📅 Date</span>
                    <span class="value">{{ $date }}</span>
                </div>
                <div class="row">
                    <span class="label">📊 Status</span>
                    <span class="value status-active">
                        <span class="badge-success">● Active</span>
                    </span>
                </div>
            </div>

            <div class="divider"></div>

            <!-- Message Box -->
            <div class="message-box">
                <p>
                    🎉 Your first earning of <span class="highlight">₦{{ $firstEarning }}</span> 
                    has been <span class="highlight-green">credited instantly</span>! 
                    Your investment will continue earning 
                    <span class="highlight-blue">₦{{ $dailyReturn }}</span> daily for 
                    <span class="highlight">{{ $durationDays }} days</span>.
                    <br><br>
                    <span style="font-size: 14px; color: #4a5568;">
                        💡 Total expected return: <strong style="color: #07245D;">₦{{ $totalReturn }}</strong>
                    </span>
                </p>
            </div>

            <!-- Single Action Button -->
            <div class="btn-group">
                <a href="{{ url('/dashboard') }}" class="btn">
                    <span class="icon">📊</span> Go to Dashboard
                </a>
            </div>

            <!-- Support Section -->
            <div class="support-section">
                <p>
                    <span class="support-icon">💬</span>
                    Need help? Our support team is here for you at 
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