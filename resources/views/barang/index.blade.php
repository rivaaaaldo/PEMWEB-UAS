
@extends('layouts.app')

@section('title', 'Data Barang')
@section('page-heading', 'Data Barang')

@push('styles')
<style>
    .barang-page {
        color: var(--text-main);
    }

    .barang-intro {
        color: var(--text-secondary);
        font-size: 12px;
    }

    /* STATISTIC CARDS */
    .dashboard-stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color) !important;
        border-radius: 13px;
        transition: transform .2s ease, border-color .2s ease;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-3px);
        border-color: rgba(177,138,96,.4) !important;
    }

    .stat-label {
        font-size: 10px;
        letter-spacing: 1px;
        color: var(--text-muted);
        font-weight: 700;
    }

    .stat-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 36px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.2;
    }

    .stat-description {
        font-size: 11px;
        color: var(--text-muted);
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 19px;
    }

    .stat-icon.bronze {
        background: rgba(177,138,96,.13);
        color: var(--bronze-light);
    }

    .stat-icon.green {
        background: rgba(131,168,121,.13);
        color: var(--success);
    }

    .stat-icon.gray {
        background: rgba(255,255,255,.07);
        color: var(--text-secondary);
    }

    /* TABLE CARD */
    .barang-table-card {
        overflow: hidden;
    }

    .barang-table-header {
        background: var(--bg-card);
        border-bottom: 1px solid var(--border-color);
        padding: 19px 20px;
    }

    .barang-table-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
    }

    .barang-table-subtitle {
        font-size: 11px;
        color: var(--text-muted);
    }

    .data-table {
        --bs-table-bg: transparent;
        --bs-table-color: var(--text-secondary);
        --bs-table-border-color: var(--border-color);
        --bs-table-hover-bg: rgba(255,255,255,.035);
        --bs-table-hover-color: var(--text-main);
    }

    .data-table thead th {
        background: #202426 !important;
        color: var(--text-muted) !important;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .8px;
        font-weight: 700;
        white-space: nowrap;
        padding: 15px 12px;
        border-bottom: 1px solid var(--border-color);
    }

    .data-table tbody td {
        font-size: 12px;
        padding: 14px 12px;
        color: var(--text-secondary);
    }

    .data-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .barang-code {
        color: var(--bronze-light);
        font-weight: 600;
        font-size: 11px;
    }

    .barang-name {
        color: var(--text-main);
        font-weight: 600;
    }

    .barang-category {
        color: var(--text-secondary);
    }

    .barang-search {
        min-width: 280px;
    }

    .barang-search .form-control {
        min-width: 0;
    }

    /* BADGES */
    .badge-condition {
        font-size: 10px;
        font-weight: 600;
        padding: 6px 9px;
        border-radius: 5px;
    }

    .condition-good {
        background: rgba(131,168,121,.15);
        color: #a4c49a;
    }

    .condition-light {
        background: rgba(208,170,112,.15);
        color: #e0bb83;
    }

    .condition-heavy {
        background: rgba(199,125,118,.15);
        color: #db9690;
    }

    .condition-other {
        background: rgba(255,255,255,.08);
        color: var(--text-secondary);
    }

    .status-active {
        background: rgba(131,168,121,.15);
        color: #a4c49a;
        font-size: 10px;
        padding: 6px 9px;
    }

    .status-inactive {
        background: rgba(255,255,255,.08);
        color: var(--text-secondary);
        font-size: 10px;
        padding: 6px 9px;
    }

    /* ACTION BUTTONS */
    .btn-action-edit {
        color: var(--bronze-light);
        border: 1px solid rgba(177,138,96,.4);
        background: rgba(177,138,96,.08);
    }

    .btn-action-edit:hover {
        background: var(--bronze);
        color: #171717;
    }

    .btn-action-delete {
        color: #db9690;
        border: 1px solid rgba(199,125,118,.35);
        background: rgba(199,125,118,.07);
    }

    .btn-action-delete:hover {
        background: #b96f69;
        color: white;
    }

    /* EMPTY STATE */
    .empty-state {
        padding: 55px 20px !important;
        text-align: center;
    }

    .empty-state i {
        font-size: 37px;
        color: var(--text-muted);
    }

    .empty-state p {
        color: var(--text-secondary);
        font-size: 12px;
    }

    /* PAGINATION */
    .barang-table-footer {
        background: var(--bg-card);
        border-top: 1px solid var(--border-color);
        padding: 15px 20px;
    }

    .barang-table-footer nav {
        margin: 0;
    }

    .barang-table-footer .pagination {
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .barang-search {
            min-width: 0;
            width: 100%;
        }

        .barang-table-header {
            padding: 16px;
        }

        .data-table tbody td {
            white-space: nowrap;
        }
    }

    @media (max-width: 576px) {
        .stat-value {
            font-size: 31px;
        }
    }
</style>
@endpush

@section('content')

<div class="barang-page">

    {{-- NOTIFICATION --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- PAGE INTRO --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">

        <div>
            <p class="barang-intro mb-0">
                Kelola seluruh data peralatan laboratorium.
            </p>
        </div>

        <a href="{{ route('barang.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Barang
        </a>

    </div>

    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center p-4">

                    <div>
                        <div class="stat-label">TOTAL BARANG</div>
                        <div class="stat-value mt-2">{{ $totalBarang }}</div>
                        <div class="stat-description mt-1">
                            Data peralatan terdaftar
                        </div>
                    </div>

                    <div class="stat-icon bronze">
                        <i class="bi bi-box-seam"></i>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center p-4">

                    <div>
                        <div class="stat-label">BARANG AKTIF</div>
                        <div class="stat-value mt-2" style="color: var(--success)">
                            {{ $barangAktif }}
                        </div>
                        <div class="stat-description mt-1">
                            Siap digunakan
                        </div>
                    </div>

                    <div class="stat-icon green">
                        <i class="bi bi-check-circle"></i>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center p-4">

                    <div>
                        <div class="stat-label">BARANG NONAKTIF</div>
                        <div class="stat-value mt-2">
                            {{ $barangNonaktif }}
                        </div>
                        <div class="stat-description mt-1">
                            Tidak tersedia untuk peminjaman
                        </div>
                    </div>

                    <div class="stat-icon gray">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- DATA TABLE --}}
    <div class="card barang-table-card">

        {{-- TABLE HEADER --}}
        <div class="barang-table-header">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div>
                    <div class="barang-table-title">Daftar Barang</div>
                    <div class="barang-table-subtitle mt-1">
                        Informasi seluruh peralatan laboratorium
                    </div>
                </div>

                <form action="{{ route('barang.index') }}" method="GET"
                      class="d-flex gap-2 barang-search">

                    <input
                        type="text"
                        name="q"
                        class="form-control form-control-sm"
                        placeholder="Cari nama atau kode aset..."
                        value="{{ request('q') }}"
                    >

                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search"></i>
                    </button>

                    @if(request('q'))
                        <a href="{{ route('barang.index') }}"
                           class="btn btn-sm btn-outline-secondary">
                            Reset
                        </a>
                    @endif

                </form>

            </div>

        </div>

        {{-- TABLE BODY --}}
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0 data-table">

                    <thead>
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Kode Aset</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($barangs as $index => $barang)

                            <tr>

                                <td class="ps-3">
                                    {{ $barangs->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="barang-code">
                                        {{ $barang->kode_aset }}
                                    </span>
                                </td>

                                <td>
                                    <div class="barang-name">
                                        {{ $barang->nama_barang }}
                                    </div>
                                </td>

                                <td>
                                    <span class="barang-category">
                                        {{ $barang->relasiKategori?->nama_kategori ?? '-' }}
                                    </span>
                                </td>

                                <td>

                                    @php
                                        $kondisiClass = match($barang->kondisi) {
                                            'baik' => 'condition-good',
                                            'rusak ringan' => 'condition-light',
                                            'rusak berat' => 'condition-heavy',
                                            default => 'condition-other',
                                        };
                                    @endphp

                                    <span class="badge badge-condition {{ $kondisiClass }}">
                                        {{ ucfirst($barang->kondisi) }}
                                    </span>

                                </td>

                                <td>

                                    @if($barang->status_aktif)
                                        <span class="badge status-active">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge status-inactive">
                                            Nonaktif
                                        </span>
                                    @endif

                                </td>

                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('barang.edit', $barang->id_barang) }}"
                                           class="btn btn-sm btn-action-edit"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('barang.destroy', $barang->id_barang) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-action-delete"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty-state">

                                    <i class="bi bi-inbox"></i>

                                    <p class="mt-3 mb-0">
                                        @if(request('q'))
                                            Barang yang dicari tidak ditemukan.
                                        @else
                                            Belum ada data barang.
                                        @endif
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- PAGINATION --}}
        @if($barangs->hasPages())
            <div class="barang-table-footer">
                {{ $barangs->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
