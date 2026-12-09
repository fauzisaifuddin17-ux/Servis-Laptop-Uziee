<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>@yield('title', 'ServisLaptop - Toko Sparepart & Servis')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('shop/assets/favicon.ico') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('shop/css/styles.css') }}" rel="stylesheet" />
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-laptop me-1"></i>ServisLaptop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog') ? 'active fw-bold' : '' }}" href="{{ route('katalog') }}">Katalog Produk</a>
                    </li>
                    @auth
                        @if(Auth::user()->role === 'customer')
                            <li class="nav-item"><a class="nav-link {{request()->routeIs('customer.servis.*') ? 'active fw-bold': ''}}" href="{{ route('customer.servis.index')}}">Servis Saya</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('customer.pesanan.index')}}">Riwayat Pesanan</a></li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a class="btn btn-dark btn-sm" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                        @else
                            <a class="btn btn-outline-dark btn-sm" href="{{route('customer.keranjang.index')}}">
                                <i class="bi-cart-fill me-1"></i>
                                Keranjang
                                <span class="badge bg-dark text-white ms-1 rounded-pill">{{ count(session('keranjang', [])) }}</span>
                            </a>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    {{ Auth::user()->name }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                                    <li><hr class="dropdown-divider" /></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">Logout</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    @else
                        <a class="btn btn-outline-dark btn-sm" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-dark btn-sm" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Isi Halaman -->
    <main class="flex-grow-1">
        @if(session('success'))
            <div class="container px-4 px-lg-5 mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="container px-4 px-lg-5 mt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-4 bg-dark mt-auto">
        <div class="container"><p class="m-0 text-center text-white">Copyright &copy; ServisLaptop {{ date('Y') }}</p></div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('shop/js/scripts.js') }}"></script>
</body>
</html>