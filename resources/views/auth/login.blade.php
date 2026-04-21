<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #f3f5f7;
            --canvas-bg: #f5f7fa;
            --primary: #0c56c9;
            --primary-dark: #0a4db8;
            --text: #1d1d1f;
            --muted: #6b7280;
            --input-bg: #f2f4f7;
            --line: #ebeff4;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .page-wrap {
            width: 100%;
            min-height: 100vh;
            padding: 10px 14px;
            background: var(--bg);
        }

        .canvas {
            max-width: 1360px;
            margin: 0 auto;
            background: #f4f6f8;
            min-height: calc(100vh - 20px);
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-shell {
            width: 100%;
            max-width: 1280px;
            min-height: 760px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: transparent;
        }

        .left-panel {
            background: linear-gradient(180deg, #0d59c8 0%, #094cb2 100%);
            padding: 34px 28px 22px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(rgba(255,255,255,0.04), rgba(255,255,255,0.02)),
                url('https://images.unsplash.com/photo-1629909613654-28e377c37b09?q=80&w=1200&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            opacity: 0.18;
            mix-blend-mode: screen;
        }

        .left-overlay {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-wrap {
            display: inline-block;
        }

        .brand {
            color: #fff;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .brand-line {
            width: 28px;
            height: 4px;
            border-radius: 999px;
            background: #5eff9f;
        }

        .hero-area {
            margin-top: auto;
            margin-bottom: 110px;
            max-width: 520px;
        }

        .hero-title {
            color: #fff;
            font-size: 56px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -1.5px;
            margin-bottom: 22px;
        }

        .hero-desc {
            color: rgba(255,255,255,0.86);
            font-size: 18px;
            line-height: 1.8;
            max-width: 540px;
        }

        .patients-card {
            width: fit-content;
            margin-top: 30px;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 16px 10px 12px;
            border-radius: 999px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
        }

        .patients-avatars {
            display: flex;
            align-items: center;
        }

        .patients-avatars img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.9);
            margin-left: -8px;
        }

        .patients-avatars img:first-child {
            margin-left: 0;
        }

        .patients-text {
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
        }

        .left-footer {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            align-items: center;
            color: rgba(255,255,255,0.72);
            font-size: 12px;
        }

        .left-footer a {
            color: rgba(255,255,255,0.72);
            text-decoration: none;
        }

        .right-panel {
            background: #f7f8fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 34px 42px;
        }

        .form-box {
            width: 100%;
            max-width: 500px;
        }

        .form-title {
            font-size: 42px;
            line-height: 1.15;
            font-weight: 800;
            color: #27272a;
            margin-bottom: 12px;
        }

        .form-subtitle {
            font-size: 15px;
            line-height: 1.8;
            color: #6b7280;
            margin-bottom: 34px;
            max-width: 420px;
        }

        .alert-error {
            margin-bottom: 18px;
            padding: 12px 14px;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 12px;
            font-size: 14px;
        }

        .field-group {
            margin-bottom: 18px;
        }

        .field-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-control {
            width: 100%;
            height: 54px;
            border: none;
            outline: none;
            border-radius: 999px;
            background: var(--input-bg);
            padding: 0 18px 0 46px;
            font-size: 14px;
            color: #111827;
        }

        .input-control.password-input {
            padding-right: 52px;
        }

        .input-control::placeholder {
            color: #aeb6c2;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #9aa3af;
        }

        .password-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .forgot-link {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .eye-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            cursor: pointer;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #8c96a3;
        }

        .eye-btn svg {
            width: 19px;
            height: 19px;
        }

        .eye-btn .icon-eye-off {
            display: none;
        }

        .eye-btn.is-visible .icon-eye {
            display: none;
        }

        .eye-btn.is-visible .icon-eye-off {
            display: block;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 8px 0 18px;
        }

        .remember-row input {
            width: 14px;
            height: 14px;
        }

        .remember-row label {
            font-size: 13px;
            color: #6b7280;
        }

        .submit-btn {
            width: 100%;
            height: 56px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 12px 24px rgba(12, 86, 201, 0.24);
            transition: transform .2s ease;
        }

        .submit-btn:hover {
            transform: translateY(-1px);
        }

        .submit-btn span {
            margin-left: 6px;
        }

        .divider-wrap {
            margin: 28px 0 20px;
            position: relative;
            text-align: center;
        }

        .divider-wrap::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            height: 1px;
            background: var(--line);
        }

        .divider-text {
            position: relative;
            display: inline-block;
            padding: 0 12px;
            background: #f7f8fa;
            font-size: 12px;
            color: #9ca3af;
        }

        .social-row {
            display: flex;
            justify-content: center;
            margin-bottom: 24px;
        }

        .social-btn {
            width: 100%;
            max-width: 250px;
            height: 46px;
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 999px;
            text-decoration: none;
            color: #111827;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .social-btn:hover {
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
            transform: translateY(-1px);
        }

        .social-btn svg {
            width: 18px;
            height: 18px;
        }

        .bottom-link {
            text-align: center;
            font-size: 13px;
            color: #8b95a5;
        }

        .bottom-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            margin-left: 6px;
        }

        .error-text {
            margin-top: 6px;
            font-size: 12px;
            color: #dc2626;
        }

        @media (max-width: 1100px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .left-panel {
                min-height: 520px;
            }

            .right-panel {
                padding: 34px 20px;
            }

            .hero-title {
                font-size: 42px;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="canvas">
            <div class="login-shell">
                <div class="left-panel">
                    <div class="left-overlay">
                        <div class="brand-wrap">
                            <div class="brand">Aura Dental</div>
                            <div class="brand-line"></div>
                        </div>

                        <div class="hero-area">
                            <h1 class="hero-title">
                                Trải nghiệm tương lai của không gian an toàn lâm sàng.
                            </h1>

                            <p class="hero-desc">
                                Đăng nhập để quản lý lịch hẹn, xem kế hoạch điều trị và kết nối với đội ngũ chăm sóc nha khoa của bạn trong một môi trường an toàn, yên tĩnh.
                            </p>

                            <div class="patients-card">
                                <div class="patients-avatars">
                                    <img src="https://i.pravatar.cc/100?img=12" alt="Patient">
                                    <img src="https://i.pravatar.cc/100?img=25" alt="Patient">
                                    <img src="https://i.pravatar.cc/100?img=32" alt="Patient">
                                </div>
                                <div class="patients-text">Join 5,000+ patients in our care.</div>
                            </div>
                        </div>

                        <div class="left-footer">
                            <span>© 2024 Aura Dental Sanctuary</span>
                            <a href="#">Privacy</a>
                            <a href="#">Support</a>
                        </div>
                    </div>
                </div>

                <div class="right-panel">
                    <div class="form-box">
                        <h2 class="form-title">Chào mừng trở lại!</h2>
                        <p class="form-subtitle">
                            Vui lòng nhập thông tin của bạn để truy cập vào khu vực riêng tư.
                        </p>

                        @if($errors->any())
                            <div class="alert-error">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.submit') }}" method="POST">
                            @csrf

                            <div class="field-group">
                                <label>Email Address</label>
                                <div class="input-wrap">
                                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 6h16v12H4z"/>
                                        <path d="m22 7-10 7L2 7"/>
                                    </svg>
                                    <input
                                        type="email"
                                        name="email"
                                        class="input-control"
                                        placeholder="name@example.com"
                                        value="{{ old('email') }}"
                                    >
                                </div>
                                @error('email')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field-group">
                                <div class="password-row">
                                    <label style="margin-bottom:0;">Password</label>
                                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                                </div>

                                <div class="input-wrap">
                                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="5" y="11" width="14" height="10" rx="2"/>
                                        <path d="M8 11V8a4 4 0 1 1 8 0v3"/>
                                    </svg>

                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="input-control password-input"
                                        placeholder="••••••••"
                                    >

                                    <button type="button" class="eye-btn" onclick="togglePassword('password', this)" aria-label="Hiện hoặc ẩn mật khẩu">
                                        <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.27 2.943 9.542 7-1.273 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 3l18 18"/>
                                            <path d="M10.584 10.587A2 2 0 0 0 12 14a2 2 0 0 0 1.416-.587"/>
                                            <path d="M9.363 5.365A9.466 9.466 0 0 1 12 5c4.478 0 8.27 2.943 9.542 7a10.75 10.75 0 0 1-4.09 5.292"/>
                                            <path d="M6.228 6.228A10.776 10.776 0 0 0 2.458 12c1.274 4.057 5.065 7 9.542 7 1.61 0 3.131-.38 4.478-1.056"/>
                                        </svg>
                                    </button>
                                </div>

                                @error('password')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="remember-row">
                                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label for="remember">Ghi nhớ thiết bị này</label>
                            </div>

                            <button type="submit" class="submit-btn">
                                Đăng nhập <span>→</span>
                            </button>
                        </form>

                        <div class="divider-wrap">
                            <span class="divider-text">Or continue with</span>
                        </div>

                        <div class="social-row">
                            <a href="{{ route('google.redirect') }}" class="social-btn">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.24 1.26-.95 2.33-2 3.05l3.24 2.51c1.89-1.74 2.98-4.31 2.98-7.35 0-.72-.07-1.41-.2-2.1H12z"/>
                                    <path fill="#34A853" d="M12 22c2.7 0 4.96-.9 6.61-2.44l-3.24-2.51c-.9.6-2.05.95-3.37.95-2.59 0-4.78-1.75-5.56-4.1H3.1v2.58A9.99 9.99 0 0 0 12 22z"/>
                                    <path fill="#4A90E2" d="M6.44 13.9A5.99 5.99 0 0 1 6.13 12c0-.66.11-1.29.31-1.9V7.52H3.1A9.99 9.99 0 0 0 2 12c0 1.61.39 3.13 1.1 4.48l3.34-2.58z"/>
                                    <path fill="#FBBC05" d="M12 5.95c1.47 0 2.79.5 3.83 1.49l2.87-2.87C16.95 2.95 14.69 2 12 2A9.99 9.99 0 0 0 3.1 7.52l3.34 2.58C7.22 7.7 9.41 5.95 12 5.95z"/>
                                </svg>
                                <span>Google</span>
                            </a>
                        </div>

                        <div class="bottom-link">
                            Tạo tài khoản mới?
                            <a href="{{ route('register') }}">Create an account</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.classList.toggle('is-visible', isPassword);
        }
    </script>
</body>
</html>