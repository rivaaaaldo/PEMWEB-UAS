
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Portal Mahasiswa') | Lab Inventory</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-main: #111315;
            --bg-card: #1b1d1f;
            --bg-soft: #222426;
            --text-main: #f4f0e8;
            --text-muted: #a6a19a;
            --bronze: #b18a60;
            --bronze-light: #d0aa80;
            --border-color: rgba(177, 138, 96, 0.25);
            --success: #83a879;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg-main);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .luxury-navbar {
            min-height: 76px;
            background: rgba(17, 19, 21, 0.97);
            border-bottom: 1px solid var(--border-color);
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border: 1px solid var(--bronze);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--bronze-light);
            font-size: 22px;
            flex-shrink: 0;
        }

        .brand-name {
            color: var(--text-main);
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            line-height: 1;
        }

        .brand-subtitle {
            color: var(--bronze);
            font-size: 9px;
            letter-spacing: 3px;
            margin-top: 5px;
        }

        .luxury-navbar .nav-link {
            color: var(--text-muted);
            font-size: 13px;
            padding: 27px 17px !important;
            transition: color 0.2s;
        }

        .luxury-navbar .nav-link:hover,
        .luxury-navbar .nav-link.active {
            color: var(--bronze-light);
        }

        .luxury-navbar .nav-link.active {
            border-bottom: 2px solid var(--bronze);
        }

        /* BUTTONS */

        .btn-bronze {
            background: var(--bronze);
            color: #171717;
            border: 1px solid var(--bronze);
            border-radius: 30px;
            padding: 11px 24px;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.2s;
        }

        .btn-bronze:hover {
            background: var(--bronze-light);
            border-color: var(--bronze-light);
            color: #171717;
        }

        .btn-outline-bronze {
            color: var(--bronze-light);
            border: 1px solid var(--bronze);
            border-radius: 30px;
            padding: 10px 18px;
            font-size: 12px;
            transition: all 0.2s;
        }

        .btn-outline-bronze:hover,
        .btn-outline-bronze:focus {
            background: var(--bronze);
            color: #171717;
            border-color: var(--bronze);
        }

        /* ACCOUNT DROPDOWN */

        .account-dropdown .dropdown-menu {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 8px;
            min-width: 220px;
            margin-top: 12px !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        }

        .account-dropdown .dropdown-item {
            color: var(--text-muted);
            font-size: 12px;
            padding: 11px 12px;
            border-radius: 7px;
            transition: all 0.2s;
        }

        .account-dropdown .dropdown-item:hover,
        .account-dropdown .dropdown-item:focus {
            background: rgba(177, 138, 96, 0.13);
            color: var(--bronze-light);
        }

        .account-dropdown .dropdown-divider {
            border-color: var(--border-color);
        }

        .account-dropdown .dropdown-toggle::after {
            margin-left: 8px;
        }

        .account-dropdown form {
            margin: 0;
        }

        .account-dropdown .dropdown-item button {
            color: inherit;
            background: transparent;
            border: 0;
            padding: 0;
            width: 100%;
            text-align: left;
            font: inherit;
        }

        .account-dropdown .dropdown-item button:hover {
            color: var(--bronze-light);
        }

        /* GENERAL */

        .section-label {
            color: var(--bronze-light);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .section-title {
            color: var(--text-main);
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(30px, 4vw, 42px);
            font-weight: 500;
        }

        .main-content {
            min-height: 70vh;
        }

        /* FOOTER */

        .luxury-footer {
            background: #0d0f10;
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
        }

        .footer-brand {
            color: var(--text-main);
            font-family: 'Cormorant Garamond', serif;
            font-size: 23px;
            font-weight: 700;
        }

        .footer-link {
            color: var(--text-muted);
            font-size: 12px;
            transition: color 0.2s;
        }

        .footer-link:hover {
            color: var(--bronze-light);
        }

        .footer-bottom {
            border-top: 1px solid var(--border-color);
            font-size: 11px;
        }

        .footer-admin-link {
            color: #777b7d;
            font-size: 10px;
            transition: color 0.2s;
        }

        .footer-admin-link:hover {
            color: var(--bronze-light);
        }

        /* MOBILE */

        .navbar-toggler {
            border-color: var(--border-color);
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        @media (max-width: 991px) {
            .luxury-navbar .nav-link {
                padding: 12px 0 !important;
                border-bottom: none !important;
            }

            .luxury-navbar .navbar-collapse {
                padding: 15px 0;
            }

            .luxury-navbar .navbar-nav {
                margin-bottom: 15px;
            }

            .account-dropdown .dropdown-menu {
                margin-top: 8px !important;
            }

            .luxury-navbar .nav-link.active {
                border-bottom: none;
                color: var(--bronze-light);
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg luxury-navbar sticky-top">
        <div class="container">

            <!-- BRAND -->
            <a href="{{ route('mahasiswa.beranda') }}"
               class="navbar-brand d-flex align-items-center gap-3">

                <span class="brand-mark">
                    <i class="bi bi-asterisk"></i>
                </span>

                <span>
                    <span class="brand-name d-block">LAB INVENTORY</span>
                    <span class="brand-subtitle d-block">UNIVERSITY</span>
                </span>

            </a>

            <!-- MOBILE TOGGLER -->
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMahasiswa"
                    aria-controls="navbarMahasiswa"
                    aria-expanded="false"
                    aria-label="Buka navigasi">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMahasiswa">

                <!-- NAVIGATION LINKS -->
                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a href="{{ route('mahasiswa.beranda') }}"
                           class="nav-link {{ request()->routeIs('mahasiswa.beranda') ? 'active' : '' }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('mahasiswa.katalog') }}"
                           class="nav-link {{ request()->routeIs('mahasiswa.katalog') || request()->routeIs('mahasiswa.detail') ? 'active' : '' }}">
                            Katalog Barang
                        </a>
                    </li>

                </ul>

                <!-- ACCOUNT / LOGIN -->
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">

                    @auth

                        <div class="dropdown account-dropdown">

                            <button class="btn btn-outline-bronze dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">

                                <i class="bi bi-person-circle me-2"></i>
                                {{ auth()->user()->name }}

                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('mahasiswa.riwayat') }}">

                                        <i class="bi bi-clock-history me-2"></i>
                                        Riwayat Peminjaman

                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form action="{{ route('mahasiswa.logout') }}"
                                          method="POST">
                                        @csrf

                                        <button type="submit"
                                                class="dropdown-item">

                                            <i class="bi bi-box-arrow-right me-2"></i>
                                            Logout

                                        </button>
                                    </form>
                                </li>

                            </ul>

                        </div>

                    @else

                        <a href="{{ route('auth.google') }}"
                           class="btn btn-bronze">

                            <i class="bi bi-google me-2"></i>
                            Login dengan Google

                        </a>

                    @endauth

                </div>

            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="luxury-footer mt-5">

        <div class="container py-5">

            <div class="row align-items-center gy-4">

                <!-- BRAND -->
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-3">

                        <span class="brand-mark">
                            <i class="bi bi-asterisk"></i>
                        </span>

                        <div>
                            <div class="footer-brand">LAB INVENTORY</div>
                            <small class="text-secondary">
                                University Laboratory Portal
                            </small>
                        </div>

                    </div>
                </div>

                <!-- DESCRIPTION -->
                <div class="col-lg-4">
                    <p class="small mb-0">
                        Mendukung kegiatan pendidikan dan penelitian
                        melalui akses peralatan laboratorium yang mudah.
                    </p>
                </div>

                <!-- FOOTER LINKS -->
                <div class="col-lg-4">
                    <div class="d-flex flex-wrap gap-4 justify-content-lg-end">

                        <a href="{{ route('mahasiswa.beranda') }}"
                           class="footer-link">
                            Beranda
                        </a>

                        <a href="{{ route('mahasiswa.katalog') }}"
                           class="footer-link">
                            Katalog
                        </a>

                        <a href="{{ route('mahasiswa.katalog') }}"
                           class="footer-link">
                            Jelajahi Barang
                        </a>

                    </div>
                </div>

            </div>

        </div>

        <!-- FOOTER BOTTOM -->
        <div class="footer-bottom py-3">
            <div class="container d-flex flex-column flex-md-row
                        justify-content-between align-items-md-center gap-2">

                <span>
                    &copy; {{ date('Y') }} Lab Inventory. All rights reserved.
                </span>

                <div class="d-flex align-items-center gap-3 flex-wrap">

                    <span>
                        Sistem Informasi Peminjaman Peralatan Laboratorium
                    </span>

                    <a href="{{ route('admin.login') }}"
                       class="footer-admin-link">

                        <i class="bi bi-shield-lock me-1"></i>
                        Administrator Access

                    </a>

                </div>

            </div>
        </div>

    </footer>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
