<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SportField</title>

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
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #101b17, #203b2e, #101b17);
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 550px;
            display: flex;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0,0,0,0.3);
        }

        .login-left {
            width: 50%;
            background: linear-gradient(145deg, #173b2b, #0c2118);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #65d68b;
        }

        .login-left h1 {
            font-size: 34px;
            margin-bottom: 18px;
            line-height: 1.3;
        }

        .login-left p {
            color: #d0ddd5;
            line-height: 1.8;
            font-size: 14px;
        }

        .login-right {
            width: 50%;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            font-size: 28px;
            color: #183b2a;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #25834c;
            box-shadow: 0 0 0 3px rgba(37,131,76,0.12);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #218348;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: #176638;
        }

        .error {
            background: #ffe5e5;
            color: #b42318;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #218348;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            text-decoration: underline;
        }

        @media (max-width: 700px) {
            .login-container {
                max-width: 430px;
            }

            .login-left {
                display: none;
            }

            .login-right {
                width: 100%;
                padding: 40px 28px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">

    <div class="login-left">
        <div class="logo">SPORTFIELD.</div>

        <h1>Selamat Datang di Panel Admin</h1>

        <p>
            Username = admin
            Password = admin123
        </p>
    </div>

    <div class="login-right">
        <h2>Login Admin</h2>
        <p class="subtitle">Silakan masuk untuk mengakses dashboard.</p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn-login">
                Masuk ke Dashboard
            </button>
        </form>

        <a href="{{ route('home') }}" class="back">
            ← Kembali ke Halaman Utama
        </a>
    </div>

</div>

</body>
</html>