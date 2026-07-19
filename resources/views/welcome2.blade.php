
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create an account</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="keywords" content="Red Bull, register, sign up, create account, energy drink">
    <meta name="description" content="Create your Red Bull account to access exclusive content and experiences.">
    
    <!-- Open Graph / Social Media Meta Tags -->
    <meta property="og:title" content="Create your Red Bull account">
    <meta property="og:description" content="Join the Red Bull community and unlock exclusive content.">
    <meta property="og:image" content="https://i.imgur.com/LLcPNNR.png">
    <meta property="og:url" content="https://iredbulls.com/reg">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Red Bull">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Create your Red Bull account">
    <meta name="twitter:description" content="Join the Red Bull community and unlock exclusive content.">
    <meta name="twitter:image" content="https://i.imgur.com/LLcPNNR.png">
    <meta name="twitter:site" content="@redbull">
    
    <!-- Additional SEO / Social Tags -->
    <meta property="og:locale" content="en_US">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://iredbulls.com/reg">
    
    <!-- Favicon / App Icons -->
    <link rel="icon" type="image/png" href="https://iredbulls.com/hui/favicon.png">
    <link rel="apple-touch-icon" href="https://iredbulls.com/hui/apple-touch-icon.png">
    
    <!-- CSRF Token for Laravel -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="/Lay/css/layui.css">
    <script src="/Lay/layui.js"></script>
    <script src="/js/comm.js?v123"></script>
    <script src="/js/jquery-1.11.0.min.js"></script>
    <link href="/css/main.css?v2.7" rel="stylesheet" />
    
    <!-- Schema.org structured data for better SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "Create an account - Red Bull",
        "description": "Create your Red Bull account to access exclusive content and experiences.",
        "url": "https://iredbulls.com/reg",
        "publisher": {
            "@type": "Organization",
            "name": "Red Bull"
        }
    }
    </script>
    
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        body {
            background: linear-gradient(to bottom, #0B001A, #4A1A96) !important;
            background-size: 100% 100% !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Main Container - exactly matches screenshot */
        .main-container {
            max-width: 450px;
            width: 100%;
            margin: 0 auto;
            padding: 20px 24px 40px;
            position: relative;
        }

        /* Logo - pushed further up with minimal padding */
        .logo-container {
            width: 100%;
            text-align: center;
            padding: 0 0 16px;
            margin-top: -10px;
        }

        .logo-container img {
            height: 70px;
            width: auto;
        }

        /* Form Container */
        .form-container {
            width: 100%;
        }

        /* Input wrapper - matches screenshot style */
        .input-wrapper {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1px solid #6C2BD9;
            border-radius: 8px;
            height: 52px;
            padding: 0 14px;
            width: 100%;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .input-wrapper:focus-within {
            border-color: #4A1A96;
            box-shadow: 0 0 0 3px rgba(108, 43, 217, 0.15);
        }

        .input-wrapper.has-error {
            border-color: #ff4757 !important;
            box-shadow: 0 0 0 3px rgba(255, 71, 87, 0.15) !important;
        }

        .country-code {
            color: #333;
            font-size: 17px;
            font-weight: 600;
            flex-shrink: 0;
            padding-right: 8px;
            border-right: 1px solid #ddd;
            margin-right: 10px;
        }

        .input-wrapper input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            height: 100%;
            font-size: 17px;
            color: #000;
            padding: 0;
            min-width: 0;
        }

        .input-wrapper input::placeholder {
            color: #999;
            font-size: 16px;
        }

        .input-wrapper input[type="number"]::-webkit-inner-spin-button,
        .input-wrapper input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .input-wrapper input[type="number"] {
            -moz-appearance: textfield;
        }

        /* Password toggle */
        .password-toggle {
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 24px;
            padding: 0 4px;
            color: #6C2BD9;
            flex-shrink: 0;
            height: 100%;
            display: flex;
            align-items: center;
            transition: color 0.2s, transform 0.1s;
        }

        .password-toggle:hover {
            color: #4A1A96;
            transform: scale(1.1);
        }

        .password-toggle:active {
            transform: scale(0.9);
        }

        /* SMS & Verification containers */
        .sms-container,
        .ver-container {
            display: flex;
            gap: 10px;
            width: 100%;
        }

        .sms-container .sms-input,
        .ver-container .ver-input {
            flex: 1;
            min-width: 0;
        }

        .sms-container .sms-btn,
        .ver-container .ver-img {
            flex-shrink: 0;
        }

        .sms-container .sms-btn {
            width: 110px;
        }

        .ver-container .ver-img {
            width: 120px;
        }

        .sms-btn-custom {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(to right, #6C2BD9, #4A1A96);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.1s;
            white-space: nowrap;
        }

        .sms-btn-custom:hover:not(:disabled) {
            opacity: 0.85;
            transform: scale(1.02);
        }

        .sms-btn-custom:active:not(:disabled) {
            transform: scale(0.98);
        }

        .sms-btn-custom:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .verify-img {
            width: 100%;
            height: 52px;
            border-radius: 8px;
            cursor: pointer;
            border: 1px solid #6C2BD9;
            object-fit: cover;
            transition: opacity 0.2s, transform 0.1s;
        }

        .verify-img:hover {
            opacity: 0.8;
            transform: scale(1.02);
        }

        .verify-img:active {
            transform: scale(0.98);
        }

        /* Error messages */
        .error-message {
            color: #ff4757;
            font-size: 13px;
            margin-top: 4px;
            padding-left: 4px;
            display: block;
            text-align: left;
        }

        /* Register Button - matches screenshot */
        .register-btn {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 40px;
            background: linear-gradient(to right, #6C2BD9, #4A1A96);
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.1s, box-shadow 0.2s;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(108, 43, 217, 0.3);
        }

        .register-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 43, 217, 0.4);
        }

        .register-btn:active {
            transform: scale(0.98);
            box-shadow: 0 2px 10px rgba(108, 43, 217, 0.2);
        }

        /* Login link - matches screenshot */
        .login-link-container {
            text-align: center;
            margin-top: 30px;
            color: #fff;
            font-size: 16px;
        }

        .login-link-container a {
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
            transition: opacity 0.2s, text-decoration 0.2s;
            border-bottom: 1px solid transparent;
        }

        .login-link-container a:hover {
            text-decoration: underline;
            opacity: 0.8;
            border-bottom-color: rgba(255,255,255,0.3);
        }

        /* Hide/show elements */
        .hidden {
            display: none !important;
        }

        /* Form spacing */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group:last-of-type {
            margin-bottom: 0;
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .main-container {
                padding: 12px 16px 30px;
            }

            .sms-container .sms-btn {
                width: 90px;
            }

            .ver-container .ver-img {
                width: 100px;
            }

            .sms-btn-custom {
                font-size: 12px;
                height: 48px;
            }

            .logo-container img {
                height: 60px;
            }

            .logo-container {
                padding: 0 0 12px;
                margin-top: -6px;
            }

            .input-wrapper {
                height: 48px;
            }

            .input-wrapper input {
                font-size: 15px;
            }

            .register-btn {
                height: 48px;
                font-size: 18px;
            }
        }

        /* LayUI override - keep checkbox style consistent */
        .layui-form-item .layui-form-checkbox[lay-skin=primary] {
            margin-top: 4px;
        }

        .layui-form-item .layui-form-checkbox[lay-skin=primary] {
            margin-top: 2px;
            padding-left: 22px;
            background: rgba(255, 255, 255, 0.00) !important;
        }

        .layui-form-item .layui-form-checkbox[lay-skin=primary] {
            margin-top: 2px;
            padding-left: 22px;
        }

        .layui-form-checkbox[lay-skin=primary] span {
            padding-left: 0;
            padding-right: 15px;
            line-height: 18px;
            background: 0 0;
            color: #3166fa;
        }

        .layui-form-pane .layui-form-checkbox {
            margin: 5px 3px 4px 2px;
        }

        .layui-form-checked[lay-skin=primary] i {
            border-color: #6C2BD9 !important;
            background: linear-gradient(to right, #6C2BD9, #4A1A96);
            color: #fff;
            border-radius: 5px;
        }

        .layui-form-item .layui-form-checkbox[lay-skin=primary] {
            margin-top: 2px;
            padding-left: 22px;
            background: #6C2BD9;
        }

        .layui-btn-disabled,
        .layui-btn-disabled:active,
        .layui-btn-disabled:hover {
            border-color: #eee !important;
            background-color: #FBFBFB !important;
            color: rgb(59, 64, 58) !important;
            cursor: not-allowed !important;
            opacity: 1;
        }

        /* Hide number arrows for Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        /* Loading state for buttons */
        .register-btn.loading {
            opacity: 0.7;
            cursor: wait;
            pointer-events: none;
        }

        .register-btn.loading::after {
            content: " ...";
        }

        .sms-btn-custom.loading {
            opacity: 0.7;
            cursor: wait;
            pointer-events: none;
        }
    </style>
</head>
<body>

    <input type="hidden" id="moblie_qu_hid" value="234" />
    <input type="hidden" id="reg_t14" value="" />
    <input type="hidden" id="reg_t15" value="" />
    <input type="hidden" id="ma" value="" />

    <div class="main-container">
        <!-- Logo - pushed further up with increased size -->
        <div class="logo-container">
            <img src="https://i.imgur.com/LLcPNNR.png" alt="Red Bull" />
        </div>

        <!-- Registration Form -->
        <div class="form-container">
            <form method="POST" action="{{ route('register') }}" id="regForm" novalidate>
                @csrf

                <!-- Mobile / Phone -->
                <div class="form-group">
                    <div class="input-wrapper @error('moblie') has-error @enderror">
                        <span class="country-code" id="moblie_qu">+234</span>
                        <input type="number" id="moblie" name="moblie" pattern="[0-9]*"
                               oninput="if(value.length>11)value=value.slice(0,11)"
                               placeholder="Please enter your mobile number"
                               autocomplete="off"
                               value="{{ old('moblie') }}"
                               required>
                    </div>
                    @error('moblie')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- SMS Code (hidden by default) -->
                <div class="form-group hidden" id="SMS">
                    <div class="sms-container">
                        <div class="sms-input">
                            <div class="input-wrapper @error('phonecode') has-error @enderror">
                                <input type="text" id="phonecode" name="phonecode" maxlength="6"
                                       placeholder="SMS code"
                                       autocomplete="off"
                                       value="{{ old('phonecode') }}">
                            </div>
                        </div>
                        <div class="sms-btn">
                            <button class="sms-btn-custom" id="sendcode" type="button">Send</button>
                        </div>
                    </div>
                    @error('phonecode')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Login Password -->
                <div class="form-group">
                    <div class="input-wrapper @error('password') has-error @enderror">
                        <input type="password" id="password" name="password" maxlength="20"
                               placeholder="Login password"
                               autocomplete="off"
                               required>
                        <button type="button" class="password-toggle" id="togglePassword1" aria-label="Toggle password visibility">
                            👁️
                        </button>
                    </div>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Repeat Password -->
                <div class="form-group">
                    <div class="input-wrapper @error('password_confirmation') has-error @enderror">
                        <input type="password" id="password1" name="password_confirmation" maxlength="20"
                               placeholder="Repeat password"
                               autocomplete="off"
                               required>
                        <button type="button" class="password-toggle" id="togglePassword2" aria-label="Toggle password visibility">
                            👁️
                        </button>
                    </div>
                    @error('password_confirmation')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Invitation Code -->
                <div class="form-group">
                    <div class="input-wrapper @error('invitation') has-error @enderror">
                        <input type="text" id="invitation" name="invitation" maxlength="6"
                               placeholder="Invitation code"
                               autocomplete="off"
                               value="{{ old('invitation') }}">
                    </div>
                    @error('invitation')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Verification Code (hidden by default) -->
                <div class="form-group hidden" id="Ver">
                    <div class="ver-container">
                        <div class="ver-input">
                            <div class="input-wrapper @error('code') has-error @enderror">
                                <input type="text" id="code" name="code" maxlength="4"
                                       placeholder="Verification code"
                                       autocomplete="off"
                                       value="{{ old('code') }}">
                            </div>
                        </div>
                        <div class="ver-img">
                            <img class="verify-img" id="verifyImg" src="" alt="Verification code" title="Click to refresh" />
                        </div>
                    </div>
                    @error('code')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Register Button -->
                <div class="form-group" style="margin-top: 30px;">
                    <button class="register-btn" id="reg" type="submit">
                        Create an account now
                    </button>
                </div>

                <!-- Login Link -->
                <div class="login-link-container">
                    <span>I've already registered an account,</span>
                    <a href="{{ route('login') }}" id="signin">I'll log in now.</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Hidden elements -->
    <a href="" target="_blank" style="display:none;"><span id="jump"></span></a>

    <!-- Scripts -->
    <script src="/Lay/layui.js"></script>
    <script>
        // ============================================================
        // PASSWORD TOGGLE - Pure JavaScript (most reliable)
        // ============================================================
        document.addEventListener('DOMContentLoaded', function() {
            // First password toggle
            var toggle1 = document.getElementById('togglePassword1');
            var pwd1 = document.getElementById('password');
            if (toggle1 && pwd1) {
                // Remove existing listeners by cloning
                var newToggle1 = toggle1.cloneNode(true);
                toggle1.parentNode.replaceChild(newToggle1, toggle1);
                newToggle1.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (pwd1.type === 'password') {
                        pwd1.type = 'text';
                        this.textContent = '🙈';
                        this.setAttribute('aria-label', 'Hide password');
                    } else {
                        pwd1.type = 'password';
                        this.textContent = '👁️';
                        this.setAttribute('aria-label', 'Show password');
                    }
                });
            }

            // Second password toggle
            var toggle2 = document.getElementById('togglePassword2');
            var pwd2 = document.getElementById('password1');
            if (toggle2 && pwd2) {
                var newToggle2 = toggle2.cloneNode(true);
                toggle2.parentNode.replaceChild(newToggle2, toggle2);
                newToggle2.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (pwd2.type === 'password') {
                        pwd2.type = 'text';
                        this.textContent = '🙈';
                        this.setAttribute('aria-label', 'Hide password');
                    } else {
                        pwd2.type = 'password';
                        this.textContent = '👁️';
                        this.setAttribute('aria-label', 'Show password');
                    }
                });
            }

            // Real-time password match validation
            var pwd1Input = document.getElementById('password');
            var pwd2Input = document.getElementById('password1');
            if (pwd1Input && pwd2Input) {
                function validatePasswordMatch() {
                    if (pwd2Input.value.length > 0 && pwd1Input.value !== pwd2Input.value) {
                        pwd2Input.closest('.input-wrapper').classList.add('has-error');
                    } else {
                        pwd2Input.closest('.input-wrapper').classList.remove('has-error');
                    }
                }
                pwd1Input.addEventListener('input', validatePasswordMatch);
                pwd2Input.addEventListener('input', validatePasswordMatch);
            }

            // Mobile number input enhancement - auto focus
            var mobileInput = document.getElementById('moblie');
            if (mobileInput) {
                mobileInput.addEventListener('focus', function() {
                    this.select();
                });
            }
        });

        // ============================================================
        // LAYUI CONFIG
        // ============================================================
        layui.config({
            base: '/Lay/lay/modules/'
        }).use(['form', 'dropdown', 'layedit', 'jquery', 'layer', 'cookie'], function() {
            var $ = layui.jquery,
                layer = layui.layer;
            var cookie = layui.cookie;
            var form = layui.form;

            $(document).ready(function() {

                // ============================================================
                // VERIFICATION CODE - GUID generation & refresh
                // ============================================================
                function S4() {
                    return (((1 + Math.random()) * 0x10000) | 0).toString(16).substring(1);
                }

                function guid() {
                    return (S4() + S4() + "-" + S4() + "-" + S4() + "-" + S4() + "-" + S4() + S4() + S4());
                }

                var ma = guid();
                $("#ma").val(ma);
                $("#verifyImg").attr("src", "/Include/valiCode.aspx?c=" + ma + "");

                $("#verifyImg").click(function() {
                    var ma = guid();
                    $("#ma").val(ma);
                    $("#verifyImg").attr("src", "/Include/valiCode.aspx?c=" + ma + "");
                });

                // ============================================================
                // INVITATION CODE - from URL or cookie
                // ============================================================
                function getUrlParam1(name) {
                    var reg = new RegExp("(^|&)" + name + "=([^&]*)(&|$)");
                    var r = window.location.search.substr(1).match(reg);
                    if (r != null) return unescape(r[2]);
                    return "";
                }

                var code = getUrlParam1("c");
                if (code != "") {
                    var invcode = $.cookie('invcode');
                    if (invcode != code) {
                        $.cookie('invcode', code, { expires: 1 });
                        $("#invitation").attr("readonly", "readonly");
                        $("#invitation").val(code);
                    } else {
                        $("#invitation").attr("readonly", "readonly");
                        $("#invitation").val(invcode);
                    }
                } else {
                    var invcode = $.cookie('invcode');
                    if (invcode != null) {
                        $("#invitation").attr("readonly", "readonly");
                        $("#invitation").val(invcode);
                    }
                }

                // ============================================================
                // SMS CODE - send with countdown
                // ============================================================
                var countdown = 120;

                $(document).on("click", '#sendcode', function() {
                    var moblie_qu = $("#moblie_qu_hid").val();
                    var moblie = $("#moblie").val();
                    var $btn = $(this);

                    // Validate mobile number
                    if (!moblie || moblie.length < 10) {
                        if (typeof error === 'function') {
                            error('Please enter a valid mobile number');
                        } else {
                            layer.msg('Please enter a valid mobile number', { icon: 5, time: 2000 });
                        }
                        return;
                    }

                    // Check if mobile has error
                    if ($('#moblie').closest('.input-wrapper').hasClass('has-error')) {
                        if (typeof error === 'function') {
                            error('Please fix the mobile number error first');
                        } else {
                            layer.msg('Please fix the mobile number error first', { icon: 5, time: 2000 });
                        }
                        return;
                    }

                    $btn.prop('disabled', true);
                    $btn.text('Sending...');
                    $btn.addClass('loading');

                    var index = layer.load(1);
                    var url = "/ashx/LoginServer.ashx";
                    var pm = {
                        action: "sendphonecode",
                        moblie: moblie,
                        moblie_qu: moblie_qu,
                        time: Math.random()
                    };

                    $.getJSON(url, pm,
                        function(json) {
                            if (json.State == "200") {
                                if (typeof error === 'function') error(json.JsonResult);
                                else layer.msg(json.JsonResult, { icon: 1, time: 2000 });
                                settime($btn);
                            }
                            if (json.State == "300") {
                                if (typeof error === 'function') error(json.JsonResult);
                                else layer.msg(json.JsonResult, { icon: 5, time: 2000 });
                                $btn.prop('disabled', false);
                                $btn.text('Send');
                                $btn.removeClass('loading');
                            }
                            layer.close(index);
                        }).fail(function() {
                            $btn.prop('disabled', false);
                            $btn.text('Send');
                            $btn.removeClass('loading');
                            layer.close(index);
                            layer.msg('Network error, please try again', { icon: 5, time: 2000 });
                        });
                });

                function settime($btn) {
                    if (countdown == 0) {
                        $btn.prop('disabled', false);
                        $btn.text('Send');
                        $btn.removeClass('loading');
                        countdown = 120;
                        return;
                    } else {
                        $btn.prop('disabled', true);
                        $btn.text(countdown + 's');
                        countdown--;
                    }
                    setTimeout(function() {
                        settime($btn);
                    }, 1000);
                }

                // ============================================================
                // PASSWORD TOGGLE - jQuery fallback (extra reliability)
                // ============================================================
                $(document).on('click', '#togglePassword1, #togglePassword2', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var targetId = $(this).attr('id');
                    var passwordField = targetId === 'togglePassword1' ? $('#password') : $('#password1');
                    var currentType = passwordField.attr('type');
                    if (currentType === 'password') {
                        passwordField.attr('type', 'text');
                        $(this).text('🙈');
                    } else {
                        passwordField.attr('type', 'password');
                        $(this).text('👁️');
                    }
                });

                // ============================================================
                // FORM SUBMIT - validation before submission
                // ============================================================
                $('#regForm').on('submit', function(e) {
                    var moblie = $('#moblie').val();
                    var password = $('#password').val();
                    var password1 = $('#password1').val();

                    // Remove any existing error classes
                    $('.input-wrapper').removeClass('has-error');

                    var hasError = false;

                    if (!moblie || moblie.length < 10) {
                        $('#moblie').closest('.input-wrapper').addClass('has-error');
                        if (typeof error === 'function') {
                            error('Please enter a valid mobile number');
                        } else {
                            layer.msg('Please enter a valid mobile number', { icon: 5, time: 2000 });
                        }
                        hasError = true;
                    }

                    if (!password || password.length < 6) {
                        $('#password').closest('.input-wrapper').addClass('has-error');
                        if (!hasError) {
                            if (typeof error === 'function') {
                                error('Password must be at least 6 characters');
                            } else {
                                layer.msg('Password must be at least 6 characters', { icon: 5, time: 2000 });
                            }
                        }
                        hasError = true;
                    }

                    if (!password1 || password1.length < 6) {
                        $('#password1').closest('.input-wrapper').addClass('has-error');
                        if (!hasError) {
                            if (typeof error === 'function') {
                                error('Please repeat your password');
                            } else {
                                layer.msg('Please repeat your password', { icon: 5, time: 2000 });
                            }
                        }
                        hasError = true;
                    }

                    if (password && password1 && password !== password1) {
                        $('#password1').closest('.input-wrapper').addClass('has-error');
                        if (!hasError) {
                            if (typeof error === 'function') {
                                error('Passwords do not match');
                            } else {
                                layer.msg('Passwords do not match', { icon: 5, time: 2000 });
                            }
                        }
                        hasError = true;
                    }

                    if (hasError) {
                        e.preventDefault();
                        // Focus on the first error field
                        $('.has-error input').first().focus();
                        return false;
                    }

                    // Show loading state on button
                    $('#reg').addClass('loading');
                    $('#reg').prop('disabled', true);

                    return true;
                });

                // ============================================================
                // ENTER key support - trigger form submit
                // ============================================================
                $('.input-wrapper input').on('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        $('#regForm').submit();
                    }
                });

            }); // end document ready
        }); // end layui use

        // ============================================================
        // ERROR HELPER - if not defined in comm.js
        // ============================================================
        if (typeof error !== 'function') {
            function error(msg) {
                if (typeof layer !== 'undefined') {
                    layer.msg(msg, { icon: 5, time: 3000 });
                } else {
                    alert(msg);
                }
            }
        }
    </script>
</body>
</html>
