<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Notification - Monnified</title>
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
            padding: 25px 30px;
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
            font-size: 28px;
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
            font-size: 14px;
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
            font-size: 22px;
        }
        .content p {
            color: #4a5a6a;
            line-height: 1.6;
            margin: 10px 0;
            font-size: 15px;
        }
        .content p strong {
            color: #07245D;
        }
        .alert-box {
            background: #fff8f0;
            border-left: 4px solid #F15E39;
            padding: 15px 18px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .alert-box.warning {
            background: #fdf2f0;
            border-left-color: #F15E39;
        }
        .alert-box.warning strong {
            color: #F15E39;
        }
        .alert-box p {
            margin: 8px 0 0;
            color: #4a5a6a;
            font-size: 14px;
        }
        .login-details {
            background: #f8fafc;
            padding: 18px 22px;
            border-radius: 10px;
            margin: 15px 0;
            border: 1px solid #e8ecf1;
        }
        .login-details .title {
            font-weight: 700;
            color: #07245D;
            margin-bottom: 12px;
            font-size: 15px;
        }
        .login-details .detail {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e8ecf1;
        }
        .login-details .detail:last-child {
            border-bottom: none;
        }
        .login-details .label {
            color: #6b7280;
            font-weight: 600;
            font-size: 14px;
        }
        .login-details .value {
            color: #07245D;
            font-weight: 500;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            padding: 12px 32px;
            background: linear-gradient(135deg, #07245D, #0a3a8a);
            color: #ffffff;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            margin: 5px 0;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(7, 36, 93, 0.3);
        }
        .button-outline {
            background: transparent;
            color: #07245D;
            border: 2px solid #07245D;
        }
        .button-outline:hover {
            background: #07245D;
            color: #fff;
            box-shadow: 0 8px 25px rgba(7, 36, 93, 0.3);
        }
        .button-danger {
            background: linear-gradient(135deg, #dc3545, #c82333);
        }
        .button-danger:hover {
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.35);
        }
        .security-tips {
            background: rgba(7, 36, 93, 0.04);
            padding: 16px 20px;
            border-radius: 10px;
            margin: 15px 0;
            border-left: 3px solid #F15E39;
        }
        .security-tips .title {
            margin: 0;
            color: #07245D;
            font-size: 14px;
            font-weight: 600;
        }
        .security-tips ul {
            color: #4a5a6a;
            font-size: 13px;
            margin: 6px 0 0;
            padding-left: 20px;
            line-height: 1.8;
        }
        .security-tips ul li {
            list-style-type: none;
            position: relative;
            padding-left: 20px;
        }
        .security-tips ul li::before {
            content: '•';
            color: #F15E39;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        .action-section {
            text-align: center;
            margin: 20px 0;
        }
        .action-section .action-text {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 12px;
        }
        .action-section .action-text strong {
            color: #07245D;
        }
        .btn-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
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
                font-size: 22px;
            }
            .content {
                padding: 20px;
            }
            .login-details {
                padding: 14px 16px;
            }
            .login-details .detail {
                flex-direction: column;
                padding: 6px 0;
            }
            .login-details .value {
                margin-top: 2px;
                font-size: 13px;
            }
            .login-details .label {
                font-size: 13px;
            }
            .content h2 {
                font-size: 20px;
            }
            .button {
                padding: 10px 24px;
                font-size: 13px;
                width: 100%;
                text-align: center;
            }
            .btn-group {
                flex-direction: column;
                align-items: center;
            }
            .btn-group .button {
                width: 100%;
                max-width: 280px;
            }
            .action-section .action-text {
                font-size: 13px;
            }
            .footer {
                padding: 16px 20px 20px;
            }
            .security-tips ul li {
                font-size: 12px;
            }
        }
        @media (max-width: 380px) {
            .header h1 {
                font-size: 18px;
            }
            .header p {
                font-size: 12px;
            }
            .content {
                padding: 16px;
            }
            .content h2 {
                font-size: 18px;
            }
            .content p {
                font-size: 13px;
            }
            .login-details .value {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

    <div class="container">

        <!-- Header -->
        <div class="header">
            <h1>Monni<span>fied</span></h1>
            <p>🔐 Account Security Alert</p>
            <span class="badge"><i class="fas fa-shield-alt"></i> New Login Detected</span>
        </div>

        <!-- Content -->
        <div class="content">

            <h2>New Login Detected</h2>

            <p>Hello <strong>{{ $user->name }}</strong>,</p>

            <p>We noticed a new login to your Monnified account. If this was you, you can safely ignore this email.</p>

            <!-- Warning Box -->
            <div class="alert-box warning">
                <strong>⚠️ If you didn't sign in to your account</strong>
                <p>Please <strong>reset your password immediately</strong> and contact our support team.</p>
            </div>

            <!-- Login Details -->
            <div class="login-details">
                <div class="title">📍 Login Details</div>

                <div class="detail">
                    <span class="label">📅 Date & Time</span>
                    <span class="value">{{ $loginTime }}</span>
                </div>

                <div class="detail">
                    <span class="label">🌍 Location</span>
                    <span class="value">{{ $location }}</span>
                </div>

                <div class="detail">
                    <span class="label">🖥️ Device / Browser</span>
                    <span class="value" style="font-size: 13px;">{{ $userAgent }}</span>
                </div>

                <div class="detail">
                    <span class="label">🔢 IP Address</span>
                    <span class="value">{{ $ipAddress }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-section">

                @if($ipAddress && !str_contains($ipAddress, '127.0.0.1'))
                    <p class="action-text">
                        <strong>Wasn't you?</strong> Secure your account now.
                    </p>
                    <div class="btn-group">
                        <a href="{{ $changePasswordUrl }}" class="button button-danger">
                            🔒 Reset Password
                        </a>
                        <a href="mailto:{{ $supportEmail }}" class="button button-outline">
                            📧 Contact Support
                        </a>
                    </div>
                @else
                    <p class="action-text">
                        <strong>✅ This was you?</strong> No action needed.
                    </p>
                    <a href="{{ url('/dashboard') }}" class="button">
                        🚀 Go to Dashboard
                    </a>
                @endif

            </div>

            <!-- Security Tips -->
            <div class="security-tips">
                <p class="title">🛡️ Security Tips:</p>
                <ul>
                    <li>Never share your password with anyone</li>
                    <li>Use a strong, unique password for your account</li>
                    <li>Enable two-factor authentication (coming soon)</li>
                    <li>Always log out from public devices</li>
                    <li>Monitor your account activity regularly</li>
                </ul>
            </div>

            <hr class="divider">

            <div style="text-align: center; padding: 4px 0;">
                <p style="color: #6b7280; font-size: 13px; margin: 0;">
                    <i class="fas fa-lock" style="color: #F15E39;"></i>
                    Your security is our top priority.
                </p>
            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-links">
                <a href="{{ url('/') }}">Home</a>
                <span>•</span>
                <a href="{{ url('/support') }}">Support</a>
                <span>•</span>
                <a href="{{ url('/security') }}">Security</a>
                <span>•</span>
                <a href="{{ url('/privacy') }}">Privacy Policy</a>
                <span>•</span>
                <a href="{{ url('/terms') }}">Terms</a>
            </div>
            <p style="margin: 8px 0 0; color: #9ca3af;">
                &copy; {{ date('Y') }} <strong style="color: #07245D;">Monnified</strong>. All rights reserved.
            </p>
            <p class="disclaimer">
                This is an automated security notification. Please do not reply to this email.
            </p>
        </div>

    </div>

</body>
</html>