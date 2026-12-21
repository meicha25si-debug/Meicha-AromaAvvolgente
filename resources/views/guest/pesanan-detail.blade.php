<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aroma Avvolgente | Detail Pesanan</title>

    <link rel="stylesheet" href="{{ asset('guest/css/bootstrap.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('guest/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/responsive.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        .hero_area {
            height: auto !important;
            min-height: 0 !important;
        }

        .detail-section {
            padding: 55px 0;
            min-height: 500px;
        }

        .detail-card {
            background: #fff;
            padding: 25px;
            margin-bottom: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .detail-card h4 {
            color: #814329;
            margin-bottom: 22px;
        }

        .detail-row {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-total {
            color: #a65a35;
            font-size: 21px;
            font-weight: 700;
        }

        .btn-detail {
            background: #a65a35;
            color: #fff;
        }

        .btn-detail:hover {
            background: #814329;
            color: #fff;
        }

        .table th {
            color: #814329;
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

    <section class="detail-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Detail Pesanan</h2>
                <p>Informasi lengkap pesanan Anda.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="detail-card">
                <h4>
                    <i class="fa fa-file-text-o"></i>
                    {{ $pesanan->kode_pesanan }}
                </h4>

                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-row">
                            <strong>Tanggal Pesanan</strong><br>
                            {{ $pesanan->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div class="detail-row">
                            <strong>Jenis Pesanan</strong><br>
                            @if($pesanan->jenis_pesanan === 'dine_in')
                                Makan di Tempat
                            @elseif($pesanan->jenis_pesanan === 'take_away')
                                Dibawa Pulang
                            @elseif($pesanan->jenis_pesanan === 'delivery')
                                Diantar ke Alamat
                            @endif
                        </div>

                        @if($pesanan->jenis_pesanan === 'delivery')
                            <div class="detail-row">
                                <strong>Alamat Pengiriman</strong><br>
                                {{ $pesanan->alamat_pengiriman ?: 'Alamat belum tersedia.' }}
                            </div>

                            @if($pesanan->latitude !== null && $pesanan->longitude !== null)
                                <div class="detail-row">
                                    <strong>Titik Lokasi Pengiriman</strong>
                                    <div id="delivery-map-customer"
                                         style="height: 320px; width: 100%; border-radius: 8px; z-index: 1;">
                                    </div>
                                    <small class="text-muted">
                                        Lokasi yang dipilih saat checkout.
                                    </small>
                                </div>
                            @endif
                        @endif
                        <div class="detail-row">
                            <strong>Metode Pembayaran</strong><br>
                            {{ strtoupper($pesanan->metode_pembayaran) }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-row">
                            <strong>Status Pesanan</strong><br>
                            {{ ucfirst(str_replace('_', ' ', $pesanan->status_pesanan)) }}
                        </div>
                        <div class="detail-row">
                            <strong>Status Pembayaran</strong><br>
                            {{ ucfirst(str_replace('_', ' ', $pesanan->status_pembayaran)) }}
                        </div>
                        <div class="detail-row">
                            <strong>Catatan</strong><br>
                            {{ $pesanan->catatan ?: 'Tidak ada catatan.' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="detail-card">
                <h4>Produk yang Dipesan</h4>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th class="text-center">Harga</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pesanan->detailPesanans as $detail)
                                <tr>
                                    <td>{{ $detail->nama_kue }}</td>
                                    <td class="text-center">
                                        Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">{{ $detail->jumlah }}</td>
                                    <td class="text-right">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <strong>Total Pembayaran</strong>
                    <span class="detail-total">
                        Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            @if($pesanan->status_pesanan === 'selesai')
                <div class="detail-card mt-3">
                    <h4>Bagikan Pengalaman Anda</h4>

                    @if($pesanan->testimonial)
                        <p class="mb-2">
                            Testimonial Anda sudah dikirim.
                        </p>

                    @else
                        <p>Berikan penilaian dan ulasan mengenai pengalaman Anda berbelanja di Aroma Avvolgente.</p>

                        <a href="{{ route('testimonial.create', $pesanan->id) }}"
                           class="btn btn-detail">
                            <i class="fa fa-star"></i>
                            Berikan Testimonial
                        </a>
                    @endif
                </div>
            @endif

            <a href="{{ route('pesanan.index') }}" class="btn btn-detail">
                <i class="fa fa-arrow-left"></i> Kembali ke Pesanan Saya
            </a>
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

@if($pesanan->latitude !== null && $pesanan->longitude !== null)
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lat = @json((float) $pesanan->latitude);
            const lng = @json((float) $pesanan->longitude);

            const map = L.map('delivery-map-customer').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker([lat, lng]).addTo(map);
        });
    </script>
@endif
</body>
</html>
