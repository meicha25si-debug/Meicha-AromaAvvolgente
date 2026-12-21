<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aroma Avvolgente | Pesanan Saya</title>

    <link rel="stylesheet" href="{{ asset('guest/css/bootstrap.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('guest/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/responsive.css') }}">

    <style>
        .hero_area {
            height: auto !important;
            min-height: 0 !important;
        }

        .pesanan-section {
            padding: 55px 0;
            min-height: 500px;
        }

        .pesanan-card {
            background: #fff;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .pesanan-card h5 {
            color: #814329;
            font-weight: 600;
        }

        .pesanan-info {
            color: #666;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .pesanan-total {
            color: #a65a35;
            font-size: 19px;
            font-weight: 700;
        }

        .btn-pesanan {
            background: #a65a35;
            color: #fff;
            border: none;
        }

        .btn-pesanan:hover {
            background: #814329;
            color: #fff;
        }

        .pesanan-kosong {
            background: #fff;
            padding: 55px 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .pesanan-kosong i {
            font-size: 55px;
            color: #a65a35;
            margin-bottom: 20px;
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
                        <img src="{{ asset('guest/images/logo-bakery.webp') }}" alt="Logo Aroma Avvolgente" style="height:42px;width:42px;margin-right:10px;">
                        <span>Aroma Avvolgente</span>
                    </a>

                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/#about') }}">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/#chocolate') }}">Bread</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('cart.index') }}">
                                    <i class="fa fa-shopping-cart"></i> Keranjang
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('pesanan.index') }}">
                                    <i class="fa fa-list"></i> Pesanan Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Admin</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="menuLainnya"
                                   role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Lainnya
                                </a>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="menuLainnya">
                                    <a class="dropdown-item" href="{{ url('/#contact') }}">Contact Us</a>
                                    <a class="dropdown-item" href="{{ url('/#testimonial') }}">Testimonial</a>
                                    @auth
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">Logout</button>
                                        </form>
                                    @endauth
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>
    </div>

    <section class="pesanan-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Pesanan Saya</h2>
                <p>Lihat daftar dan perkembangan pesanan kue Anda.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($pesanans->isEmpty())
                <div class="pesanan-kosong">
                    <i class="fa fa-shopping-bag"></i>
                    <h4>Belum Ada Pesanan</h4>
                    <p>Anda belum memiliki riwayat pesanan.</p>
                    <a href="{{ url('/#chocolate') }}" class="btn btn-pesanan mt-3">
                        Mulai Belanja
                    </a>
                </div>
            @else
                @foreach($pesanans as $pesanan)
                    <div class="pesanan-card">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h5>
                                    Pesanan {{ $pesanan->kode_pesanan }}
                                </h5>

                                <p class="pesanan-info">
                                    <i class="fa fa-calendar"></i>
                                    {{ $pesanan->created_at->format('d/m/Y H:i') }}
                                </p>

                                <p class="pesanan-info">
                                    Jenis Pesanan:
                                    @if($pesanan->jenis_pesanan === 'dine_in')
                                        Makan di Tempat
                                    @elseif($pesanan->jenis_pesanan === 'take_away')
                                        Dibawa Pulang
                                    @elseif($pesanan->jenis_pesanan === 'delivery')
                                        Diantar ke Alamat
                                    @endif
                                </p>

                                <p class="pesanan-info">
                                    Pembayaran:
                                    {{ strtoupper($pesanan->metode_pembayaran) }}
                                </p>

                                <p class="pesanan-info">
                                    Status Pesanan:
                                    <strong>{{ ucfirst(str_replace('_', ' ', $pesanan->status_pesanan)) }}</strong>
                                </p>

                                <p class="pesanan-info">
                                    Status Pembayaran:
                                    <strong>{{ ucfirst(str_replace('_', ' ', $pesanan->status_pembayaran)) }}</strong>
                                </p>
                            </div>

                            <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
                                <p class="mb-1">Total Pembayaran</p>
                                <p class="pesanan-total">
                                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </p>

                                <a href="{{ route('pesanan.show', $pesanan->id) }}"
                                   class="btn btn-pesanan">
                                    <i class="fa fa-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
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
