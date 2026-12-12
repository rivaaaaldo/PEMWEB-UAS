@extends('layouts.mahasiswa')

@section('title', 'Katalog Peralatan')

@section('content')

<style>
    .catalog-header {
        background: #17191b;
        border-bottom: 1px solid var(--border-color);
        padding: 65px 0 55px;
    }

    .catalog-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(40px, 5vw, 58px);
        color: var(--text-main);
    }

    .catalog-search {
        background: #1b1d1f;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        color: var(--text-main);
        padding: 13px 16px;
        font-size: 13px;
    }

    .catalog-search:focus,
    .catalog-filter:focus {
        background: #1b1d1f;
        color: var(--text-main);
        border-color: var(--bronze);
        box-shadow: 0 0 0 2px rgba(177,138,96,.12);
    }

    .catalog-search::placeholder {
        color: #88837c;
    }

    .catalog-filter {
        background: #1b1d1f;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        color: var(--text-main);
        padding: 13px 16px;
        font-size: 13px;
    }

    .catalog-filter option {
        background: #1b1d1f;
    }

    .catalog-section {
        padding: 55px 0 80px;
    }

    .catalog-count {
        color: var(--text-muted);
        font-size: 12px;
    }

    .catalog-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 5px;
        height: 100%;
        overflow: hidden;
        transition: .25s ease;
    }

    .catalog-card:hover {
        transform: translateY(-4px);
        border-color: var(--bronze);
    }

    .catalog-image {
        height: 210px;
        width: 100%;
        object-fit: cover;
        background: #25282a;
    }

    .catalog-placeholder {
        height: 210px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #25282a;
        color: var(--bronze);
        font-size: 42px;
    }

    .catalog-name {
        color: var(--text-main);
        font-size: 14px;
        font-weight: 600;
    }

    .catalog-meta {
        color: var(--text-muted);
        font-size: 11px;
    }

    .catalog-condition {
        color: var(--success);
        font-size: 11px;
    }

    .catalog-link {
        color: var(--bronze-light);
        font-size: 12px;
    }

    .catalog-link:hover {
        color: #fff;
    }

    .pagination {
        gap: 5px;
    }

    .pagination .page-link {
        background: #1b1d1f;
        border: 1px solid var(--border-color);
        color: var(--text-muted);
        border-radius: 3px !important;
        font-size: 12px;
    }

    .pagination .active .page-link {
        background: var(--bronze);
        border-color: var(--bronze);
        color: #171717;
    }

    .pagination .disabled .page-link {
        background: #151719;
        color: #666;
    }

    @media (max-width: 767px) {
        .catalog-header {
            padding: 45px 0 35px;
        }

        .catalog-image,
        .catalog-placeholder {
            height: 145px;
        }

        .catalog-section {
            padding-top: 35px;
        }
    }
</style>

<!-- HEADER -->
<section class="catalog-header">
    <div class="container">

        <div class="section-label mb-3">
            Laboratory Collection
        </div>

        <h1 class="catalog-title mb-3">
            Katalog Peralatan
        </h1>

        <p class="text-secondary mb-0" style="max-width: 560px;">
            Jelajahi berbagai peralatan laboratorium yang
            tersedia untuk mendukung kegiatan praktikum
            dan kebutuhan akademik.
        </p>

    </div>
</section>

<!-- CATALOG -->
<section class="catalog-section">
    <div class="container">

        <!-- SEARCH AND FILTER -->
        <form action="{{ route('mahasiswa.katalog') }}"
              method="GET"
              class="row g-3 mb-4">

            <div class="col-lg-6">
                <div class="position-relative">
                    <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3"
                       style="color: var(--bronze);"></i>

                    <input
                        type="text"
                        name="q"
                        class="form-control catalog-search ps-5"
                        placeholder="Cari nama barang atau kode aset..."
                        value="{{ request('q') }}"
                    >
                </div>
            </div>

            <div class="col-lg-3">
                <select name="kategori"
                        class="form-select catalog-filter">

                    <option value="">Semua Kategori</option>

                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id_kategori }}"
                            {{ request('kategori') == $kategori->id_kategori ? 'selected' : '' }}>

                            {{ $kategori->nama_kategori }}

                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-lg-3 d-flex gap-2">
                <button type="submit"
                        class="btn btn-bronze flex-grow-1">
                    Cari
                </button>

                <a href="{{ route('mahasiswa.katalog') }}"
                   class="btn btn-outline-bronze">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>

        </form>

        <!-- RESULT INFO -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div class="catalog-count">
                Menampilkan
                <strong class="text-light">{{ $barangs->total() }}</strong>
                peralatan
            </div>

            <div class="catalog-count">
                Halaman {{ $barangs->currentPage() }}
                dari {{ $barangs->lastPage() }}
            </div>

        </div>

        <!-- PRODUCT GRID -->
        <div class="row g-3">

            @forelse($barangs as $barang)

                <div class="col-6 col-lg-3">

                    <div class="catalog-card">

                        @if($barang->foto_barang)

                            <img
                                src="{{ asset('storage/' . $barang->foto_barang) }}"
                                alt="{{ $barang->nama_barang }}"
                                class="catalog-image"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div class="catalog-placeholder"
                                 style="display:none;">
                                <i class="bi bi-box-seam"></i>
                            </div>

                        @else

                            <div class="catalog-placeholder">
                                <i class="bi bi-box-seam"></i>
                            </div>

                        @endif

                        <div class="p-3">

                            <div class="catalog-meta mb-2">
                                {{ $barang->relasiKategori?->nama_kategori ?? 'Tanpa kategori' }}
                            </div>

                            <div class="catalog-name mb-2">
                                {{ $barang->nama_barang }}
                            </div>

                            <div class="catalog-meta mb-3">
                                Kode: {{ $barang->kode_aset }}
                            </div>

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="catalog-condition">
                                    <i class="bi bi-circle-fill me-1"
                                       style="font-size: 7px;"></i>
                                    {{ ucfirst($barang->kondisi) }}
                                </span>

                                <a href="{{ route('mahasiswa.detail', $barang->id_barang) }}"
                                   class="catalog-link">
                                    Detail
                                    <i class="bi bi-arrow-right ms-1"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="text-center py-5">

                        <i class="bi bi-search fs-1"
                           style="color: var(--bronze);"></i>

                        <h5 class="text-light mt-3">
                            Barang tidak ditemukan
                        </h5>

                        <p class="text-secondary small">
                            Coba gunakan kata kunci atau kategori lain.
                        </p>

                        <a href="{{ route('mahasiswa.katalog') }}"
                           class="btn btn-outline-bronze">
                            Reset Pencarian
                        </a>

                    </div>
                </div>

            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-center mt-5">
            {{ $barangs->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

@endsection
