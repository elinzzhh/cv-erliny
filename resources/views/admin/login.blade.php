<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | CV Erliny</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #FAF6F6; color: #4A3828; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .login-card { background: #FFFFFF; padding: 35px; border-radius: 14px; box-shadow: 0 8px 24px rgba(123, 94, 69, 0.12); width: 100%; max-width: 380px; border-top: 5px solid #D8A4B1; }
        h2 { margin-top: 0; color: #7B5E45; text-align: center; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #D8A4B1; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        button { width: 100%; padding: 11px; background-color: #7B5E45; color: #FFF; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 15px; }
        button:hover { background-color: #634A35; }
        .alert-error { background: #FDECEA; color: #B71C1C; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; }
        .alert-success { background: #E8F5E9; color: #1B5E20; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #7B5E45; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Login Admin CV</h2>

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email Admin</label>
                <input type="email" id="email" name="email" value="{{ old('email', 'admin@cverliny.com') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit">Masuk ke Dashboard</button>
        </form>

        <a href="{{ route('cv.index') }}" class="back-link">← Kembali ke Halaman CV Publik</a>
    </div>
</body>
</html>