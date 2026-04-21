<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác minh OTP</title>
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
        .input{width:100%;height:50px;border:none;border-radius:999px;background:#f1f4f8;padding:0 18px;font-size:20px;outline:none;text-align:center;letter-spacing:8px;font-weight:700}
        .btn{width:100%;height:50px;border:none;border-radius:999px;background:linear-gradient(180deg,#0d57c5 0%,#0b4fb8 100%);color:#fff;font-size:14px;font-weight:700;cursor:pointer}
        .back{display:block;text-align:center;margin-top:18px;color:#0d57c5;font-size:13px;font-weight:700;text-decoration:none}
        .link-btn{display:block;text-align:center;margin-top:14px;color:#0d57c5;font-size:13px;font-weight:700;text-decoration:none;background:none;border:none;cursor:pointer;width:100%}
        .alert{margin-bottom:14px;padding:12px 14px;border-radius:12px;font-size:13px}
        .alert-success{background:#ecfdf3;color:#047857;border:1px solid #a7f3d0}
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
                            <div class="brand-sub">OTP verification</div>
                        </div>

                        <div class="card">
                            <h1 class="title">Nhập mã OTP</h1>
                            <p class="sub">
                                Chúng tôi đã gửi mã xác minh gồm 6 số tới email:
                                <strong>{{ $email }}</strong>
                            </p>

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-error">{{ $errors->first() }}</div>
                            @endif

                            <form action="{{ route('password.otp.verify') }}" method="POST">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email }}">

                                <div class="field">
                                    <label>OTP CODE</label>
                                    <input type="text" name="otp" maxlength="6" class="input" placeholder="000000" value="{{ old('otp') }}">
                                    @error('otp')
                                        <div class="error-text">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn">Xác minh OTP →</button>
                            </form>

                            <form action="{{ route('password.otp.resend') }}" method="POST">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email }}">
                                <button type="submit" class="link-btn">Gửi lại mã OTP</button>
                            </form>

                            <a href="{{ route('login') }}" class="back">← Back to Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>