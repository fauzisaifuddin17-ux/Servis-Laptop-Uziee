<!DOCTYPE html>
<html lang="id" class="expanded">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin - Servis Laptop')</title>

    <script src="{{ asset('assets/js/vendors/color-modes.js') }}"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800&display=swap" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@6.2.7/dist/simplebar.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}" />
</head>

<body>
    <div>
        <!-- Sidebar (diambil & disesuaikan dari #miniSidebar Dasher) -->
        <div id="miniSidebar">
            <div class="brand-logo">
                <a class="d-none d-md-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('assets/images/brand/logo/logo-icon.svg') }}" alt="Logo" />
                    <span class="fw-bold fs-4 site-logo-text">ServisAdmin</span>
                </a>
            </div>
            <ul class="navbar-nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <span class="nav-icon"><i class="ti ti-smart-home fs-5"></i></span>
                        <span class="text">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <div class="nav-heading">Menu Utama</div>
                    <hr class="mx-5 nav-line mb-1" />
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}" href="{{route('admin.produk.index')}}">
                        <span class="nav-icon"><i class="ti ti-package fs-5"></i></span>
                        <span class="text">Produk</span>
                    </a>
                </li>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.servis.*') ? 'active' : '' }}" href="{{route('admin.servis.index')}}">
                        <span class="nav-icon"><i class="ti ti-tool fs-5"></i></span>
                        <span class="text">Servis Laptop</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.penjualan.*') ? 'active' : ''}}" href="{{route('admin.penjualan.index')}}">
                        <span class="nav-icon"><i class="ti ti-receipt fs-5"></i></span>
                        <span class="text">Penjualan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.kelola-admin.*') ? 'active': ''}} " href="{{route('admin.kelola-admin.index')}}">
                        <span class="nav-icon"><i class="ti ti-shield-lock fs-5"></i></span>
                        <span class="text">Kelola Admin</span>
                    </a>
                </li>

                <li class="nav-item mt-3">
                    <div class="nav-heading">Akun</div>
                    <hr class="mx-5 nav-line mb-1" />
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profile.edit') }}">
                        <span class="nav-icon"><i class="ti ti-user fs-5"></i></span>
                        <span class="text">Profil Saya</span>
                    </a>
                </li>
            </ul>
        </div>


        <div id="content" class="position-relative h-100">
            <!-- Topbar -->
            <div class="navbar-glass navbar navbar-expand-lg px-0 px-lg-4">
                <div class="container-fluid px-lg-0">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-none d-lg-block">
                            <a class="sidebar-toggle d-flex p-2" href="javascript:void(0)">
                                <i class="ti ti-menu-2 fs-4 text-secondary"></i>
                            </a>
                        </div>
                        <h5 class="mb-0 fw-semibold">@yield('page-title', 'Dashboard')</h5>
                    </div>

                    <ul class="list-unstyled d-flex align-items-center mb-0 gap-3">
                        <li>
                            <span class="badge bg-primary-subtle text-primary">{{ Auth::user()->name }} (Admin)</span>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="ti ti-logout me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>


            <div class="custom-container">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simplebar@6.2.7/dist/simplebar.min.js"></script>
    <script src="{{ asset('assets/js/theme.min.js') }}"></script>
</body>

</html>