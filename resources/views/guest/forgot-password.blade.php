<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password | Aroma Avvolgente</title>

    <link rel="stylesheet" href="{{ asset('guest/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/responsive.css') }}">

    <style>
        body {
            background: #f8f5f2;
            font-family: Poppins, sans-serif;
        }

        .forgot-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .forgot-card {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }

        .forgot-logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .forgot-logo img {
            width: 65px;
            margin-bottom: 10px;
        }

        .forgot-logo h3,
        .forgot-card h4 {
            color: #46200b;
            font-weight: bold;
        }

        .forgot-card h4 {
            text-align: center;
            margin-bottom: 20px;
        }

        .forgot-description {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .form-control {
            height: 48px;
            border-radius: 8px;
        }

        .btn-forgot {
            width: 100%;
            background: #46200b;
            color: white;
            border-radius: 8px;
            padding: 12px;
            margin-top: 10px;
        }

        .btn-forgot:hover {
            background: #6b351b;
            color: white;
        }

        .forgot-links {
            text-align: center;
            margin-top: 20px;
        }

        .forgot-links a {
            color: #8b4513;
        }
    </style>
</head>

<body>

<div class="forgot-container">
    <div class="forgot-card">

        <div class="forgot-logo">
            <img src="{{ asset('guest/images/logo-bakery.webp') }}" alt="Logo">
            <h3>Aroma Avvolgente</h3>
        </div>

        <h4>Lupa Password?</h4>

        <p class="forgot-description">
            Masukkan alamat email yang kamu gunakan saat mendaftar.
            Kami akan mengirimkan link untuk mengatur ulang password.
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email kamu"
                    required
                >
            </div>

            <button type="submit" class="btn btn-forgot">
                Kirim Link Reset Password
            </button>
        </form>

        <div class="forgot-links">
            <a href="{{ route('login') }}">Kembali ke Login</a>
        </div>

    </div>
</div>

</body>
</html>
