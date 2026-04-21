<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body style="font-family: Inter, Arial, sans-serif; padding: 40px;">
    <h1>Xin chào, {{ auth()->user()->full_name }}</h1>
    <p>Bạn đã đăng nhập thành công.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html>