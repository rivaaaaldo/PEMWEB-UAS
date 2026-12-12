
@extends('layouts.app')

@section('title', 'Data Peminjam')
@section('page-heading', 'Data Peminjam')

@push('styles')
<style>
    .peminjam-page {
        color: var(--text-main);
    }

    .peminjam-intro {
        color: var(--text-muted);
        font-size: 12px;
    }

    .peminjam-stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        transition: transform .2s ease, border-color .2s ease;
    }

    .peminjam-stat-card:hover {
        transform: translateY(-3px);
        border-color: rgba(177,138,96,.35);
    }

    .peminjam-stat-label {
        color: var(--text-muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .peminjam-stat-value {
        color: var(--text-main);
        font-family: 'Cormorant Garamond', serif;
        font-size: 36px;
        font-weight: 700;
        line-height: 1.2;
    }

    .peminjam-stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: rgba(177,138,96,.12);
        color: var(--bronze-light);
        font-size: 19px;
    }

    .peminjam-table-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        overflow: hidden;
    }

    .peminjam-table-header {
        background: #202426;
        padding: 20px 22px;
        border-bottom: 1px solid var(--border-color);
    }

    .peminjam-table-title {
        color: var(--text-main);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .peminjam-table-subtitle {
        color: var(--text-muted);
        font-size: 10px;
    }

    .peminjam-search {
        min-width: 300px;
    }

    .peminjam-search .form-control {
        background: var(--bg-input);
        color: var(--text-main);
        border: 1px solid rgba(255,255,255,.12);
        font-size: 11px;
        min-height: 36px;
    }

    .peminjam-search .form-control::placeholder {
        color: var(--text-muted);
    }

    .peminjam-search .form-control:focus {
        border-color: var(--bronze);
        box-shadow: 0 0 0 .2rem rgba(177,138,96,.12);
    }

    .peminjam-table {
        color: var(--text-secondary);
        margin-bottom: 0;
        white-space: nowrap;
    }

    .peminjam-table thead th {
        background: #202426;
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        padding: 15px 17px;
        border-bottom: 1px solid var(--border-color);
    }

    .peminjam-table tbody td {
        background: var(--bg-card);
        color: var(--text-secondary);
        font-size: 11px;
        padding: 15px 17px;
        border-bottom: 1px solid rgba(255,255,255,.055);
        vertical-align: middle;
    }

    .peminjam-table tbody tr:hover td {
        background: var(--bg-card-hover);
        color: var(--text-main);
    }

    .peminjam-table tbody tr:last-child td {
        border-bottom: none;
    }

    .peminjam-name {
        color: var(--text-main);
        font-weight: 600;
    }

    .peminjam-nim {
        color: var(--bronze-light);
        font-weight: 600;
        letter-spacing: .3px;
    }

    .peminjam-number {
        color: var(--text-muted);
        font-size: 10px;
    }

    .btn-peminjam-add {
        background: var(--bronze);
        color: #171717;
        border: 1px solid var(--bronze);
        font-size: 11px;
        font-weight: 600;
        padding: 9px 14px;
    }

    .btn-peminjam-add:hover {
        background: var(--bronze-light);
        color: #171717;
        border-color: var(--bronze-light);
    }

    .btn-peminjam-edit {
        color: var(--bronze-light);
        border: 1px solid rgba(177,138,96,.35);
        background: rgba(177,138,96,.08);
    }

    .btn-peminjam-edit:hover {
        color: #171717;
        background: var(--bronze);
        border-color: var(--bronze);
    }

    .btn-peminjam-delete {
        color: #d58b84;
        border: 1px solid rgba(199,125,118,.3);
        background: rgba(199,125,118,.07);
    }

    .btn-peminjam-delete:hover {
        color: #fff;
        background: #a9534c;
        border-color: #a9534c;
    }

    .peminjam-empty {
        padding: 55px 20px !important;
        text-align: center;
        color: var(--text-muted) !important;
    }

    .peminjam-empty i {
        font-size: 32px;
        color: var(--bronze);
        display: block;
        margin-bottom: 12px;
    }

    .peminjam-table-footer {
        background: #202426;
        border-top: 1px solid var(--border-color);
        padding: 14px 20px;
    }

    .peminjam-table-footer nav p,
    .peminjam-table-footer nav span {
        color: var(--text-secondary);
    }

    .peminjam-page .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .peminjam-page .page-link {
        background: var(--bg-input);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        font-size: 11px;
    }

    .peminjam-page .page-item.active .page-link {
        background: var(--bronze);
        color: #171717;
        border-color: var(--bronze);
    }

    .peminjam-page .page-item.disabled .page-link {
        background: #191c1e;
        color: #555;
        border-color: var(--border-color);
    }

    .peminjam-alert {
        background: var(--bg-card);
        border-radius: 9px;
        font-size: 12px;
    }

    .peminjam-alert.alert-success {
        color: #a9c99e;
        border: 1px solid rgba(131,168,121,.3);
    }

    .peminjam-alert.alert-danger {
        color: #db9690;
        border: 1px solid rgba(199,125,118,.3);
    }

    .peminjam-page .btn-close {
        filter: invert(1);
    }

    @media (max-width: 768px) {
        .peminjam-search {
            min-width: 0;
            width: 100%;
        }

        .peminjam-table-header {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')

<div class="peminjam-page">

    @if(session('success'))
        <div class="alert peminjam-alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert peminjam-alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">

        <div>
            <p class="peminjam-intro mb-0">
                Kelola seluruh data mahasiswa yang terdaftar sebagai peminjam peralatan laboratorium.
            </p>
        </div>

        <a href="{{ route('peminjam.create') }}" class="btn btn-peminjam-add">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Peminjam
        </a>

    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-5 col-lg-4">
            <div class="card peminjam-stat-card h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>
                            <div class="peminjam-stat-label">
                                TOTAL PEMINJAM
                            </div>

                            <div class="peminjam-stat-value mt-2">
                                {{ $peminjams->total() }}
                            </div>

                            <div class="peminjam-intro mt-1">
                                Seluruh mahasiswa terdaftar
                            </div>
                        </div>

                        <div class="peminjam-stat-icon">
                            <i class="bi bi-people"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Data --}}
    <div class="card peminjam-table-card">

        <div class="peminjam-table-header">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div>
                    <div class="peminjam-table-title">
                        <i class="bi bi-people me-2" style="color: var(--bronze-light)"></i>
                        Daftar Peminjam
                    </div>

                    <div class="peminjam-table-subtitle">
                        Informasi mahasiswa yang terdaftar sebagai peminjam
                    </div>
                </div>

                <form action="{{ route('peminjam.index') }}"
                      method="GET"
                      class="d-flex gap-2 peminjam-search">

                    <input
                        type="text"
                        name="q"
                        class="form-control form-control-sm"
                        placeholder="Cari nama, NIM, jurusan..."
                        value="{{ request('q') }}"
                        aria-label="Cari data peminjam"
                    >

                    <button type="submit"
                            class="btn btn-sm btn-peminjam-add"
                            aria-label="Cari peminjam">
                        <i class="bi bi-search"></i>
                    </button>

                    @if(request('q'))
                        <a href="{{ route('peminjam.index') }}"
                           class="btn btn-sm btn-outline-secondary">
                            Reset
                        </a>
                    @endif

                </form>

            </div>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle peminjam-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Peminjam</th>
                            <th>NIM</th>
                            <th>Jurusan</th>
                            <th>No. HP</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($peminjams as $index => $peminjam)

                            <tr>

                                <td>
                                    <span class="peminjam-number">
                                        {{ $peminjams->firstItem() + $index }}
                                    </span>
                                </td>

                                <td>
                                    <span class="peminjam-name">
                                        {{ $peminjam->nama }}
                                    </span>
                                </td>

                                <td>
                                    <span class="peminjam-nim">
                                        {{ $peminjam->nim }}
                                    </span>
                                </td>

                                <td>{{ $peminjam->jurusan }}</td>

                                <td>{{ $peminjam->no_hp }}</td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('peminjam.edit', $peminjam->id_peminjam) }}"
                                           class="btn btn-sm btn-peminjam-edit"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('peminjam.destroy', $peminjam->id_peminjam) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data peminjam ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-peminjam-delete"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="peminjam-empty">
                                    <i class="bi bi-inbox"></i>
                                    <div class="fw-semibold">
                                        Data peminjam tidak ditemukan.
                                    </div>
                                    <small>
                                        @if(request('q'))
                                            Coba gunakan kata kunci pencarian lain.
                                        @else
                                            Belum ada data mahasiswa yang terdaftar.
                                        @endif
                                    </small>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($peminjams->hasPages())
                <div class="peminjam-table-footer">
                    {{ $peminjams->links() }}
                </div>
            @endif

        </div>

    </div>

</div>

@endsection
