
@extends('layouts.mahasiswa')

@section('title', 'Beranda')

@section('content')

<style>
    .hero-section {
        background:
            linear-gradient(90deg, rgba(13,15,16,.98) 0%,
            rgba(13,15,16,.88) 45%, rgba(13,15,16,.15) 100%),
            url('https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1800&q=85');
        background-size: cover;
        background-position: center;
        min-height: 470px;
        display: flex;
        align-items: center;
        border-bottom: 1px solid var(--border-color);
    }

    .hero-content {
        max-width: 620px;
        padding-top: 65px;
        padding-bottom: 65px;
    }

    .hero-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(48px, 6vw, 76px);
        line-height: .98;
        font-weight: 500;
        color: var(--text-main);
    }

    .hero-title span {
        color: var(--bronze-light);
    }

    .hero-description {
        color: #c1bcb4;
        font-size: 14px;
        line-height: 1.9;
        max-width: 490px;
    }

    .stats-section {
        background: #151719;
        border-bottom: 1px solid var(--border-color);
    }

    .stat-item {
        padding: 28px 20px;
        border-right: 1px solid var(--border-color);
    }

    .stat-item:last-child {
        border-right: none;
    }

    .stat-number {
        color: var(--text-main);
        font-family: 'Cormorant Garamond', serif;
        font-size: 36px;
        font-weight: 600;
    }

    .stat-label {
        color: var(--text-muted);
        font-size: 12px;
    }

    .equipment-section {
        padding: 80px 0;
    }

    .equipment-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 5px;
        overflow: hidden;
        height: 100%;
        transition: border-color .25s, transform .25s;
    }

    .equipment-card:hover {
        border-color: var(--bronze);
        transform: translateY(-4px);
    }

    .equipment-image {
        height: 190px;
        width: 100%;
        object-fit: cover;
        background: #292b2d;
    }

    .equipment-placeholder {
        height: 190px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #25282a;
        color: var(--bronze);
        font-size: 45px;
    }

    .equipment-name {
        color: var(--text-main);
        font-size: 14px;
        font-weight: 600;
    }

    .equipment-category {
        color: var(--text-muted);
        font-size: 12px;
    }

    .equipment-condition {
        color: var(--success);
        font-size: 11px;
    }

    .process-section {
        background: #17191b;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
        padding: 75px 0;
    }

    .process-number {
        width: 43px;
        height: 43px;
        background: var(--bronze);
        color: #171717;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .process-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 23px;
        color: var(--text-main);
    }

    .process-description {
        color: var(--text-muted);
        font-size: 12px;
        line-height: 1.8;
    }

    @media (max-width: 767px) {
        .hero-section {
            min-height: 430px;
            background-position: 65% center;
        }

        .hero-content {
            padding-top: 55px;
            padding-bottom: 55px;
        }

        .stat-item {
            border-right: none;
            border-bottom: 1px solid var(--border-color);
            padding: 18px 10px;
        }

        .stat-item:last-child {
            border-bottom: none;
        }

        .equipment-section {
            padding: 55px 0;
        }

        .equipment-image,
        .equipment-placeholder {
            height: 145px;
        }
    }
</style>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">

            <div class="section-label mb-4">
                Laboratory Equipment Lending
            </div>

            <h1 class="hero-title mb-4">
                Explore. Borrow.
                <span>Innovate.</span>
            </h1>

            <p class="hero-description mb-4">
                Akses peralatan laboratorium untuk mendukung
                kegiatan akademik, praktikum, dan penelitian.
                Temukan peralatan yang kamu butuhkan dengan mudah.
            </p>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <a href="{{ route('mahasiswa.katalog') }}"
                   class="btn btn-bronze">
                    Jelajahi Katalog
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

                <a href="#cara-peminjaman"
                   class="footer-link">
                    Pelajari Lebih Lanjut
                    <i class="bi bi-arrow-down ms-1"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="stats-section">
    <div class="container">
        <div class="row">

            <div class="col-md-4 stat-item">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="bi bi-box-seam fs-2"
                       style="color: var(--bronze);"></i>

                    <div>
                        <div class="stat-number">
                            {{ str_pad($totalBarang, 2, '0', STR_PAD_LEFT) }}
                        </div>
                        <div class="stat-label">Peralatan Aktif</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 stat-item">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="bi bi-grid fs-2"
                       style="color: var(--bronze);"></i>

                    <div>
                        <div class="stat-number">
                            {{ str_pad($totalKategori, 2, '0', STR_PAD_LEFT) }}
                        </div>
                        <div class="stat-label">Kategori Barang</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 stat-item">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="bi bi-clock-history fs-2"
                       style="color: var(--bronze);"></i>

                    <div>
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Akses Katalog</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- KATALOG PILIHAN -->
<section class="equipment-section">
    <div class="container">

        <div class="row align-items-end mb-4 gy-3">

            <div class="col-lg-4">
                <div class="section-label mb-2">
                    Featured Equipment
                </div>

                <h2 class="section-title mb-2">
                    Koleksi Unggulan
                </h2>

                <p class="text-secondary small mb-0">
                    Temukan peralatan laboratorium untuk
                    mendukung kegiatan akademikmu.
                </p>
            </div>

            <div class="col-lg-8 text-lg-end">
                <a href="{{ route('mahasiswa.katalog') }}"
                   class="btn btn-outline-bronze">
                    Lihat Semua
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

        </div>

        <div class="row g-3">

            @forelse($barangTerbaru as $barang)

                <div class="col-6 col-lg-3">

                    <div class="equipment-card">

                        @if($barang->foto_barang)
                            <img
                                src="{{ asset('storage/' . $barang->foto_barang) }}"
                                alt="{{ $barang->nama_barang }}"
                                class="equipment-image"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div class="equipment-placeholder"
                                 style="display:none;">
                                <i class="bi bi-box-seam"></i>
                            </div>
                        @else
                            <div class="equipment-placeholder">
                                <i class="bi bi-box-seam"></i>
                            </div>
                        @endif

                        <div class="p-3">

                            <div class="equipment-name mb-1">
                                {{ $barang->nama_barang }}
                            </div>

                            <div class="equipment-category mb-3">
                                {{ $barang->relasiKategori?->nama_kategori ?? 'Tanpa kategori' }}
                            </div>

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="equipment-condition">
                                    <i class="bi bi-circle-fill me-1"
                                       style="font-size: 7px;"></i>
                                    {{ ucfirst($barang->kondisi) }}
                                </span>

                                <a href="{{ route('mahasiswa.detail', $barang->id_barang) }}"
                                   class="footer-link">
                                    <i class="bi bi-arrow-right-circle fs-5"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1"
                           style="color: var(--bronze);"></i>

                        <p class="text-secondary mt-3 mb-0">
                            Belum ada peralatan yang tersedia.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

    </div>
</section>

<!-- CARA PEMINJAMAN -->
<section class="process-section" id="cara-peminjaman">
    <div class="container">

        <div class="row align-items-start gy-4">

            <div class="col-lg-4">
                <div class="section-label mb-3">
                    Borrowing Process
                </div>

                <h2 class="section-title">
                    Proses Peminjaman yang Mudah
                </h2>

                <p class="text-secondary small mt-3">
                    Ikuti tiga langkah sederhana untuk
                    mengajukan peminjaman peralatan laboratorium.
                </p>
            </div>

            <div class="col-lg-8">
                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="process-number">01</div>

                        <h3 class="process-title">
                            Cari Peralatan
                        </h3>

                        <p class="process-description">
                            Temukan peralatan laboratorium
                            sesuai kebutuhanmu.
                        </p>
                    </div>

                    <div class="col-md-4">
                        <div class="process-number">02</div>

                        <h3 class="process-title">
                            Ajukan Peminjaman
                        </h3>

                        <p class="process-description">
                            Isi formulir peminjaman dengan
                            tanggal dan waktu yang diinginkan.
                        </p>
                    </div>

                    <div class="col-md-4">
                        <div class="process-number">03</div>

                        <h3 class="process-title">
                            Tunggu Persetujuan
                        </h3>

                        <p class="process-description">
                            Tim laboratorium akan memeriksa
                            pengajuan peminjamanmu.
                        </p>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

@endsection
