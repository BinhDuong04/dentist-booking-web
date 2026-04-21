<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Mã OTP đặt lại mật khẩu</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f6f8fb; padding:24px; color:#1f2937;">
    <div style="max-width:560px; margin:0 auto; background:#ffffff; border-radius:14px; padding:32px; border:1px solid #e5e7eb;">
        <h2 style="margin:0 0 16px; color:#0c56c9;">Aura Dental</h2>
        <p style="margin:0 0 14px;">Xin chào,</p>
        <p style="margin:0 0 18px;">
            Bạn vừa yêu cầu đặt lại mật khẩu cho tài khoản:
            <strong>{{ $email }}</strong>
        </p>

        <p style="margin:0 0 10px;">Mã OTP của bạn là:</p>

        <div style="font-size:32px; font-weight:700; letter-spacing:8px; color:#0c56c9; margin:10px 0 22px;">
            {{ $otp }}
        </div>

        <p style="margin:0 0 10px;">Mã này có hiệu lực trong 10 phút.</p>
        <p style="margin:0;">Nếu bạn không thực hiện yêu cầu này, hãy bỏ qua email.</p>
    </div>
</body>
</html>