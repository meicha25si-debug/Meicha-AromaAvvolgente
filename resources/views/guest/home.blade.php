<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title>Aroma Avvolgente | Beranda</title>


  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="{{ asset('guest/css/bootstrap.css') }}" />
  <!--slick slider stylesheet -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.9/slick.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.9/slick-theme.min.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet" />
  <!-- slick slider -->

  <link rel="stylesheet" href="{{ asset('guest/css/slick-theme.css') }}" />
  <!-- font awesome style -->
  <link href="{{ asset('guest/css/font-awesome.min.css') }}" rel="stylesheet" />
  <!-- Custom styles for this template -->
  <link href="{{ asset('guest/css/style.css') }}" rel="stylesheet" />
  <!-- responsive style -->
  <link href="{{ asset('guest/css/responsive.css') }}" rel="stylesheet" />

</head>

<body>

  <div class="main_body_content">

    <div class="hero_area">
      <!-- header section strats -->
      <header class="header_section">
        <div class="container-fluid">
          <nav class="navbar navbar-expand-lg custom_nav-container ">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}" aria-label="Aroma Avvolgente Beranda">
              <img src="{{ asset('guest/images/logo-bakery.webp') }}" alt="Logo Aroma Avvolgente" style="height:42px;width:42px;margin-right:10px;">
              <span>Aroma Avvolgente</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class=""> </span>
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
               role="button" data-toggle="dropdown" aria-haspopup="true"
               aria-expanded="false">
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
      <!-- end header section -->
      <!-- slider section -->
      <section class="slider_section bakery-hero">
    <link href="https://fonts.googleapis.com/css2?family=Yellowtail&display=swap" rel="stylesheet">
    <div class="container">
        <div class="hero-content">
    <p class="hero-subtitle">Aroma Avvolgente Bakery</p>
    <h1>Yummy</h1>
    <a href="#about" class="hero-button">
        Kenali Kami
    </a>
</div>
    </div>
</section>
      <!-- end slider section -->
    </div>

    <!-- about section -->

    <section id="about" class="about_section layout_padding ">
      <div class="container  ">
        <div class="row">
          <div class="col-md-6">
            <div class="detail-box">
              <div class="heading_container">
                <h2>
                  Tentang Aroma Avvolgente
                </h2>
              </div>
              <p>
                Aroma Avvolgente adalah toko roti dan kue yang hadir untuk memberikan kebahagiaan melalui berbagai pilihan produk bakery yang lezat dan berkualitas. Setiap produk dibuat dengan penuh perhatian menggunakan bahan-bahan pilihan untuk menghadirkan cita rasa yang istimewa. Kami berkomitmen untuk menyediakan berbagai pilihan roti dan kue yang cocok dinikmati dalam setiap momen. Melalui Aroma Avvolgente, kami ingin menjadikan setiap gigitan sebagai pengalaman yang menyenangkan dan berkesan. </p>
              <a href="#chocolate">
                <span>
                  Lihat Produk Kami
                </span>
                <img src="{{ asset('guest/images/color-arrow.png') }}" alt="">
              </a>
            </div>
          </div>
          <div class="col-md-6">
            <div class="img-box">
              <img src="{{ asset('guest/images/roti.jpg') }}" alt="Produk roti Aroma Avvolgente">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- end about section -->

    <!-- chocolate section -->

    <section id="chocolate" class="chocolate_section ">
      <div class="container">
        <div class="heading_container">
          <h2>
            Our Bread Products
          </h2>
          <p>
            Many desktop publishing packages and web pagend web page editors now use Lorem Ipsum as their
          </p>
        </div>
      </div>
      <div class="container">
        @forelse ($produkKues->groupBy('kategori') as $kategori => $daftarProduk)
          <div class="category-group">
            <h3 class="category-title">{{ $kategori }}</h3>

            <div class="produk-grid">
              @foreach ($daftarProduk as $produkKue)
                @forelse ($produkKue->images as $image)
                  <div class="produk-card">
                    <div class="produk-image">
                      <img src="{{ asset('storage/' . $image->path) }}"
                           alt="{{ $produkKue->nama_kue }}">
                    </div>

                    <div class="produk-detail">
                      <h6>{{ $produkKue->nama_kue }}</h6>
                      <h5>Rp {{ number_format($produkKue->harga, 0, ',', '.') }}</h5>

                      @auth
                        @if (auth()->user()->role === 'pelanggan')
                          <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="produk_kue_id" value="{{ $produkKue->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" title="Tambah ke Keranjang">
                              <i class="fa fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                          </form>
                        @else
                          <a href="{{ route('login') }}" class="produk-cart">
                            <i class="fa fa-shopping-cart"></i> Login Pelanggan
                          </a>
                        @endif
                      @else
                        <a href="{{ route('login') }}" class="produk-cart">
                          <i class="fa fa-shopping-cart"></i> Login untuk Memesan
                        </a>
                      @endauth
                    </div>
                  </div>
                @empty
                  <div class="produk-card">
                    <div class="produk-image">
                      <span>Belum ada foto</span>
                    </div>
                    <div class="produk-detail">
                      <h6>{{ $produkKue->nama_kue }}</h6>
                      <h5>Rp {{ number_format($produkKue->harga, 0, ',', '.') }}</h5>
                    </div>
                  </div>
                @endforelse
              @endforeach
            </div>
          </div>
        @empty
          <p style="text-align:center;">Belum ada produk kue.</p>
        @endforelse
      </div>
    </section>

    <!-- end chocolate section -->

    <!-- offer section -->

    <section class="offer_section layout_padding">
      <div class="container">
        <div class="box">
          <div class="detail-box">
            <h2>
              Penawaran Spesial
            </h2>
            <h3>
              Nikmati Kelezatan <br>
              Roti dan Kue Pilihan Kami
            </h3>
            <a href="#chocolate">
              Jelajahi Produk
            </a>
          </div>
          <div class="img-box">
            <img src="{{ asset('guest/images/roti-utama.webp') }}" alt="">
          </div>
        </div>
        <div class="btn-box">
          <a href="#chocolate">
            <span>
              Lihat Selengkapnya
            </span>
            <img src="{{ asset('guest/images/color-arrow.png') }}" alt="">
          </a>
        </div>
      </div>
    </section>

    <!-- end offer section -->

    <!-- testimonial section -->
    <section id="testimonial" class="testimonial-modern">
        <div class="container">

            <div class="testimonial-heading">
                <span class="testimonial-subtitle">AROMA AVVOLGENTE</span>
                <h2>Testimonial</h2>
                <h3>Apa Kata Pelanggan Kami?</h3>
                <div class="testimonial-line"></div>
                <p>
                    Terima kasih atas kepercayaan dan ulasan dari pelanggan kami.
                    Kepuasan Anda adalah kebahagiaan kami!
                </p>
            </div>

            <div class="testimonial-wrapper">
    <button type="button" class="testimonial-arrow"
            onclick="moveTestimonial(-1)" aria-label="Sebelumnya">
        <i class="fa fa-chevron-left"></i>
    </button>

    <div class="testimonial-track" id="testimonialTrack"
         style="display:flex; flex-wrap:nowrap; gap:22px; overflow-x:auto; scroll-behavior:smooth; flex:1; min-width:0;">

        @forelse ($testimonials as $testimonial)
            @php
                $namaPelanggan = trim(
                    ($testimonial->pelanggan->first_name ?? '') . ' ' .
                    ($testimonial->pelanggan->last_name ?? '')
                );

                if ($namaPelanggan === '') {
                    $namaPelanggan = $testimonial->pelanggan->user->name ?? 'Pelanggan';
                }
            @endphp

            <div class="testimonial-card"
                 style="flex:0 0 calc(33.333% - 15px); min-width:250px;">
                <div class="testimonial-profile">
                    <div class="testimonial-avatar">{{ strtoupper(substr($namaPelanggan, 0, 1)) }}</div>
                    <div>
                        <h4>{{ $namaPelanggan }}</h4>
                        <span>Pelanggan</span>
                        <div class="testimonial-stars">{{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}</div>
                    </div>
                </div>

                <div class="testimonial-quote">“</div>
                <p class="testimonial-message">{{ $testimonial->ulasan }}</p>
                <div class="testimonial-card-footer">♡ Aroma Avvolgente</div>
            </div>
        @empty
            <div class="testimonial-card" style="flex:0 0 100%;">
                <div class="testimonial-profile">
                    <div class="testimonial-avatar">A</div>
                    <div>
                        <h4>Aroma Avvolgente</h4>
                        <span>Testimonial</span>
                    </div>
                </div>
                <p class="testimonial-message">
                    Belum ada testimonial yang disetujui.
                    Jadilah pelanggan pertama yang berbagi pengalaman!
                </p>
            </div>
        @endforelse

    </div>

    <button type="button" class="testimonial-arrow"
            onclick="moveTestimonial(1)" aria-label="Berikutnya">
        <i class="fa fa-chevron-right"></i>
    </button>
</div>
<div class="testimonial-bottom">
                <span>â™¡</span>
                Terima kasih telah memilih Aroma Avvolgente.
                <span>â™¡</span>
            </div>

        </div>
    </section>
    <!-- end testimonial section -->


    <!-- contact section -->

    <section id="contact" class="contact_section layout_padding">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-5 col-lg-4 offset-md-1 offset-lg-2">
            <div class="form_container">
              <div class="heading_container">
                <h2>
                  Contact Us
                </h2>
              </div>
              @if (session('success'))
                <div class="alert alert-success">
                  {{ session('success') }}
                </div>
              @endif

              @if ($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                <div>
                  <input type="text" name="nama"
                         placeholder="Full Name"
                         value="{{ old('nama', auth()->user()->name) }}"
                         required />
                </div>

                <div>
                  <input type="text" name="phone"
                         placeholder="Phone Number"
                         value="{{ old('phone') }}" />
                </div>

                <div>
                  <input type="email" name="email"
                         placeholder="Email"
                         value="{{ old('email', auth()->user()->email) }}"
                         required />
                </div>

                <div>
                  <select name="kategori" class="form-control" required>
                    <option value="">Pilih Kategori Pesan</option>
                    <option value="Pertanyaan" {{ old('kategori') == 'Pertanyaan' ? 'selected' : '' }}>Pertanyaan</option>
                    <option value="Kritik" {{ old('kategori') == 'Kritik' ? 'selected' : '' }}>Kritik</option>
                    <option value="Saran" {{ old('kategori') == 'Saran' ? 'selected' : '' }}>Saran</option>
                    <option value="Keluhan" {{ old('kategori') == 'Keluhan' ? 'selected' : '' }}>Keluhan</option>
                  </select>
                </div>

                <div>
                  <textarea name="pesan" class="message-box"
                            placeholder="Write your message"
                            required>{{ old('pesan') }}</textarea>
                </div>

                <div class="d-flex">
                  <button type="submit">
                    SEND NOW
                  </button>
                </div>
              </form>
            </div>
          </div>
          <div class="col-md-6  px-0">
            <div class="map_container">
              <div class="map">
                <div id="googleMap"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- end contact section -->


    <!-- info section -->
    <section class="info_section layout_padding2">
      <div class="container">
        <div class="row info_form_social_row">
          <div class="col-md-8 col-lg-9">
            <div class="info_form">
              <form action="">
                <input type="email" placeholder="Enter your email">
                <button>
                  <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </button>
              </form>
            </div>
          </div>
          <div class="col-md-4 col-lg-3">

            <div class="social_box">
              <a href="">
                <i class="fa fa-facebook" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-twitter" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-linkedin" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="row info_main_row">
          <div class="col-md-6 col-lg-3">
            <div class="info_links">
              <h4>
                Menu
              </h4>
              <div class="info_links_menu">
                <a href="{{ url('/') }}">
                  Home
                </a>
                <a href="{{ url('/#about') }}">
                  About
                </a>
                <a href="{{ url('/#chocolate') }}">
                  Bread
                </a>
                <a href="{{ url('/#testimonial') }}">
                  Testimonial
                </a>
                <a href="{{ url('/#contact') }}">
                  Contact us
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="info_insta">
              <h4>
                Instagram
              </h4>
              <div class="insta_box">
                <div class="img-box">
                  <img src="{{ asset('guest/images/insta-img.png') }}" alt="">
                </div>
                <p>
                  long established fact that a reader
                </p>
              </div>
              <div class="insta_box">
                <div class="img-box">
                  <img src="{{ asset('guest/images/insta-img.png') }}" alt="">
                </div>
                <p>
                  long established fact that a reader
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="info_detail">
              <h4>
                Company
              </h4>
              <p class="mb-0">
                when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to
              </p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <h4>
              Contact Us
            </h4>
            <div class="info_contact">
              <a href="">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>
                  Location
                </span>
              </a>
              <a href="">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>
                  Call +01 1234567890
                </span>
              </a>
              <a href="">
                <i class="fa fa-envelope"></i>
                <span>
                  demo@gmail.com
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- end info_section -->

  </div>

  <!-- footer section -->
  <footer class="container-fluid footer_section">
    <div class="container">
      <div class="col-md-11 col-lg-8 mx-auto">
        <p>
          &copy; <span id="displayYear"></span> All Rights Reserved By
          Aroma Avvolgente ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â Project Akhir
        </p>
      </div>
    </div>
  </footer>
  <!-- footer section -->

  <!-- jQery -->
  <script  src="{{ asset('guest/js/jquery-3.4.1.min.js') }}"></script>
  <!-- bootstrap js -->
  <script  src="{{ asset('guest/js/bootstrap.js') }}"></script>
  <!-- slick slider -->
  <script  src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.9/slick.min.js"></script>
  <!-- custom js -->
  <script  src="{{ asset('guest/js/custom.js') }}"></script>
  <!-- Google Map -->
<!-- End Google Map -->


<script>
    function moveTestimonial(direction) {
        const track = document.getElementById('testimonialTrack');

        if (!track) return;

        const card = track.querySelector('.testimonial-card');
        if (!card) return;

        const distance = card.offsetWidth + 22;

        track.scrollBy({
            left: direction * distance,
            behavior: 'smooth'
        });
    }
</script>

</body>

</html>
















