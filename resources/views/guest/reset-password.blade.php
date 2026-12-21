<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Aroma Avvolgente</title>

    <link rel="stylesheet" href="{{ asset('guest/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/responsive.css') }}">

    <style>
        body {
            background: #f8f5f2;
        }
        .reset-card {
            max-width: 450px;
            margin: 80px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
        }
        .brand-title {
            color: #46200b;
            text-align: center;
            margin-bottom: 10px;
        }
        .btn-reset {
            background: #46200b;
            color: white;
            width: 100%;
        }
        .btn-reset:hover {
            background: #8b4513;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="reset-card">
        <div class="text-center mb-4">
            <img src="{{ asset('guest/images/logo-bakery.webp') }}" alt="Aroma Avvolgente" style="width: 100px;">
        </div>

        <h3 class="brand-title">Reset Password</h3>
        <p class="text-center text-muted mb-4">
            Silakan masukkan password baru Anda.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email', $email) }}" required>
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password" class="form-control"
                       minlength="8" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                       class="form-control" minlength="8" required>
            </div>

            <button type="submit" class="btn btn-reset mt-3">
                Ubah Password
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" style="color: #8b4513;">
                Kembali ke Login
            </a>
        </div>
    </div>
</div>

</body>
</html>
