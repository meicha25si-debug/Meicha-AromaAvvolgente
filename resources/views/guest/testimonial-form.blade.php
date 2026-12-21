<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aroma Avvolgente | Berikan Testimonial</title>

    <link rel="stylesheet" href="{{ asset('guest/css/bootstrap.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('guest/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/responsive.css') }}">

    <style>
        .testimonial-form-section {
            padding: 65px 0;
            min-height: 550px;
            background: #fff8f1;
        }

        .testimonial-form-card {
            max-width: 700px;
            margin: auto;
            padding: 35px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 3px 18px rgba(0,0,0,.08);
        }

        .testimonial-form-card h2 {
            color: #814329;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .testimonial-form-card p {
            color: #777;
        }

        .testimonial-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 8px;
            margin: 15px 0 25px;
        }

        .testimonial-rating input {
            display: none;
        }

        .testimonial-rating label {
            color: #ccc;
            font-size: 38px;
            cursor: pointer;
            margin-bottom: 0;
        }

        .testimonial-rating label:hover,
        .testimonial-rating label:hover ~ label,
        .testimonial-rating input:checked ~ label {
            color: #e5a52b;
        }

        .testimonial-form-card textarea {
            min-height: 150px;
            resize: vertical;
        }

        .btn-testimonial {
            background: #a65a35;
            color: #fff;
            border: none;
            padding: 11px 24px;
        }

        .btn-testimonial:hover {
            background: #814329;
            color: #fff;
        }

        .btn-back-testimonial {
            color: #814329;
            border: 1px solid #a65a35;
            padding: 10px 20px;
        }
    </style>
</head>
<body>
<div class="main_body_content">
    <div class="hero_area">
        <header class="header_section">
            <div class="container-fluid">
                <nav class="navbar navbar-expand-lg custom_nav-container">
                    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                        <img src="{{ asset('guest/images/logo-bakery.webp') }}"
                             alt="Logo Aroma Avvolgente"
                             style="height:42px;width:42px;margin-right:10px;">
                        <span>Aroma Avvolgente</span>
                    </a>

                    <button class="navbar-toggler" type="button"
                            data-toggle="collapse"
                            data-target="#navbarSupportedContent">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav mx-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('pesanan.index') }}">Pesanan Saya</a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>
    </div>

    <section class="testimonial-form-section">
        <div class="container">
            <div class="testimonial-form-card">
                <div class="text-center mb-4">
                    <h2>Berikan Testimonial</h2>
                    <p>Bagikan pengalaman Anda bersama Aroma Avvolgente.</p>
                    <p>
                        <strong>Kode Pesanan:</strong>
                        {{ $pesanan->kode_pesanan }}
                    </p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('testimonial.store', $pesanan->id) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label><strong>Bagaimana pengalaman Anda?</strong></label>

                        <div class="testimonial-rating">
                            @for($rating = 5; $rating >= 1; $rating--)
                                <input type="radio"
                                       id="rating{{ $rating }}"
                                       name="rating"
                                       value="{{ $rating }}"
                                       {{ old('rating') == $rating ? 'checked' : '' }}
                                       required>
                                <label for="rating{{ $rating }}" title="{{ $rating }} bintang">★</label>
                            @endfor
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="ulasan"><strong>Ulasan Anda</strong></label>
                        <textarea
                            name="ulasan"
                            id="ulasan"
                            class="form-control"
                            placeholder="Ceritakan rasa, kualitas, pelayanan, atau pengalaman Anda..."
                            minlength="5"
                            maxlength="1000"
                            required>{{ old('ulasan') }}</textarea>
                        <small class="text-muted">Minimal 5 karakter dan maksimal 1.000 karakter.</small>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <a href="{{ route('pesanan.show', $pesanan->id) }}"
                           class="btn btn-back-testimonial">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-testimonial">
                            <i class="fa fa-paper-plane"></i>
                            Kirim Testimonial
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<footer class="container-fluid footer_section">
    <div class="container">
        <div class="col-md-11 col-lg-8 mx-auto">
            <p>
                &copy; <span id="displayYear"></span>
                All Rights Reserved By Aroma Avvolgente
            </p>
        </div>
    </div>
</footer>

<script src="{{ asset('guest/js/jquery-3.4.1.min.js') }}"></script>
<script src="{{ asset('guest/js/bootstrap.js') }}"></script>
<script src="{{ asset('guest/js/custom.js') }}"></script>
</body>
</html>