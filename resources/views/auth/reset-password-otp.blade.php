<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mật khẩu mới</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#f4f6f8;color:#1f2937}
        .page-wrap{min-height:100vh;padding:14px;background:#f4f6f8}
        .canvas{min-height:calc(100vh - 24px);background:#f6f8fb;padding:28px 18px 18px}
        .shell{max-width:1300px;margin:0 auto;display:grid;grid-template-columns:1fr 430px}
        .left{min-height:760px;background:linear-gradient(180deg,rgba(255,255,255,.75),rgba(255,255,255,.88)),url('https://images.unsplash.com/photo-1629909615184-74f495363b67?q=80&w=1200&auto=format&fit=crop');background-size:cover;background-position:center}
        .right{background:#fff;display:flex;align-items:center;justify-content:center;padding:30px}
        .card-wrap{width:100%;display:flex;flex-direction:column;align-items:center}
        .brand{display:flex;flex-direction:column;align-items:center;margin-bottom:18px}
        .brand-icon{width:42px;height:42px;border-radius:50%;background:#0d57c5;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;margin-bottom:10px}
        .brand-name{font-size:28px;font-weight:800;color:#0d57c5}
        .brand-sub{font-size:13px;color:#6b7280;margin-top:6px}
        .card{width:100%;max-width:380px;background:#fff;border-radius:18px;padding:28px;box-shadow:0 10px 30px rgba(15,23,42,.06);border:1px solid #eef2f7}
        .title{font-size:24px;font-weight:800;margin-bottom:10px}
        .sub{font-size:13px;line-height:1.8;color:#6b7280;margin-bottom:18px}
        .field{margin-bottom:16px}
        .field label{display:block;font-size:11px;font-weight:700;color:#6b7280;margin-bottom:8px;letter-spacing:.4px}
        .wrap{position:relative}
        .input{width:100%;height:48px;border:none;border-radius:999px;background:#f1f4f8;padding:0 48px 0 16px;font-size:14px;outline:none}
        .eye-btn{position:absolute;right:12px;top:50%;transform:translateY(-50%);width:30px;height:30px;border:none;background:transparent;cursor:pointer;color:#7b8794}
        .eye-btn svg{width:18px;height:18px}
        .eye-btn .icon-eye-off{display:none}
        .eye-btn.is-visible .icon-eye{display:none}
        .eye-btn.is-visible .icon-eye-off{display:block}
        .btn{width:100%;height:50px;border:none;border-radius:999px;background:linear-gradient(180deg,#0d57c5 0%,#0b4fb8 100%);color:#fff;font-size:14px;font-weight:700;cursor:pointer}
        .alert{margin-bottom:14px;padding:12px 14px;border-radius:12px;font-size:13px}
        .alert-error{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
        .error-text{margin-top:6px;color:#dc2626;font-size:12px}
        @media(max-width:992px){.shell{grid-template-columns:1fr}.left{min-height:260px}.right{padding:24px 16px}}
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="canvas">
            <div class="shell">
                <div class="left"></div>

                <div class="right">
                    <div class="card-wrap">
                        <div class="brand">
                            <div class="brand-icon">E</div>
                            <div class="brand-name">Aura Dental</div>
                            <div class="brand-sub">Create your new password</div>
                        </div>

                        <div class="card">
                            <h1 class="title">Tạo mật khẩu mới</h1>
                            <p class="sub">
                                Tài khoản đang đặt lại mật khẩu:
                                <strong>{{ $email }}</strong>
                            </p>

                            @if($errors->any())
                                <div class="alert alert-error">{{ $errors->first() }}</div>
                            @endif

                            <form action="{{ route('password.update.otp') }}" method="POST">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email }}">

                                <div class="field">
                                    <label>MẬT KHẨU MỚI</label>
                                    <div class="wrap">
                                        <input type="password" name="password" id="password" class="input" placeholder="••••••••">
                                        <button type="button" class="eye-btn" onclick="togglePassword('password', this)">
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

                                <div class="field">
                                    <label>XÁC NHẬN MẬT KHẨU MỚI</label>
                                    <div class="wrap">
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="input" placeholder="••••••••">
                                        <button type="button" class="eye-btn" onclick="togglePassword('password_confirmation', this)">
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
                                </div>

                                <button type="submit" class="btn">Cập nhật mật khẩu →</button>
                            </form>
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