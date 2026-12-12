
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Lab Inventory</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 265px;

            --bg-main: #111315;
            --bg-sidebar: #151719;
            --bg-card: #1b1e20;
            --bg-card-hover: #222629;
            --bg-input: #202426;

            --border-color: rgba(255,255,255,.08);

            --text-main: #f4f0e8;
            --text-secondary: #a6a19a;
            --text-muted: #777b7d;

            --bronze: #b18a60;
            --bronze-light: #d0aa80;

            --success: #83a879;
            --danger: #c77d76;
            --warning: #d0aa70;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg-main);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-sidebar);
            color: var(--text-main);
            padding: 27px 19px;
            z-index: 1050;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border-color);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 5px 9px 27px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 24px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            background: rgba(177,138,96,.14);
            border: 1px solid rgba(177,138,96,.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--bronze-light);
            font-size: 21px;
        }

        .brand h5 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.3px;
            color: var(--text-main);
        }

        .brand small {
            color: var(--text-muted);
            font-size: 10px;
            letter-spacing: .4px;
        }

        .menu-label {
            color: #777b7d;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin: 23px 0 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #aaa9a4;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: .2s ease;
        }

        .sidebar-link i {
            font-size: 17px;
            width: 19px;
            text-align: center;
        }

        .sidebar-link.active {
            background: rgba(177,138,96,.15);
            color: var(--bronze-light);
            border: 1px solid rgba(177,138,96,.16);
        }

        .sidebar-link:not(.disabled):not(.active):hover {
            background: rgba(255,255,255,.045);
            color: var(--text-main);
        }

        .sidebar-link.disabled {
            opacity: .45;
            cursor: default;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 18px 10px 0;
            color: #777b7d;
            font-size: 10px;
            line-height: 1.8;
            border-top: 1px solid var(--border-color);
        }

        .sidebar-footer span {
            color: var(--bronze);
            letter-spacing: .5px;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* TOPBAR */

        .topbar {
            min-height: 78px;
            background: rgba(21,23,25,.96);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 34px;
            gap: 15px;
        }

        .page-heading {
            font-family: 'Cormorant Garamond', serif;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: .2px;
            color: var(--text-main);
            margin: 0;
        }

        .page-subtitle {
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 2px;
            letter-spacing: .2px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .admin-avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: rgba(177,138,96,.14);
            border: 1px solid rgba(177,138,96,.3);
            color: var(--bronze-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .admin-name {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-main);
        }

        .admin-role {
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* PAGE CONTENT */

        .content-wrapper {
            padding: 32px 34px;
        }

        .content-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 29px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 5px;
        }

        .content-description {
            color: var(--text-secondary);
            font-size: 12px;
        }

        /* GENERAL CARDS */

        .card {
            background: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-color);
            border-radius: 13px;
            box-shadow: none;
        }

        .card-header {
            background: transparent;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
        }

        .card-body {
            color: var(--text-main);
        }

        /* TABLE */

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-secondary);
            --bs-table-border-color: var(--border-color);
            --bs-table-hover-bg: rgba(255,255,255,.035);
            --bs-table-hover-color: var(--text-main);
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            color: var(--text-muted);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            border-bottom-width: 1px;
            padding: 14px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            font-size: 12px;
            padding: 13px 12px;
        }

        /* FORM */

        .form-label {
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            background-color: var(--bg-input);
            color: var(--text-main);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 8px;
            font-size: 12px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--bg-input);
            color: var(--text-main);
            border-color: var(--bronze);
            box-shadow: 0 0 0 .2rem rgba(177,138,96,.12);
        }

        .form-control::placeholder {
            color: #777b7d;
        }

        .form-select option {
            background: var(--bg-card);
            color: var(--text-main);
        }

        /* BUTTONS */

        .btn {
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            padding: 9px 14px;
            transition: .2s ease;
        }

        .btn-primary {
            background: var(--bronze);
            border-color: var(--bronze);
            color: #171717;
        }

        .btn-primary:hover {
            background: var(--bronze-light);
            border-color: var(--bronze-light);
            color: #171717;
        }

        .btn-outline-primary {
            color: var(--bronze-light);
            border-color: var(--bronze);
        }

        .btn-outline-primary:hover {
            background: var(--bronze);
            border-color: var(--bronze);
            color: #171717;
        }

        /* ALERT */

        .alert {
            border-radius: 9px;
            font-size: 12px;
        }

        /* PAGINATION */

        .pagination {
            gap: 4px;
        }

        .page-link {
            background: var(--bg-card);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            border-radius: 6px !important;
            font-size: 11px;
        }

        .page-link:hover {
            background: var(--bg-card-hover);
            color: var(--bronze-light);
            border-color: var(--bronze);
        }

        .page-item.active .page-link {
            background: var(--bronze);
            border-color: var(--bronze);
            color: #171717;
        }

        .page-item.disabled .page-link {
            background: var(--bg-main);
            color: var(--text-muted);
        }

        /* MOBILE */

        .mobile-menu {
            display: none;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-main);
            border-radius: 8px;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.65);
                z-index: 1040;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                min-height: 70px;
                padding: 0 17px;
            }

            .mobile-menu {
                display: flex;
                flex-shrink: 0;
            }

            .page-heading {
                font-size: 21px;
            }

            .page-subtitle {
                font-size: 9px;
            }

            .content-wrapper {
                padding: 24px 16px;
            }

            .admin-info {
                display: none;
            }

            .content-title {
                font-size: 25px;
            }
        }

        @media (max-width: 420px) {
            .admin-profile {
                display: none;
            }

            .page-subtitle {
                max-width: 210px;
                line-height: 1.5;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div>
                <h5>LAB INVENTORY</h5>
                <small>Management System</small>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <div class="menu-label">MANAJEMEN DATA</div>

        <a href="{{ route('barang.index') }}"
           class="sidebar-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span>Data Barang</span>
        </a>

        <a href="{{ route('kategori.index') }}"
           class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            <span>Data Kategori</span>
        </a>

        <a href="{{ route('peminjam.index') }}"
           class="sidebar-link {{ request()->routeIs('peminjam.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Data Peminjam</span>
        </a>

        <a href="{{ route('transaksi.index') }}"
           class="sidebar-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i>
            <span>Data Transaksi</span>
        </a>

        <div class="sidebar-footer">
            Sistem Informasi Peminjaman Peralatan Laboratorium
            <br>
            <span>PEMWEB UAS &copy; 2026</span>
        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="mobile-menu" id="menuToggle" type="button"
                        aria-label="Buka menu navigasi">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h1 class="page-heading">@yield('page-heading', 'Dashboard')</h1>
                    <div class="page-subtitle">
                        Sistem Informasi Peminjaman Peralatan Laboratorium
                    </div>
                </div>

            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="admin-profile">
                    <div class="admin-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div class="admin-info">
                        <div class="admin-name">Administrator</div>
                        <div class="admin-role">Admin Sistem</div>
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}"
                    method="POST"
                    class="m-0"
                    onsubmit="return confirm('Apakah Anda yakin ingin logout dari panel admin?')">
                    @csrf

                    <button type="submit"
                            class="btn btn-outline-primary d-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <section class="content-wrapper">
            @yield('content')
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function closeSidebar() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        }

        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });

        sidebarOverlay.addEventListener('click', closeSidebar);

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
