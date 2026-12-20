
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login AsetKampus</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #F8F1DF;
            color: #493B2A;
            padding: 20px;
        }

        .login-card {
            width: 90%;
            max-width: 410px;
            padding: 35px;
            background: #FFFDF7;
            border: 1px solid #E9D8B5;
            border-radius: 18px;
            box-shadow: 0 8px 25px #493B2A18;
            text-align: center;
        }

        .logo {
            font-size: 38px;
        }

        h1 {
            margin: 8px 0;
            color: #493B2A;
        }

        .subtitle {
            color: #8B795F;
            margin-bottom: 25px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin: 8px 0;
            border: 1px solid #E9D8B5;
            border-radius: 9px;
            background: #FFFEFA;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 15px;
            border: none;
            border-radius: 9px;
            background: #B89562;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #967348;
        }

        a {
            display: inline-block;
            color: #8B795F;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .back-link {
            margin-top: 20px;
        }

        .register-link {
            margin-top: 22px;
            font-size: 14px;
            color: #78664E;
        }

        .register-link a {
            color: #9F7C4D;
            font-weight: bold;
        }

        .error {
            color: #B42318;
            font-size: 13px;
            text-align: left;
        }

        .success {
            background: #E8F3E5;
            color: #367343;
            padding: 11px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="login-card">

        <div class="logo">🎓</div>

        <h1>AsetKampus</h1>

        <p class="subtitle">
            Masuk sebagai {{ ucfirst($role) }}
        </p>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ url('/login/' . $role) }}">
            @csrf

            <input
                type="email"
                name="email"
                placeholder="Masukkan Email"
                value="{{ old('email') }}"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Masukkan Password"
                required
            >

            <button type="submit">Masuk Sekarang</button>
        </form>

        @if ($role === 'peminjam')
            <div class="register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar Sekarang</a>
            </div>
        @endif

        <a href="/" class="back-link">Kembali ke Beranda</a>

    </div>
</body>
</html>
