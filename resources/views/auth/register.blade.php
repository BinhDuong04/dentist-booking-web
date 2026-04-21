<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo tài khoản</title>

    {{-- Nếu Figma/PSD dùng font riêng, thay bằng font thật ở đây --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #f4f6f8;
            --panel-bg: #ffffff;
            --canvas-bg: #f7f8fa;
            --primary: #0f5fd5;
            --primary-dark: #0c50ba;
            --text: #1d1d1f;
            --muted: #6b7280;
            --input-bg: #f1f3f6;
            --line: #eceff3;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .page-wrap {
            width: 100%;
            min-height: 100vh;
            padding: 20px 20px 0;
            background: var(--bg);
        }

        .canvas {
            background: var(--canvas-bg);
            border-radius: 2px;
            min-height: calc(100vh - 20px);
            padding: 52px 34px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .register-shell {
            max-width: 1080px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            background: #fff;
        }

        .left-panel {
            background: linear-gradient(180deg, #0f5fd5 0%, #1458c5 100%);
            padding: 28px 26px 26px;
            min-height: 540px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 22px;
        }

        .hero-title {
            color: #fff;
            font-size: 31px;
            line-height: 1.25;
            font-weight: 800;
            margin-bottom: 14px;
            max-width: 420px;
        }

        .hero-desc {
            color: rgba(255,255,255,0.82);
            font-size: 14px;
            line-height: 1.8;
            max-width: 410px;
        }

        .doctor-card {
            margin-top: 28px;
            background: rgba(255, 255, 255, 0.10);
            border-radius: 16px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            backdrop-filter: blur(8px);
        }

        .doctor-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .doctor-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            overflow: hidden;
            background: #fff;
            flex-shrink: 0;
        }

        .doctor-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .doctor-info h4 {
            font-size: 13px;
            color: #fff;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .doctor-info p {
            font-size: 11px;
            color: rgba(255,255,255,0.75);
        }

        .doctor-badge {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #4dff9f;
            position: relative;
        }

        .doctor-badge::after {
            content: '';
            position: absolute;
            inset: 4px;
            background: #4dff9f;
            border-radius: 50%;
        }

        .right-panel {
            background: #ffffff;
            padding: 34px 34px 22px;
            min-height: 540px;
        }

        .form-title {
            font-size: 35px;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.15;
            margin-bottom: 10px;
        }

        .form-subtitle {
            font-size: 14px;
            line-height: 1.7;
            color: var(--muted);
            margin-bottom: 26px;
            max-width: 420px;
        }

        .alert-success {
            margin-bottom: 18px;
            padding: 12px 14px;
            background: #ecfdf3;
            color: #047857;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            font-size: 14px;
        }

        .field-group {
            margin-bottom: 18px;
        }

        .field-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-control {
            width: 100%;
            height: 52px;
            border: none;
            outline: none;
            border-radius: 999px;
            background: var(--input-bg);
            padding: 0 18px;
            font-size: 14px;
            color: #111827;
        }

        .input-control::placeholder {
            color: #b6bcc6;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap .input-control {
            padding-right: 56px;
        }

        .eye-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            cursor: pointer;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #7b8794;
            transition: background .2s ease, color .2s ease;
        }

        .eye-btn:hover {
            background: rgba(15, 95, 213, 0.08);
            color: var(--primary);
        }

        .eye-btn svg {
            width: 20px;
            height: 20px;
            display: block;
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

        .error-text {
            margin-top: 6px;
            font-size: 12px;
            color: #dc2626;
        }

        .checkbox-wrap {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 6px;
            margin-bottom: 18px;
        }

        .checkbox-wrap input {
            margin-top: 3px;
        }

        .checkbox-wrap label {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.5;
        }

        .submit-btn {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(180deg, #0d57c5 0%, #0c50ba 100%);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(13, 87, 197, 0.22);
            transition: 0.2s ease;
        }

        .submit-btn:hover {
            transform: translateY(-1px);
        }

        .divider-line {
            margin: 28px 0 18px;
            height: 1px;
            background: var(--line);
        }

        .login-text {
            text-align: center;
            font-size: 12px;
            color: #8a94a6;
            margin-bottom: 14px;
        }

        .login-text a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
        }

        .or-line {
            position: relative;
            text-align: center;
            margin-bottom: 18px;
            font-size: 11px;
            color: #9ca3af;
        }

        .or-line::before,
        .or-line::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 36%;
            height: 1px;
            background: var(--line);
        }

        .or-line::before {
            left: 0;
        }

        .or-line::after {
            right: 0;
        }

        .social-row {
            display: flex;
            gap: 14px;
        }

        .social-btn {
            flex: 1;
            height: 48px;
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 999px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }
        .social-btn-google {
            width: 100%;
        }
        .social-btn:hover {
            border-color: #d5dbe5;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
            transform: translateY(-1px);
        }

        .social-btn svg {
            width: 18px;
            height: 18px;
        }

        .footer {
            max-width: 1080px;
            margin: 24px auto 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            color: #8f98a8;
            font-size: 12px;
            padding: 0 2px 8px;
        }

        .footer-brand {
            font-weight: 800;
            color: #1747a7;
        }

        .footer-links {
            display: flex;
            gap: 26px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #8f98a8;
            text-decoration: none;
        }

        .copyright {
            color: #8f98a8;
        }

        @media (max-width: 991px) {
            .register-shell {
                grid-template-columns: 1fr;
            }

            .left-panel, .right-panel {
                min-height: auto;
            }

            .footer {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="canvas">
            <div class="register-shell">
                <div class="left-panel">
                    <div>
                        <div class="brand">Aura Dental</div>
                        <h1 class="hero-title">Hành trình đến với nụ cười rạng rỡ của bạn bắt đầu từ đây.</h1>
                        <p class="hero-desc">
                            Trải nghiệm dịch vụ chăm sóc răng miệng được định nghĩa lại.
                            Khu vực yên tĩnh của chúng tôi kết hợp sự chính xác về mặt lâm sàng
                            với bầu không khí thanh bình được thiết kế để mang lại sự an tâm cho bạn.
                        </p>
                    </div>

                    <div class="doctor-card">
                        <div class="doctor-left">
                            <div class="doctor-avatar">
                                <img src="https://i.pravatar.cc/100?img=32" alt="Doctor">
                            </div>
                            <div class="doctor-info">
                                <h4>Dr. Elena Thorne</h4>
                                <p>Lead Dental Surgeon</p>
                            </div>
                        </div>
                        <div class="doctor-badge"></div>
                    </div>
                </div>

                <div class="right-panel">
                    <h2 class="form-title">Tạo tài khoản</h2>
                    <p class="form-subtitle">Hãy tham gia cộng đồng của chúng tôi để có trải nghiệm nha khoa hoàn hảo.</p>

                    @if(session('success'))
                        <div class="alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('register.submit') }}" method="POST">
                        @csrf

                        <div class="field-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" class="input-control" placeholder="name" value="{{ old('full_name') }}">
                            @error('full_name')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="input-control" placeholder="name@example.com" value="{{ old('email') }}">
                            @error('email')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone_number" class="input-control" placeholder="+84" value="{{ old('phone_number') }}">
                            @error('phone_number')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label>Password</label>
                            <div class="password-wrap">
                                <input type="password" name="password" id="password" class="input-control" placeholder="••••••••">
                                <button type="button" class="eye-btn" onclick="togglePassword('password', this)" aria-label="Hiện hoặc ẩn mật khẩu">
                                    <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.27 2.943 9.542 7-1.273 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

                        <div class="field-group">
                            <label>Confirm Password</label>
                            <div class="password-wrap">
                                <input type="password" name="password_confirmation" id="password_confirmation" class="input-control" placeholder="••••••••">
                                <button type="button" class="eye-btn" onclick="togglePassword('password_confirmation', this)" aria-label="Hiện hoặc ẩn xác nhận mật khẩu">
                                    <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.27 2.943 9.542 7-1.273 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 3l18 18"/>
                                        <path d="M10.584 10.587A2 2 0 0 0 12 14a2 2 0 0 0 1.416-.587"/>
                                        <path d="M9.363 5.365A9.466 9.466 0 0 1 12 5c4.478 0 8.27 2.943 9.542 7a10.75 10.75 0 0 1-4.09 5.292"/>
                                        <path d="M6.228 6.228A10.776 10.776 0 0 0 2.458 12c1.274 4.057 5.065 7 9.542 7 1.61 0 3.131-.38 4.478-1.056"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="checkbox-wrap">
                            <input type="checkbox" name="terms" id="terms" {{ old('terms') ? 'checked' : '' }}>
                            <label for="terms">Tôi đồng ý với Điều khoản dịch vụ và Chính sách bảo mật.</label>
                        </div>

                        @error('terms')
                            <div class="error-text" style="margin-bottom:12px;">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="submit-btn">Tạo tài khoản</button>
                    </form>

                    <div class="divider-line"></div>

                    <div class="login-text">
                        Bạn đã có tài khoản? <a href="{{ route('login') }}">Login here</a>
                    </div>

                    <div class="or-line">OR SIGN UP WITH</div>

                    <div class="social-row">
                        <a href="{{ route('google.redirect') }}" class="social-btn social-btn-google">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.24 1.26-.95 2.33-2 3.05l3.24 2.51c1.89-1.74 2.98-4.31 2.98-7.35 0-.72-.07-1.41-.2-2.1H12z"/>
                                <path fill="#34A853" d="M12 22c2.7 0 4.96-.9 6.61-2.44l-3.24-2.51c-.9.6-2.05.95-3.37.95-2.59 0-4.78-1.75-5.56-4.1H3.1v2.58A9.99 9.99 0 0 0 12 22z"/>
                                <path fill="#4A90E2" d="M6.44 13.9A5.99 5.99 0 0 1 6.13 12c0-.66.11-1.29.31-1.9V7.52H3.1A9.99 9.99 0 0 0 2 12c0 1.61.39 3.13 1.1 4.48l3.34-2.58z"/>
                                <path fill="#FBBC05" d="M12 5.95c1.47 0 2.79.5 3.83 1.49l2.87-2.87C16.95 2.95 14.69 2 12 2A9.99 9.99 0 0 0 3.1 7.52l3.34 2.58C7.22 7.7 9.41 5.95 12 5.95z"/>
                            </svg>
                            <span>Tiếp tục với Google</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer">
                <div class="footer-brand">Aura Dental</div>

                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Accessibility</a>
                    <a href="#">Contact Support</a>
                </div>

                <div class="copyright">© 2024 Aura Dental Sanctuary. All rights reserved.</div>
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