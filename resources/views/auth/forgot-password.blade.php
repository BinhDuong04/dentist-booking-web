<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#f4f6f8;color:#1f2937}
        .page-wrap{min-height:100vh;padding:14px;background:#f4f6f8}
        .page-label{font-size:14px;color:#c1c7d0;margin-bottom:10px}
        .canvas{min-height:calc(100vh - 24px);background:#f6f8fb;padding:28px 18px 18px}
        .shell{max-width:1300px;margin:0 auto;display:grid;grid-template-columns:1fr 430px;border-radius:0;overflow:hidden}
        .left{min-height:760px;background:linear-gradient(180deg,rgba(255,255,255,.75),rgba(255,255,255,.88)),url('https://images.unsplash.com/photo-1629909615184-74f495363b67?q=80&w=1200&auto=format&fit=crop');background-size:cover;background-position:center;position:relative}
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
        .input{width:100%;height:48px;border:none;border-radius:999px;background:#f1f4f8;padding:0 16px;font-size:14px;outline:none}
        .btn{width:100%;height:50px;border:none;border-radius:999px;background:linear-gradient(180deg,#0d57c5 0%,#0b4fb8 100%);color:#fff;font-size:14px;font-weight:700;cursor:pointer}
        .back{display:block;text-align:center;margin-top:18px;color:#0d57c5;font-size:13px;font-weight:700;text-decoration:none}
        .support{width:100%;max-width:380px;margin-top:18px;background:#eefaf4;border:1px solid #d4f0df;color:#3f6d56;border-radius:14px;padding:16px;font-size:12px;line-height:1.7}
        .support strong{display:block;font-size:11px;margin-bottom:4px}
        .footer{max-width:1300px;margin:18px auto 0;padding:0 4px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;color:#97a0af;font-size:12px}
        .footer-brand{font-weight:800;color:#0d57c5}
        .footer-links{display:flex;gap:18px;flex-wrap:wrap}
        .footer-links a{text-decoration:none;color:#97a0af}
        .alert{margin-bottom:14px;padding:12px 14px;border-radius:12px;font-size:13px}
        .alert-success{background:#ecfdf3;color:#047857;border:1px solid #a7f3d0}
        .alert-error{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
        .error-text{margin-top:6px;color:#dc2626;font-size:12px}
        @media(max-width:992px){.shell{grid-template-columns:1fr}.left{min-height:260px}.right{padding:24px 16px}}
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="page-label">Quên mật khẩu (Desktop)</div>

        <div class="canvas">
            <div class="shell">
                <div class="left"></div>

                <div class="right">
                    <div class="card-wrap">
                        <div class="brand">
                            <div class="brand-icon">E</div>
                            <div class="brand-name">Aura Dental</div>
                            <div class="brand-sub">Restoring your digital access</div>
                        </div>

                        <div class="card">
                            <h1 class="title">Forgot your password?</h1>
                            <p class="sub">
                                Don’t worry, it happens to the best of us. Please enter the email address associated with your account, and we’ll send you a secure link or code to reset your password.
                            </p>

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-error">{{ $errors->first() }}</div>
                            @endif

                            <form action="{{ route('password.email.otp') }}" method="POST">
                                @csrf
                                <div class="field">
                                    <label>EMAIL ADDRESS</label>
                                    <input type="email" name="email" class="input" placeholder="e.g. james.wilson@example.com" value="{{ old('email') }}">
                                    @error('email')
                                        <div class="error-text">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn">Send Reset Link →</button>
                            </form>

                            <a href="{{ route('login') }}" class="back">← Back to Login</a>
                        </div>

                        <div class="support">
                            <strong>NEED IMMEDIATE HELP?</strong>
                            If you’re having trouble accessing your account, please contact our support team instantly at support@auradental.com
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <div>
                    <div class="footer-brand">Aura Dental</div>
                    <div>© 2024 Aura Dental Sanctuary. All rights reserved.</div>
                </div>

                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Accessibility</a>
                    <a href="#">Contact Support</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>