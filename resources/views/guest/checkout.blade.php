<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Aroma Avvolgente | Checkout</title>

    <link rel="stylesheet" href="{{ asset('guest/css/bootstrap.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('guest/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/responsive.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        .checkout-section {
            padding: 70px 0;
            min-height: 550px;
        }

        .checkout-title {
            margin-bottom: 35px;
        }

        .checkout-card {
            background: #fff;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .checkout-card h4 {
            margin-bottom: 25px;
        }

        .checkout-option {
            padding: 15px;
            margin-bottom: 12px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
        }

        .checkout-option label {
            cursor: pointer;
            margin-bottom: 0;
        }

        .checkout-option input {
            margin-right: 8px;
        }

        .checkout-total {
            color: #a65a35;
            font-size: 20px;
        }

        .btn-checkout {
            background: #a65a35;
            color: #fff;
            border: none;
            padding: 12px;
            font-weight: 600;
        }

        .btn-checkout:hover {
            background: #814329;
            color: #fff;
        }

        .checkout-product {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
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

    <section class="checkout-section">
        <div class="container">
            <div class="checkout-title text-center">
                <h2>Checkout Pesanan</h2>
                <p>Lengkapi informasi pemesanan kue Anda.</p>
            </div>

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
                $total = $cart->items->sum(function ($item) {
                    return $item->produkKue->harga * $item->quantity;
                });
            @endphp

            <div class="row">
                <div class="col-lg-7">
                    <div class="checkout-card">
                        <h4>Informasi Pemesanan</h4>

                        <form action="{{ route('checkout.store') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="font-weight-bold d-block mb-3">
                                    Jenis Pesanan
                                </label>

                                <div class="checkout-option">
                                    <label for="dine_in">
                                        <input type="radio"
                                               name="jenis_pesanan"
                                               id="dine_in"
                                               value="dine_in"
                                               {{ old('jenis_pesanan', 'take_away') === 'dine_in' ? 'checked' : '' }}
                                               required>
                                        Makan di Tempat
                                    </label>
                                </div>

                                <div class="checkout-option">
                                    <label for="take_away">
                                        <input type="radio"
                                               name="jenis_pesanan"
                                               id="take_away"
                                               value="take_away"
                                               {{ old('jenis_pesanan', 'take_away') === 'take_away' ? 'checked' : '' }}
                                               required>
                                        Dibawa Pulang
                                    </label>
                                </div>

                                <div class="checkout-option">
                                    <label for="delivery">
                                        <input type="radio"
                                               name="jenis_pesanan"
                                               id="delivery"
                                               value="delivery"
                                               {{ old('jenis_pesanan') === 'delivery' ? 'checked' : '' }}
                                               required>
                                        Diantar ke Alamat
                                    </label>
                                </div>

                                <div class="form-group mt-3"
                                     id="alamat-pengiriman-wrapper"
                                     style="display: none;">
                                    <label for="alamat_pengiriman" class="font-weight-bold">
                                        Alamat Pengiriman
                                    </label>
                                    <textarea class="form-control"
                                              id="alamat_pengiriman"
                                              name="alamat_pengiriman"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Masukkan alamat lengkap pengiriman">{{ old('alamat_pengiriman') }}</textarea>
                                    <small class="text-muted">
                                        Wajib diisi jika memilih Diantar ke Alamat.
                                    </small>

                                    <div class="mt-3">
                                        <label class="font-weight-bold">
                                            Pilih Titik Lokasi Pengiriman
                                        </label>

                                        <button type="button"
                                                id="gunakan-lokasi"
                                                class="btn btn-outline-primary btn-sm btn-block mb-2">
                                            <i class="fa fa-map-marker"></i>
                                            Gunakan Lokasi Saya
                                        </button>

                                        <div id="delivery-map"
                                             style="height: 320px; width: 100%; border-radius: 8px; z-index: 1;">
                                        </div>

                                        <small class="text-muted d-block mt-2">
                                            Klik peta untuk menentukan titik lokasi pengiriman.
                                        </small>

                                        <input type="hidden"
                                               name="latitude"
                                               id="latitude"
                                               value="{{ old('latitude') }}">

                                        <input type="hidden"
                                               name="longitude"
                                               id="longitude"
                                               value="{{ old('longitude') }}">

                                        <div id="koordinat-info"
                                             class="small text-muted mt-1">
                                            Belum ada titik lokasi yang dipilih.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="font-weight-bold d-block mb-3">
                                    Metode Pembayaran
                                </label>

                                <div class="checkout-option">
                                    <label for="cash">
                                        <input type="radio"
                                               name="metode_pembayaran"
                                               id="cash"
                                               value="cash"
                                               {{ old('metode_pembayaran', 'cash') === 'cash' ? 'checked' : '' }}
                                               required>
                                        <i class="fa fa-money"></i>
                                        Cash (Bayar Tunai)
                                    </label>
                                </div>

                                <div class="checkout-option">
                                    <label for="qris">
                                        <input type="radio"
                                               name="metode_pembayaran"
                                               id="qris"
                                               value="qris"
                                               {{ old('metode_pembayaran') === 'qris' ? 'checked' : '' }}
                                               required>
                                        <i class="fa fa-qrcode"></i>
                                        QRIS
                                        <small class="text-muted d-block ml-4">
                                            Pembayaran QRIS memerlukan verifikasi admin.
                                        </small>
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="catatan" class="font-weight-bold">
                                    Catatan Pesanan (Opsional)
                                </label>

                                <textarea class="form-control"
                                          id="catatan"
                                          name="catatan"
                                          rows="3"
                                          maxlength="1000"
                                          placeholder="Contoh: Tuliskan ucapan pada kue...">{{ old('catatan') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-checkout btn-block">
                                <i class="fa fa-check-circle"></i>
                                Buat Pesanan
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="checkout-card">
                        <h4>Ringkasan Pesanan</h4>

                        @foreach($cart->items as $item)
                            @php
                                $subtotal = $item->produkKue->harga * $item->quantity;
                            @endphp

                            <div class="checkout-product d-flex justify-content-between">
                                <div>
                                    <strong>{{ $item->produkKue->nama_kue }}</strong>
                                    <div class="text-muted small">
                                        {{ $item->quantity }} x
                                        Rp {{ number_format($item->produkKue->harga, 0, ',', '.') }}
                                    </div>
                                </div>

                                <strong>
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </strong>
                            </div>
                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Total Pembayaran</strong>
                            <strong class="checkout-total">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <a href="{{ route('cart.index') }}"
                           class="btn btn-outline-secondary btn-block mt-4">
                            <i class="fa fa-arrow-left"></i>
                            Kembali ke Keranjang
                        </a>
                    </div>
                </div>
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

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisPesanan = document.querySelectorAll('input[name="jenis_pesanan"]');
    const alamatWrapper = document.getElementById('alamat-pengiriman-wrapper');
    const alamatInput = document.getElementById('alamat_pengiriman');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const koordinatInfo = document.getElementById('koordinat-info');
    const lokasiButton = document.getElementById('gunakan-lokasi');
    const form = alamatInput.closest('form');

    let map = null;
    let marker = null;

    function updatePoint(lat, lng) {
        latitudeInput.value = lat.toFixed(7);
        longitudeInput.value = lng.toFixed(7);

        koordinatInfo.textContent =
            'Latitude: ' + lat.toFixed(7) +
            ' | Longitude: ' + lng.toFixed(7);

        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng]).addTo(map);
        }
    }

    function initializeMap() {
        if (map) {
            map.invalidateSize();
            return;
        }

        map = L.map('delivery-map').setView([-2.5, 118], 5);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        map.on('click', function (event) {
            updatePoint(event.latlng.lat, event.latlng.lng);
        });

        const oldLat = parseFloat(latitudeInput.value);
        const oldLng = parseFloat(longitudeInput.value);

        if (latitudeInput.value !== '' && longitudeInput.value !== '' &&
            Number.isFinite(oldLat) && Number.isFinite(oldLng)) {
            map.setView([oldLat, oldLng], 16);
            updatePoint(oldLat, oldLng);
        }
    }

    function toggleAlamatPengiriman() {
        const pilihan = document.querySelector('input[name="jenis_pesanan"]:checked');
        const isDelivery = pilihan && pilihan.value === 'delivery';

        alamatWrapper.style.display = isDelivery ? 'block' : 'none';
        alamatInput.required = isDelivery;

        if (isDelivery) {
            initializeMap();
            setTimeout(function () {
                map.invalidateSize();
            }, 150);
        } else {
            alamatInput.value = '';
            latitudeInput.value = '';
            longitudeInput.value = '';
            koordinatInfo.textContent = 'Belum ada titik lokasi yang dipilih.';

            if (marker && map) {
                map.removeLayer(marker);
                marker = null;
            }
        }
    }

    jenisPesanan.forEach(function (radio) {
        radio.addEventListener('change', toggleAlamatPengiriman);
    });

    lokasiButton.addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Browser tidak mendukung fitur lokasi.');
            return;
        }

        lokasiButton.disabled = true;
        lokasiButton.textContent = 'Mengambil lokasi...';

        navigator.geolocation.getCurrentPosition(
            async function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                initializeMap();
                map.setView([lat, lng], 17);
                updatePoint(lat, lng);

                lokasiButton.textContent = 'Mengambil alamat...';

                try {
                    const response = await fetch(
                        'https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat='
                        + encodeURIComponent(lat)
                        + '&lon=' + encodeURIComponent(lng)
                        + '&addressdetails=1&accept-language=id'
                    );

                    if (!response.ok) {
                        throw new Error('Gagal mengambil alamat.');
                    }

                    const data = await response.json();

                    if (data && data.address) {
                        const a = data.address;

                        const bagianAlamat = [
                            [a.house_number, a.road].filter(Boolean).join(' '),
                            a.neighbourhood,
                            a.suburb,
                            a.village || a.town || a.city,
                            a.city_district,
                            a.county,
                            a.state,
                            a.postcode,
                            a.country
                        ].filter(Boolean);

                        alamatInput.value = [...new Set(bagianAlamat)].join(', ')
                            || data.display_name
                            || '';

                        if (alamatInput.value) {
                            alert('Lokasi berhasil ditemukan dan alamat telah diisi otomatis. Silakan periksa kembali alamatnya.');
                        } else {
                            alert('Titik lokasi berhasil ditemukan, tetapi alamat belum tersedia. Silakan isi alamat secara manual.');
                        }
                    } else {
                        alert('Titik lokasi berhasil ditemukan, tetapi alamat belum tersedia. Silakan isi alamat secara manual.');
                    }
                } catch (error) {
                    alert('Titik lokasi berhasil ditemukan, tetapi alamat otomatis gagal dimuat. Silakan isi alamat secara manual.');
                } finally {
                    lokasiButton.disabled = false;
                    lokasiButton.innerHTML =
                        '<i class="fa fa-map-marker"></i> Gunakan Lokasi Saya';
                }
            },
            function () {
                alert('Lokasi tidak berhasil diambil. Izinkan akses lokasi atau pilih titik langsung pada peta.');

                lokasiButton.disabled = false;
                lokasiButton.innerHTML =
                    '<i class="fa fa-map-marker"></i> Gunakan Lokasi Saya';
            },
            {
                enableHighAccuracy: true,
                timeout: 15000
            }
        );
    });

    form.addEventListener('submit', function (event) {
        const pilihan = document.querySelector('input[name="jenis_pesanan"]:checked');

        if (pilihan && pilihan.value === 'delivery' &&
            (!latitudeInput.value || !longitudeInput.value)) {
            event.preventDefault();
            alert('Silakan pilih titik lokasi pengiriman pada peta terlebih dahulu.');
        }
    });

    toggleAlamatPengiriman();
});
</script>
</body>
</html>



