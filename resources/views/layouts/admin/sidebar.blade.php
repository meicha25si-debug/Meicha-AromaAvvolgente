
<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-secondary navbar-dark">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary">
                <img src="{{ asset('guest/images/logo-bakery.webp') }}"
                     alt="Logo Aroma Avvolgente"
                     style="width: 42px; height: 42px; object-fit: contain;">
                Aroma Avvolgente
            </h3>
        </a>

        <div class="navbar-nav w-100">
            <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link">
                <i class="fa fa-tachometer-alt me-2"></i>Dashboard
            </a>

            <a href="{{ url('/pelanggan') }}" class="nav-item nav-link">
                <i class="fa fa-users me-2"></i>Pelanggan
            </a>

            <a href="{{ url('/produk-kue') }}" class="nav-item nav-link">
                <i class="fa fa-birthday-cake me-2"></i>Produk Kue
            </a>


            <a href="{{ route('admin.pesanan.index') }}" class="nav-item nav-link">
                <i class="fa fa-shopping-cart me-2"></i>Pesanan
            </a>

            <a href="{{ route('admin.pesan-masukan.index') }}" class="nav-item nav-link">
                <i class="fa fa-envelope me-2"></i>Pesan & Masukan
            </a>

            <a href="{{ route('admin.testimonials.index') }}" class="nav-item nav-link">
                <i class="fa fa-star me-2"></i>Testimonial
            </a>
            <a href="{{ url('/user') }}" class="nav-item nav-link">
                <i class="fa fa-user me-2"></i>User
            </a>
        </div>
    </nav>
</div>

