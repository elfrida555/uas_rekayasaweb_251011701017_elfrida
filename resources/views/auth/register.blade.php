
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna - AsetKampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #F8F1DF;
            padding: 20px;
            color: #493B2A;
        }

        .register-container {
            width: 100%;
            max-width: 430px;
            background: #FFFDF7;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(73, 59, 42, 0.10);
        }

        .logo {
            text-align: center;
            font-size: 42px;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 8px;
            color: #493B2A;
        }

        .subtitle {
            text-align: center;
            color: #8B795F;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #DCCBAA;
            border-radius: 9px;
            background: #FFFDF7;
            color: #493B2A;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #B89562;
            box-shadow: 0 0 0 3px rgba(184, 149, 98, 0.15);
        }

        .error {
            color: #B43D32;
            font-size: 12px;
            margin-top: 6px;
        }

        .btn-register {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: #B89562;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
        }

        .btn-register:hover {
            background: #9F7C4D;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #78664E;
        }

        .login-link a {
            color: #9F7C4D;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .alert {
            background: #FCE8E5;
            color: #A33B32;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="register-container">

        <div class="logo">🏛️</div>

        <h2>Daftar Akun</h2>
        <p class="subtitle">Buat akun untuk menggunakan AsetKampus</p>

        @if ($errors->any())
            <div class="alert">
                <ul style="padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="btn-register">
                Daftar Sekarang
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="{{ url('/login/peminjam') }}">Login di sini</a>
        </div>

    </div>

</body>
</html>
