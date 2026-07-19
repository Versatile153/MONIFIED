<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Monnified</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f6f9fc;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(7, 36, 93, 0.08);
        }
        .header {
            background: linear-gradient(135deg, #07245D, #0a3a8a);
            padding: 30px;
            text-align: center;
            border-radius: 12px 12px 0 0;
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
            background: radial-gradient(circle, rgba(241, 94, 57, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .header::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -20%;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            border-radius: 50%;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }
        .header h1 span {
            color: #F15E39;
        }
        .header p {
            margin: 5px 0 0;
            opacity: 0.8;
            position: relative;
            z-index: 1;
            font-weight: 300;
        }
        .header .badge {
            display: inline-block;
            background: rgba(241, 94, 57, 0.2);
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            color: #F15E39;
            margin-top: 8px;
            border: 1px solid rgba(241, 94, 57, 0.2);
            position: relative;
            z-index: 1;
        }
        .content {
            padding: 30px;
        }
        .content h2 {
            color: #07245D;
            margin-top: 0;
            font-weight: 700;
            font-size: 24px;
        }
        .content p {
            color: #4a5a6a;
            line-height: 1.6;
            margin: 10px 0;
            font-size: 15px;
        }
        .welcome-bonus {
            background: linear-gradient(135deg, #F15E39, #d94d2a);
            padding: 24px;
            border-radius: 12px;
            text-align: center;
            margin: 20px 0;
            position: relative;
            overflow: hidden;
        }
        .welcome-bonus::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        .welcome-bonus .amount {
            font-size: 48px;
            font-weight: 900;
            color: #ffffff;
            position: relative;
            z-index: 1;
        }
        .welcome-bonus .label {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            position: relative;
            z-index: 1;
        }
        .welcome-bonus .sub-text {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
            margin-top: 4px;
            position: relative;
            z-index: 1;
        }
        .content ul {
            color: #4a5a6a;
            line-height: 2.2;
            padding-left: 20px;
            font-size: 14px;
        }
        .content ul li strong {
            color: #07245D;
        }
        .button {
            display: inline-block;
            padding: 14px 36px;
            background: linear-gradient(135deg, #07245D, #0a3a8a);
            color: #ffffff;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            margin: 10px 0;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(7, 36, 93, 0.3);
        }
        .button-accent {
            background: linear-gradient(135deg, #F15E39, #d94d2a);
        }
        .button-accent:hover {
            box-shadow: 0 8px 25px rgba(241, 94, 57, 0.35);
        }
        .referral-code {
            background: #f8fafc;
            padding: 18px;
            border-radius: 10px;
            text-align: center;
            margin: 15px 0;
            border: 2px dashed #07245D;
        }
        .referral-code .code {
            font-size: 28px;
            font-weight: 900;
            color: #07245D;
            letter-spacing: 4px;
            font-family: 'Courier New', monospace;
        }
        .referral-code .label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .referral-code .sub-label {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }
        .quick-tip {
            background: rgba(7, 36, 93, 0.04);
            padding: 16px 20px;
            border-radius: 10px;
            text-align: center;
            margin: 20px 0;
            border-left: 3px solid #F15E39;
        }
        .quick-tip p {
            margin: 0;
            color: #4a5a6a;
            font-size: 14px;
        }
        .quick-tip p strong {
            color: #07245D;
        }
        .divider {
            border: none;
            border-top: 1px solid #e8ecf1;
            margin: 20px 0;
        }
        .footer {
            padding: 20px 30px 25px;
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
            border-top: 1px solid #e8ecf1;
            background: #fafafa;
            border-radius: 0 0 12px 12px;
        }
        .footer a {
            color: #07245D;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .footer a:hover {
            color: #F15E39;
        }
        .social-links {
            margin: 12px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 8px;
            color: #07245D;
            font-size: 20px;
            transition: color 0.3s ease;
        }
        .social-links a:hover {
            color: #F15E39;
        }
        .footer .footer-links {
            margin: 8px 0;
        }
        .footer .footer-links a {
            margin: 0 6px;
            font-size: 12px;
        }
        .footer .footer-links span {
            color: #d1d5db;
        }
        .footer .disclaimer {
            font-size: 10px;
            color: #b0b8c0;
            margin-top: 8px;
        }
        @media (max-width: 480px) {
            .container {
                border-radius: 0;
                padding: 10px;
            }
            .header {
                padding: 20px;
                border-radius: 8px 8px 0 0;
            }
            .header h1 {
                font-size: 24px;
            }
            .content {
                padding: 20px;
            }
            .welcome-bonus .amount {
                font-size: 36px;
            }
            .welcome-bonus {
                padding: 18px;
            }
            .referral-code .code {
                font-size: 22px;
                letter-spacing: 2px;
            }
            .button {
                padding: 12px 28px;
                font-size: 14px;
            }
            .content h2 {
                font-size: 20px;
            }
            .content ul {
                font-size: 13px;
                line-height: 2;
            }
            .footer {
                padding: 16px 20px 20px;
            }
        }
        @media (max-width: 380px) {
            .header h1 {
                font-size: 20px;
            }
            .welcome-bonus .amount {
                font-size: 28px;
            }
            .referral-code .code {
                font-size: 18px;
            }
            .content {
                padding: 16px;
            }
        }
    </style>
</head>
<body>

    <div class="container">

        <!-- Header -->
        <div class="header">
            <h1>Monni<span>fied</span></h1>
            <p>Nigeria's Premier Daily Earnings Platform</p>
            <span class="badge"><i class="fas fa-rocket"></i> Welcome Aboard!</span>
        </div>

        <!-- Content -->
        <div class="content">

            <h2>Welcome, {{ $user->name }}! 🎉</h2>

            <p>Thank you for joining <strong>Monnified</strong> – Nigeria's premier daily earnings platform. We're excited to have you on board and help you start your journey to financial freedom!</p>

            <!-- Welcome Bonus -->
            <div class="welcome-bonus">
                <div class="label">🎁 Welcome Bonus Credited</div>
                <div class="amount">₦300</div>
                <div class="sub-text">Start investing to grow your earnings!</div>
            </div>

            <p><strong>Here's what you can do next:</strong></p>

            <ul>
                <li>💰 <strong>Invest</strong> in our premium packages and earn daily returns of up to 35%</li>
                <li>👥 <strong>Refer</strong> friends and earn 20% commission on Level 1 referrals</li>
                <li>🏆 <strong>Build</strong> your team and unlock team rewards</li>
                <li>📊 <strong>Track</strong> your earnings in real-time on your dashboard</li>
            </ul>

            <!-- Referral Code -->
            <div class="referral-code">
                <div class="label">🔑 Your Referral Code</div>
                <div class="code">{{ $user->referral_code }}</div>
                <div class="sub-label">Share this code with friends and earn bonuses!</div>
            </div>

            <div style="text-align: center;">
                <a href="{{ $dashboardUrl }}" class="button">🚀 Go to Dashboard</a>
            </div>

            <p style="text-align: center; color: #6b7280; font-size: 13px; margin-top: 4px;">
                <small>Referral Link: <a href="{{ $referralUrl }}" style="color: #F15E39; font-weight: 600;">{{ $referralUrl }}</a></small>
            </p>

            <hr class="divider">

            <div class="quick-tip">
                <p>
                    <strong>💡 Quick Tip:</strong> Make your first investment today and start earning daily returns of up to 35%!
                </p>
            </div>

            <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-top: 10px;">
                <a href="{{ $dashboardUrl }}" class="button button-accent" style="font-size: 13px; padding: 10px 24px;">
                    <i class="fas fa-chart-line"></i> Start Investing
                </a>
                <a href="{{ url('/support') }}" class="button" style="font-size: 13px; padding: 10px 24px; background: transparent; color: #07245D; border: 2px solid #07245D;">
                    <i class="fas fa-headset"></i> Need Help?
                </a>
            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-telegram"></i></a>
            </div>
            <div class="footer-links">
                <a href="{{ url('/') }}">Home</a>
                <span>•</span>
                <a href="{{ url('/about') }}">About</a>
                <span>•</span>
                <a href="{{ url('/support') }}">Support</a>
                <span>•</span>
                <a href="{{ url('/privacy') }}">Privacy Policy</a>
                <span>•</span>
                <a href="{{ url('/terms') }}">Terms</a>
            </div>
            <p style="margin: 8px 0 0; color: #9ca3af;">
                &copy; {{ date('Y') }} <strong style="color: #07245D;">Monnified</strong>. All rights reserved.
            </p>
            <p class="disclaimer">
                This email was sent to <strong>{{ $user->email }}</strong>. You are receiving this because you registered on Monnified.
            </p>
        </div>

    </div>

</body>
</html>