<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Aroma Avvolgente | Keranjang Belanja</title>

    <link rel="stylesheet" href="{{ asset('guest/css/bootstrap.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('guest/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/responsive.css') }}">

    <style>
        .cart-section {
            padding: 70px 0;
            min-height: 500px;
        }

        .cart-title {
            margin-bottom: 35px;
        }

        .cart-item, .cart-summary, .cart-empty {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .cart-image {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-summary {
            padding: 25px;
        }

        .quantity-input {
            width: 85px;
            text-align: center;
        }

        .cart-empty {
            padding: 50px 20px;
            text-align: center;
        }

        .cart-empty i {
            font-size: 55px;
            color: #a65a35;
            margin-bottom: 20px;
        }

        .btn-cart {
            background: #a65a35;
            color: #fff;
            border: none;
        }

        .btn-cart:hover {
            background: #814329;
            color: #fff;
        }

        .cart-remove {
            color: #dc3545;
            border: none;
            background: none;
            cursor: pointer;
        }
    
        

            /* Penyesuaian tinggi header halaman transaksi */
        .hero_area {
            height: auto !important;
            min-height: 0 !important;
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

    <section class="cart-section">
        <div class="container">
            <div class="cart-title text-center">
                <h2>Keranjang Belanja</h2>
                <p>Periksa kembali produk kue pilihan Anda sebelum melanjutkan.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $items = $cart?->items ?? collect();
                $total = $items->sum(function ($item) {
                    return $item->produkKue->harga * $item->quantity;
                });
            @endphp

            @if($items->isEmpty())
                <div class="cart-empty">
                    <i class="fa fa-shopping-basket"></i>
                    <h4>Keranjang Anda Masih Kosong</h4>
                    <p>Yuk, pilih kue favorit Anda dari katalog kami.</p>
                    <a href="{{ url('/#chocolate') }}" class="btn btn-cart mt-3">Mulai Belanja</a>
                </div>
            @else
                <div class="row">
                    <div class="col-lg-8">
                        @foreach($items as $item)
                            <div class="cart-item">
                                <div class="row align-items-center">
                                    <div class="col-4 col-md-3 text-center">
                                        @if($item->produkKue->images->isNotEmpty())
                                            <img src="{{ asset('storage/' . $item->produkKue->images->first()->path) }}"
                                                 alt="{{ $item->produkKue->nama_kue }}"
                                                 class="cart-image">
                                        @else
                                            <div class="cart-image d-flex align-items-center justify-content-center bg-light">
                                                <i class="fa fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-8 col-md-9">
                                        <h5>{{ $item->produkKue->nama_kue }}</h5>
                                        <p class="mb-1">Kategori: {{ $item->produkKue->kategori }}</p>
                                        <p class="font-weight-bold mb-2">
                                            Rp {{ number_format($item->produkKue->harga, 0, ',', '.') }}
                                        </p>

                                        <div class="d-flex align-items-center flex-wrap">
                                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center">
                                                @csrf
                                                @method('PUT')
                                                <input type="number" name="quantity"
                                                       value="{{ $item->quantity }}"
                                                       min="1" max="{{ $item->produkKue->stok }}"
                                                       class="form-control quantity-input">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary ml-2">
                                                    Perbarui
                                                </button>
                                            </form>

                                            <form action="{{ route('cart.destroy', $item->id) }}"
                                                  method="POST" class="ml-3"
                                                  onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cart-remove">
                                                    <i class="fa fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <p class="mt-2 mb-0">
                                            Subtotal:
                                            <strong>Rp {{ number_format($item->produkKue->harga * $item->quantity, 0, ',', '.') }}</strong>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <a href="{{ url('/#chocolate') }}" class="btn btn-outline-secondary">
                            <i class="fa fa-arrow-left"></i> Lanjut Belanja
                        </a>
                    </div>

                    <div class="col-lg-4 mt-4 mt-lg-0">
                        <div class="cart-summary">
                            <h4 class="mb-4">Ringkasan Belanja</h4>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Total Produk</span>
                                <strong>{{ $items->sum('quantity') }}</strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total Belanja</strong>
                                <strong class="text-danger">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </strong>
                            </div>

                            <a href="{{ route('checkout.create') }}" class="btn btn-cart btn-block">
                                <i class="fa fa-credit-card"></i> Lanjutkan ke Checkout
                            </a>

                            <small class="text-muted d-block mt-3">
                                Pilih jenis pesanan dan metode pembayaran pada halaman checkout.
                            </small>
                        </div>
                    </div>
                </div>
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




