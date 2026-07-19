<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Log in</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="keywords" content="Red Bull, login, sign in, account">
    <meta name="description" content="Log in to your Red Bull account to access exclusive content and experiences.">
    
    <!-- Open Graph / Social Media Meta Tags -->
    <meta property="og:title" content="Log in to your Red Bull account">
    <meta property="og:description" content="Access your Red Bull account and unlock exclusive content.">
    <meta property="og:image" content="https://i.imgur.com/LLcPNNR.png">
    <meta property="og:url" content="https://iredbulls.com/login">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Red Bull">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Log in to your Red Bull account">
    <meta name="twitter:description" content="Access your Red Bull account and unlock exclusive content.">
    <meta name="twitter:image" content="https://i.imgur.com/LLcPNNR.png">
    <meta name="twitter:site" content="@redbull">
    
    <!-- Additional SEO / Social Tags -->
    <meta property="og:locale" content="en_US">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://iredbulls.com/login">
    
    <!-- Favicon / App Icons -->
    <link rel="icon" type="image/png" href="https://iredbulls.com/hui/favicon.png">
    <link rel="apple-touch-icon" href="https://iredbulls.com/hui/apple-touch-icon.png">
    
    <!-- CSRF Token for Laravel -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="/Lay/css/layui.css">
    <script src="/Lay/layui.js"></script>
    <script src="/js/comm.js"></script>
    <script src="/js/jquery-1.11.0.min.js"></script>
    <link href="/css/main.css?v2.7" rel="stylesheet" />
    
    <!-- Schema.org structured data for better SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "Log in - Red Bull",
        "description": "Log in to your Red Bull account to access exclusive content and experiences.",
        "url": "https://iredbulls.com/login",
        "publisher": {
            "@type": "Organization",
            "name": "Red Bull"
        }
    }
    </script>
    
    <style>
        /* ── original styles – kept exactly ── */
        html, body {
            width: 100%;
            height: 100%;
        }

        .divxxx {
            width: 60px;
            height: 60px;
            position: fixed;
            z-index: 101;
            bottom: 15%;
            right: -15px;
        }

        .layui-form-checkbox[lay-skin=primary]:hover i {
            border-color: #000;
            color: #fff;
            border-radius: 5px;
        }

        .layui-form-item .layui-form-checkbox[lay-skin=primary] {
            margin-top: 4px;
            border-radius: 5px;
        }

        .layui-form-item .layui-form-checkbox[lay-skin=primary] {
            margin-top: 2px;
            padding-left: 22px;
            background: rgba(0, 0, 0, 0.00) !important;
            border-radius: 5px;
        }

        .layui-form-item .layui-form-checkbox[lay-skin=primary] {
            margin-top: 2px;
            padding-left: 22px;
            border-radius: 5px;
        }

        .layui-form-checkbox[lay-skin=primary] span {
            padding-left: 0;
            padding-right: 15px;
            line-height: 18px;
            background: 0 0;
            color: #fff;
            border-radius: 5px;
            font-size: 12px;
        }

        .layui-form-pane .layui-form-checkbox {
            margin: 5px 3px 4px 2px;
            border-radius: 5px;
        }

        .layui-form-checked[lay-skin=primary] i {
            border-color: #fff !important;
            background: linear-gradient(to right, #000, #000);
            color: #fff !important;
            border-radius: 5px;
        }

        .layui-form-item .layui-form-checkbox[lay-skin=primary] {
            margin-top: 2px;
            padding-left: 22px;
            background: #000;
            border-radius: 5px;
        }

        .layui-form-item {
            margin-bottom: 6px;
            clear: both;
            *zoom: 1;
        }

        div#div1 {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            z-index: -1;
        }

            div#div1 > img {
                height: 100%;
                width: 100%;
                border: 0;
            }

        .inputdiv {
            display: flex;
            align-items: center;
            border: 1px solid #000 !important;
            background-color: #fff !important;
            height: 45px;
            line-height: 45px;
            padding: 0px 10px;
            border-radius: 5px;
            color: #000;
            width: 100%;
            box-sizing: border-box;
        }

        .inputdiv .layui-input {
            border-style: none;
            background-color: #fff !important;
            flex: 1;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
            height: 100%;
            padding: 0 8px;
        }

        .inputdiv input {
            flex: 1;
            width: 100%;
            min-width: 0;
        }

        .bgimg {
            position: absolute;
            height: 95%;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            margin: auto;
            width: 90%;
            padding: 10px;
            padding-top: 4px;
            background: rgba(255, 255, 255, 0.50);
            color: #000;
            border-radius: 5px;
        }

        .topname {
            line-height: 46px;
            font-weight: 700;
            width: 50%;
            text-align: center;
            color: #fff;
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            bottom: 0;
            margin: auto;
        }

        .layui-container {
            position: relative;
            margin: 0 auto;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .ttt {
            margin: 0;
            position: absolute;
            top: 0;
            bottom: 0;
            z-index: 10;
            width: 100%;
            max-width: 450px;
            margin-top: 200px;
        }

        div#div1 {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            z-index: -1;
        }

            div#div1 > img {
                height: 100%;
                width: 100%;
                border: 0;
            }

        input::-webkit-input-placeholder {
            color: #2D3B60;
        }
        .nav {
            width: 100%;
            position: fixed;
            bottom: 0px;
            background: linear-gradient(to bottom,#00162b,#00162b);
            z-index: 100;
            text-align: center;
            max-width: 450px;
            left: 50%;
            transform: translate(-50%,0%);
        }

            .nav div {
                float: left;
                display: inline-block;
                width: 25%;
                font-size: 20px;
                height: 46px;
                line-height: 18px;
                text-align: center;
                color: #666;
                margin-top: 8px;
                font-family: pingfang-jian,uniicons;
            }

                .nav div span:nth-child(3) {
                    font-size: 12px;
                }

        .top {
            background: #fff;
            z-index: 100;
            width: 100%;
            height: 50px;
            position: fixed;
            max-width: 450px;
            left: 50%;
            transform: translate(-50%,-50%);
            top: 25px;
        }

        .btn {
            width: 100%;
            border-width: 1px;
            border-color: #e6e6e6;
            border-style: solid;
            border-radius: 5px;
            box-shadow: 0 5px 5px 0 rgb(0 0 0 / 10%);
        }

        .btn1 {
            width: 100%;
            border-width: 1px;
            border-color: #d3cfcf;
            border-style: solid;
            border-radius: 5px;
            box-shadow: 0 5px 5px 0 rgb(0 0 0 / 10%);
        }

        body .demo .layui-layer-content {
            position: relative;
            text-align: center;
            background-color: green;
            color: #fff;
            word-break: break-all;
            overflow: hidden;
            font-size: 14px;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .password-toggle {
            background: transparent;
            border: none;
            color: #2D3B60;
            font-size: 20px;
            cursor: pointer;
            padding: 0 8px;
            line-height: 45px;
            height: 45px;
            outline: none;
            flex-shrink: 0;
            z-index: 10;
            position: relative;
        }

        .password-toggle:hover {
            color: #000;
        }

        .laravel-error {
            color: #ff6b6b;
            font-size: 13px;
            margin-top: 4px;
            padding-left: 6px;
            text-align: left;
            background: rgba(255, 0, 0, 0.05);
            border-radius: 4px;
            padding: 4px 10px;
            display: inline-block;
        }

        .inputdiv.has-error {
            border-color: #ff6b6b !important;
            box-shadow: 0 0 0 2px rgba(255, 107, 107, 0.2);
        }

        .forgot-link {
            color: #fff;
            font-size: 14px;
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.2s;
            cursor: pointer;
        }

        .forgot-link:hover {
            opacity: 1;
            text-decoration: underline;
        }

        .top-forgot {
            float: right;
            width: auto !important;
            margin-right: 2%;
        }

        .layui-form-checkbox[lay-skin=primary] span {
            color: #fff !important;
            font-size: 14px !important;
            font-weight: normal;
        }

        .layui-form-checkbox[lay-skin=primary] {
            background: transparent !important;
        }

        .layui-form-checkbox[lay-skin=primary] i {
            border-color: #ccc !important;
            background: rgba(255,255,255,0.2) !important;
        }

        .layui-form-checked[lay-skin=primary] i {
            border-color: #fff !important;
            background: #00162b !important;
        }

        .remember-label {
            color: #fff;
            font-size: 14px;
            cursor: pointer;
            margin-left: 2px;
        }

        /* ── brand update (purple, black, white) – only colours ── */
        body {
            background: linear-gradient(to bottom, #0B001A, #4A1A96) !important;
            background-size: 100% 100% !important;
        }

        .nav {
            background: linear-gradient(to bottom, #0B001A, #0B001A) !important;
        }

        .layui-form-checked[lay-skin=primary] i {
            background: linear-gradient(to right, #6C2BD9, #6C2BD9) !important;
        }

        .layui-form-item .layui-form-checkbox[lay-skin=primary] {
            background: #6C2BD9 !important;
        }

        .inputdiv {
            border-color: #6C2BD9 !important;
            background-color: #fff !important;
        }

        .inputdiv input {
            background-color: #fff !important;
            color: #000 !important;
        }
        .inputdiv .layui-input {
            background-color: #fff !important;
        }

        .layui-btn {
            background-image: linear-gradient(to right, #6C2BD9, #4A1A96) !important;
            background: #6C2BD9 !important;
        }

        .forgot-link {
            color: #fff;
        }

        .remember-label {
            color: #fff;
        }

        .layui-form-checkbox[lay-skin=primary] span {
            color: #fff !important;
        }

        .layui-form-checkbox[lay-skin=primary] i {
            border-color: #6C2BD9 !important;
            background: rgba(108, 43, 217, 0.2) !important;
        }

        .layui-form-checked[lay-skin=primary] i {
            border-color: #fff !important;
            background: #6C2BD9 !important;
        }

        .password-toggle {
            color: #6C2BD9;
        }
        .password-toggle:hover {
            color: #000;
        }

        /* logo container – brand image replaced */
        .logo-wrapper img {
            content: url("https://i.imgur.com/ADVd5A5.jpeg");
            height: 40px;
            width: auto;
        }
        /* fallback if img src is used inline */
        .logo-img {
            height: 55px !important;  /* increased logo size */
            width: auto;
        }

        /* ── increased font sizes ── */
        .inputdiv input,
        .inputdiv .layui-input {
            font-size: 17px !important;
        }

        .inputdiv .prefix-text,
        #moblie_qu {
            font-size: 17px !important;
        }

        .layui-btn {
            font-size: 22px !important;
            height: 48px !important;
            line-height: 48px !important;
        }

        .remember-label,
        .layui-form-checkbox[lay-skin=primary] span {
            font-size: 16px !important;
        }

        .forgot-link {
            font-size: 16px !important;
        }

        #lancn,
        #lancn a,
        .signup-text {
            font-size: 16px !important;
        }

        .password-toggle {
            font-size: 24px !important;
        }

        .inputdiv {
            height: 52px !important;
            line-height: 52px !important;
        }

        .inputdiv input {
            height: 52px !important;
        }

        .password-toggle {
            height: 52px !important;
            line-height: 52px !important;
        }

        .layui-form-item {
            margin-bottom: 10px !important;
        }

        /* logo container height increased */
        .logo-container {
            height: 200px !important;
            line-height: 200px !important;
        }

        /* Loading state for button */
        .layui-btn.loading {
            opacity: 0.7;
            cursor: wait;
            pointer-events: none;
        }

        .layui-btn.loading::after {
            content: " ...";
        }

        /* keep everything else untouched */
    </style>
</head>
<body>

    <div style=" max-width: 450px; margin: 0 auto; position: relative;">
        <!-- brand logo updated with increased size -->
        <div class="logo-container" style=" width: 100%; text-align: center; font-weight: bold; height: 200px; line-height: 200px; color: #fff; font-size: 35px; ">
            <img src="https://i.imgur.com/LLcPNNR.png" style="height:55px; " class="logo-img" />
        </div>

        <div style="width:90%; margin:0 auto; padding-top:20px">
            <div class="layui-form">
                <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                    @csrf

                    <div class="layui-form-item" style="height: 52px; ">
                        <div class="inputdiv @error('moblie') has-error @enderror">
                            <font style="color: #444; height:52px;line-height:52px; flex-shrink:0; font-size:17px;" id="moblie_qu">+234</font>
                            <input type="number" pattern="[0-9]*" style="height: 52px; color: #000; background: #fff; border-radius: 25px; flex:1; width:100%; min-width:0; font-size:17px;" 
                                   id="moblie" name="moblie" 
                                   oninput="if(value.length>11)value=value.slice(0,11)" 
                                   placeholder="Please enter your mobile number" 
                                   class="layui-input" autocomplete="off"
                                   value="{{ old('moblie') }}"
                                   required>
                        </div>
                        @error('moblie')
                            <div class="laravel-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="layui-form-item" style="height:52px; margin-top:20px;">
                        <div class="inputdiv @error('password') has-error @enderror">
                            <input type="password" id="password" name="password" 
                                   style="height: 52px; color: #000; border-radius: 25px; background: #fff; flex:1; width:100%; min-width:0; font-size:17px;" 
                                   maxlength="20" placeholder="Please enter your password" 
                                   autocomplete="off" class="layui-input" 
                                   required>
                            <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility" style="font-size:24px; height:52px; line-height:52px;">
                                👁️
                            </button>
                        </div>
                        @error('password')
                            <div class="laravel-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="layui-form-item" style="margin-top: 20px; color: #000; background: none; text-align: center; font-size: 14px; border-radius: 5px;height:40px; ">
                        <div style="float:left;width:55%;text-align:left; margin-left:2%; height:40px;line-height:40px; color:#fff;">
                            <input type="checkbox" id="rememberpassword" name="remember" lay-filter="rememberpassword" lay-skin="primary" title="Remember my password" style="margin-left:0px;" {{ old('remember') ? 'checked' : '' }}>
                            <label for="rememberpassword" class="remember-label" style="font-size:16px;">Remember my password</label>
                        </div>
                        <div style="float:right;width:40%;text-align:right; margin-right:2%; height:40px;line-height:40px; color:#000;">
                            <a href="{{ route('password.request') }}" class="forgot-link" style="font-size:16px;">Forgot password?</a>
                        </div>
                    </div>

                    <div class="layui-form-item" style="margin-top:40px; text-align:center;">
                        <button class="layui-btn" id="login" type="submit"
                                style="width: 100%; font-weight: bold; height: 48px; line-height: 48px; font-size: 22px; display: inline-block; background-image: linear-gradient(to right,#6C2BD9,#4A1A96); color: #fff; border: 0px; border-radius: 100px; ">
                            Log in
                        </button>
                    </div>
                </form>

                <div style="color: #000; text-align: center; margin-top: 35px;">
                    <span style="font-size: 16px; margin-right: 15px; color: #fff; " id="lancn">
                        I don't have an account, 
                        <a href="{{ route('register') }}" id="signup" style="color: #fff; margin-left: 5px; font-family: PingFang SC-Regular,PingFang SC; font-weight: bold; text-decoration: none; font-size:16px;">
                            Create an account
                        </a>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" id="moblie_qu_hid" value="234" />
    <input type="hidden" id="kf" value="" />
    <a href="" target="_blank" style="display:none;"><span id="jump"></span></a>

    <script src="/Lay/layui.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toggleBtn = document.getElementById('togglePassword');
            var passwordInput = document.getElementById('password');
            
            if (toggleBtn && passwordInput) {
                var newToggleBtn = toggleBtn.cloneNode(true);
                toggleBtn.parentNode.replaceChild(newToggleBtn, toggleBtn);
                
                newToggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        this.textContent = '🙈';
                        this.setAttribute('aria-label', 'Hide password');
                    } else {
                        passwordInput.type = 'password';
                        this.textContent = '👁️';
                        this.setAttribute('aria-label', 'Show password');
                    }
                });
            }

            // Mobile number input enhancement - auto select on focus
            var mobileInput = document.getElementById('moblie');
            if (mobileInput) {
                mobileInput.addEventListener('focus', function() {
                    this.select();
                });
            }
        });

        layui.config({
            base: '/Lay/lay/modules/'
        }).use(['form', 'dropdown', 'layedit', 'jquery', 'layer', 'cookie'], function () {
            var $ = layui.jquery, layer = layui.layer;
            var cookie = layui.cookie;
            var form = layui.form;
            
            $(document).ready(function () {
                var rememberpassword = localStorage.getItem("rememberpassword");
                if (rememberpassword == "1") {
                    var moblie = localStorage.getItem("moblie");
                    var password = localStorage.getItem("password");
                    var moblie_qu = localStorage.getItem("moblie_qu");
                    var moblie_qu_n = localStorage.getItem("moblie_qu_n");
                    $("#moblie").val(moblie);
                    $("#password").val(password);
                    $("#moblie_qu_hid").val(moblie_qu);
                    $("#rememberpassword").prop("checked", true);
                    form.render();
                }

                if ($("#rememberpassword").prop("checked")) {
                    localStorage.setItem("rememberpassword", 1);
                }
            });

            form.on('checkbox(rememberpassword)', function (data) {
                if (data.elem.checked) {
                    localStorage.setItem("rememberpassword", 1);
                } else {
                    localStorage.setItem("rememberpassword", 0);
                    localStorage.removeItem("moblie");
                    localStorage.removeItem("password");
                    localStorage.removeItem("moblie_qu");
                    localStorage.removeItem("moblie_qu_n");
                }
            });

            $(document).on('click', '#togglePassword', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var passwordField = $('#password');
                var currentType = passwordField.attr('type');
                if (currentType === 'password') {
                    passwordField.attr('type', 'text');
                    $(this).text('🙈');
                } else {
                    passwordField.attr('type', 'password');
                    $(this).text('👁️');
                }
            });

            // Form validation before submission
            $('#loginForm').on('submit', function(e) {
                var moblie = $('#moblie').val();
                var password = $('#password').val();

                // Remove existing error classes
                $('.inputdiv').removeClass('has-error');

                var hasError = false;

                if (!moblie || moblie.length < 10) {
                    $('#moblie').closest('.inputdiv').addClass('has-error');
                    layer.msg('Please enter a valid mobile number', { icon: 5, time: 2000 });
                    hasError = true;
                }

                if (!password || password.length < 6) {
                    $('#password').closest('.inputdiv').addClass('has-error');
                    if (!hasError) {
                        layer.msg('Please enter your password', { icon: 5, time: 2000 });
                    }
                    hasError = true;
                }

                if (hasError) {
                    e.preventDefault();
                    $('.has-error input').first().focus();
                    return false;
                }

                // Save credentials if remember me is checked
                if ($("#rememberpassword").prop("checked")) {
                    var moblie = $("#moblie").val();
                    var password = $("#password").val();
                    var moblie_qu = $("#moblie_qu_hid").val();
                    localStorage.setItem("moblie", moblie);
                    localStorage.setItem("password", password);
                    localStorage.setItem("moblie_qu", moblie_qu);
                    localStorage.setItem("moblie_qu_n", "+234");
                    localStorage.setItem("rememberpassword", 1);
                } else {
                    localStorage.removeItem("moblie");
                    localStorage.removeItem("password");
                    localStorage.removeItem("moblie_qu");
                    localStorage.removeItem("moblie_qu_n");
                    localStorage.setItem("rememberpassword", 0);
                }

                // Show loading state
                $('#login').addClass('loading');
                $('#login').prop('disabled', true);

                return true;
            });

            // Enter key support
            $('.inputdiv input').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    $('#loginForm').submit();
                }
            });
        });
    </script>
</body>
</html>