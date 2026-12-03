<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kos SJB</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-head">
            <img src="{{ asset('img/logo-sjb.png') }}" alt="Logo SJB">
            <p>Sistem Manajemen Kos &amp; Properti</p>
        </div>

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <div class="field">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>

            <button class="btn btn-primary" type="submit">Masuk</button>
        </form>
    </div>
</div>
</body>
</html>
