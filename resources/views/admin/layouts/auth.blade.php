<!-- resources/views/admin/layouts/auth.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-container {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 24px;
            padding: 48px 40px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }
        .auth-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #07245D, #F6613C);
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 32px;
        }
        .auth-logo .logo {
            font-size: 28px;
            font-weight: 800;
            color: #07245D;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .auth-logo .logo span {
            color: #F6613C;
        }
        .auth-logo .logo i {
            font-size: 24px;
            color: #F6613C;
        }
        .auth-logo .subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-top: 4px;
        }
        .auth-title {
            font-size: 24px;
            font-weight: 700;
            color: #07245D;
            margin-bottom: 4px;
        }
        .auth-subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: #1a1a2e;
            margin-bottom: 6px;
        }
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e8ecf1;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #fafbfc;
            color: #1a1a2e;
            outline: none;
        }
        .form-input:focus {
            border-color: #F6613C;
            box-shadow: 0 0 0 4px rgba(246, 97, 60, 0.08);
            background: #ffffff;
        }
        .form-input::placeholder {
            color: #aab8c8;
        }
        .form-input-icon {
            position: relative;
        }
        .form-input-icon i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 16px;
        }
        .form-input-icon .form-input {
            padding-left: 44px;
        }
        .form-input-icon .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .form-input-icon .toggle-password:hover {
            color: #F6613C;
        }
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .form-options label {
            font-size: 14px;
            color: #6b7280;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-options label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #F6613C;
            cursor: pointer;
        }
        .form-options a {
            font-size: 14px;
            color: #F6613C;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .form-options a:hover {
            color: #07245D;
        }
        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #07245D, #0a3a8a);
            color: #fff;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(7, 36, 93, 0.25);
        }
        .btn-primary:active {
            transform: translateY(0);
        }
        .btn-primary.loading {
            opacity: 0.7;
            pointer-events: none;
        }
        .btn-primary .spinner {
            display: none;
            animation: spin 0.8s linear infinite;
        }
        .btn-primary.loading .spinner {
            display: inline-block;
        }
        .btn-primary.loading .btn-text {
            display: none;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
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
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #6b7280;
        }
        .auth-footer a {
            color: #F6613C;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .auth-footer a:hover {
            color: #07245D;
        }
        .auth-watermark {
            position: absolute;
            font-size: 120px;
            font-weight: 900;
            color: #07245D;
            opacity: 0.02;
            pointer-events: none;
            letter-spacing: 20px;
            transform: rotate(-10deg);
            right: -30px;
            bottom: -30px;
            font-family: 'Inter', sans-serif;
            user-select: none;
        }
        @media (max-width: 480px) {
            .auth-container {
                padding: 32px 20px;
            }
            .auth-logo .logo {
                font-size: 24px;
            }
            .auth-title {
                font-size: 20px;
            }
            .form-options {
                flex-direction: column;
                gap: 8px;
                align-items: flex-start;
            }
            .auth-watermark {
                font-size: 80px;
                right: -20px;
                bottom: -20px;
            }
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <div class="auth-watermark">ADMIN</div>

        <div class="auth-logo">
            <div class="logo">
                <i class="fas fa-shield-alt"></i> Monni<span>fied</span>
            </div>
            <div class="subtitle">Admin Panel</div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>