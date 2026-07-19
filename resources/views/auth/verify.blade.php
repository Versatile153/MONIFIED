<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification | Digital Online Product</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        :root {
            --primary-bg: #f0f4ff; /* Light, soft background */
            --accent-gradient: linear-gradient(135deg, #6b73ff, #ff7b54);
            --accent-color: #ff7b54;
            --accent-hover: #ff5722;
            --text-light: #ffffff;
            --text-dark: #2d3748;
            --text-muted: rgba(45, 55, 72, 0.8);
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --glass-bg: rgba(255, 255, 255, 0.9);
            --success-bg: rgba(72, 187, 120, 0.2);
        }

        *, *:before, *:after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--primary-bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Redesigned SVG Background */
        .background-svg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.05; /* Very subtle */
            pointer-events: none;
        }

        .verification-container {
            max-width: 450px;
            background: var(--glass-bg);
            backdrop-filter: blur(5px);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: var(--shadow);
            position: relative;
            z-index: 1;
            animation: fadeIn 0.5s ease-out;
        }

        .verification-container .icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            display: block;
            filter: drop-shadow(0 2px 5px rgba(255, 123, 84, 0.2));
        }

        .verification-container h3 {
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 15px;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .verification-container p {
            font-size: 0.95rem;
            line-height: 1.6;
            color: var(--text-muted);
            margin-bottom: 15px;
        }

        .btn-custom {
            background: var(--accent-color);
            border: none;
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-light);
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 123, 84, 0.3);
        }

        .btn-custom:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 87, 34, 0.4);
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--text-dark);
            border: none;
            padding: 10px;
            border-radius: 10px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            animation: slideIn 0.3s ease-out;
        }

        .footer-text {
            font-size: 0.8rem;
            margin-top: 25px;
            color: var(--text-muted);
            opacity: 0.9;
        }

        /* Animations */
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            0% { opacity: 0; transform: translateX(-20px); }
            100% { opacity: 1; transform: translateX(0); }
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .verification-container {
                padding: 25px;
                margin: 0 15px;
            }
            .verification-container h3 {
                font-size: 1.5rem;
            }
            .btn-custom {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
            .icon {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>
<body>

<!-- Redesigned SVG Background -->
<svg class="background-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 810" preserveAspectRatio="xMidYMid slice">
    <defs>
        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#6b73ff;stop-opacity:0.2" />
            <stop offset="100%" style="stop-color:#ff7b54;stop-opacity:0.2" />
        </linearGradient>
    </defs>
    <path fill="url(#gradient)" d="M0,400 Q360,450,720,400 T1440,400" />
    <circle cx="200" cy="200" r="100" fill="none" stroke="#6b73ff" stroke-width="1" opacity="0.3" />
    <circle cx="1240" cy="600" r="80" fill="none" stroke="#ff7b54" stroke-width="1" opacity="0.3" />
</svg>

<div class="verification-container">
    <!-- SVG Icon -->
    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#ff7b54" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
        <polyline points="22,6 12,13 2,6"/>
    </svg>

    <h3>{{ __('Verify Your Email Address') }}</h3>

    @if (session('resent'))
        <div class="alert alert-success">
            {{ __('A fresh verification link has been sent to your email address.') }}
        </div>
    @endif

    <p>{{ __('Thank you for signing up! Please check your email for a verification link before proceeding.') }}</p>
    
    <p>{{ __('If you did not receive the email') }},</p>

    <form method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button type="submit" class="btn-custom">{{ __('Click Here to Request Another') }}</button>
    </form>

    <p class="footer-text">© {{ date('Y') }} Digital Online Product. All rights reserved.</p>
</div>

</body>
</html>