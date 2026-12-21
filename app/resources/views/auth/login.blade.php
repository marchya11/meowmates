<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MeowMates | Login Admin</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body>
    <div class="wadah">
        <div class="form-kotak">
            <h2>Login Admin</h2>

            @if (session('error'))
                <div class="notif gagal">{{ session('error') }}</div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <div class="baris">
                    <a href="{{ route('member.index') }}" class="tombol tombol-garis">← Kembali</a>
                    <button type="submit" class="tombol">Masuk</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>