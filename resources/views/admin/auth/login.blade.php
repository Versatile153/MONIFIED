<!-- resources/views/admin/auth/login.blade.php -->
@extends('admin.layouts.auth')

@section('content')
    <div class="auth-title">Welcome Back, Admin</div>
    <div class="auth-subtitle">Login to your admin dashboard</div>

    <form method="POST" action="{{ route('admin.login.submit') }}" id="loginForm">
        @csrf

        <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="form-input-icon">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" class="form-input" 
                       placeholder="admin@example.com" 
                       value="{{ old('email') }}" required autofocus>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="form-input-icon">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="form-input" 
                       placeholder="Enter your password" required>
                <span class="toggle-password" onclick="togglePassword(this)">
                    <i class="fas fa-eye-slash"></i>
                </span>
            </div>
        </div>

        <div class="form-options">
            <label>
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                Remember me
            </label>
            <a href="{{ route('admin.forgot.password') }}">Forgot Password?</a>
        </div>

        <button type="submit" class="btn btn-primary" id="loginBtn">
            <span class="btn-text"><i class="fas fa-sign-in-alt"></i> Login</span>
            <i class="fas fa-spinner spinner"></i>
        </button>
    </form>

    <div class="auth-footer">
        <span>Secure admin panel access</span>
    </div>

    <script>
        function togglePassword(element) {
            const input = element.parentElement.querySelector('input');
            const icon = element.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye-slash';
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
        });
    </script>
@endsection