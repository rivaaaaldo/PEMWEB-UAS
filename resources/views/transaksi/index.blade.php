
@extends('layouts.app')

@section('title', 'Data Transaksi')
@section('page-heading', 'Data Transaksi')

@push('styles')
<style>
    .transaksi-page {
        color: var(--text-main);
    }

    .transaksi-intro {
        color: var(--text-muted);
        font-size: 12px;
    }

    /* Statistik */
    .transaksi-stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        transition: transform .2s ease, border-color .2s ease;
    }

    .transaksi-stat-card:hover {
        transform: translateY(-3px);
        border-color: rgba(177,138,96,.35);
    }

    .transaksi-stat-label {
        color: var(--text-muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .transaksi-stat-value {
        color: var(--text-main);
        font-family: 'Cormorant Garamond', serif;
        font-size: 36px;
        font-weight: 700;
        line-height: 1.2;
    }

    .transaksi-stat-icon {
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

    /* Card tabel */
    .transaksi-table-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        overflow: hidden;
    }

    .transaksi-table-header {
        background: #202426;
        padding: 20px 22px;
        border-bottom: 1px solid var(--border-color);
    }

    .transaksi-table-title {
        color: var(--text-main);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .transaksi-table-subtitle {
        color: var(--text-muted);
        font-size: 10px;
    }

    /* Pencarian */
    .transaksi-search {
        min-width: 310px;
    }

    .transaksi-search .form-control {
        background: var(--bg-input);
        color: var(--text-main);
        border: 1px solid rgba(255,255,255,.12);
        font-size: 11px;
        min-height: 36px;
    }

    .transaksi-search .form-control::placeholder {
        color: var(--text-muted);
    }

    .transaksi-search .form-control:focus {
        border-color: var(--bronze);
        box-shadow: 0 0 0 .2rem rgba(177,138,96,.12);
    }

    /* Tabel */
    .transaksi-table {
        color: var(--text-secondary);
        margin-bottom: 0;
        white-space: nowrap;
    }

    .transaksi-table thead th {
        background: #202426;
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        padding: 15px 16px;
        border-bottom: 1px solid var(--border-color);
    }

    .transaksi-table tbody td {
        background: var(--bg-card);
        color: var(--text-secondary);
        font-size: 11px;
        padding: 15px 16px;
        border-bottom: 1px solid rgba(255,255,255,.055);
        vertical-align: middle;
    }

    .transaksi-table tbody tr:hover td {
        background: var(--bg-card-hover);
        color: var(--text-main);
    }

    .transaksi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .transaksi-name {
        color: var(--text-main);
        font-weight: 600;
        font-size: 11px;
    }

    .transaksi-secondary {
        color: var(--text-muted);
        font-size: 10px;
        margin-top: 3px;
    }

    .transaksi-date {
        color: var(--text-secondary);
        font-size: 10px;
    }

    .transaksi-number {
        color: var(--text-muted);
        font-size: 10px;
    }

    /* Badge status */
    .transaksi-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .2px;
        text-transform: capitalize;
    }

    .status-menunggu {
        color: #e5bd78;
        background: rgba(208,170,112,.13);
        border: 1px solid rgba(208,170,112,.25);
    }

    .status-disetujui {
        color: #88bfd0;
        background: rgba(106,167,190,.13);
        border: 1px solid rgba(106,167,190,.25);
    }

    .status-dipinjam {
        color: #a5a5df;
        background: rgba(130,130,195,.13);
        border: 1px solid rgba(130,130,195,.25);
    }

    .status-selesai {
        color: #a4c596;
        background: rgba(131,168,121,.13);
        border: 1px solid rgba(131,168,121,.25);
    }

    .status-ditolak {
        color: #dc9690;
        background: rgba(199,125,118,.13);
        border: 1px solid rgba(199,125,118,.25);
    }

    .status-dibatalkan {
        color: #aaaeb0;
        background: rgba(150,155,158,.12);
        border: 1px solid rgba(150,155,158,.2);
    }

    /* Tombol aksi */
    .transaksi-actions {
        min-width: 235px;
    }

    .btn-transaksi-edit {
        color: var(--bronze-light);
        border: 1px solid rgba(177,138,96,.35);
        background: rgba(177,138,96,.08);
    }

    .btn-transaksi-edit:hover {
        color: #171717;
        background: var(--bronze);
        border-color: var(--bronze);
    }

    .btn-transaksi-history {
        color: #88bfd0;
        border: 1px solid rgba(106,167,190,.3);
        background: rgba(106,167,190,.07);
    }

    .btn-transaksi-history:hover {
        color: #171717;
        background: #88bfd0;
        border-color: #88bfd0;
    }

    .btn-transaksi-save {
        color: #a4c596;
        border: 1px solid rgba(131,168,121,.3);
        background: rgba(131,168,121,.08);
    }

    .btn-transaksi-save:hover {
        color: #171717;
        background: #a4c596;
        border-color: #a4c596;
    }

    .transaksi-status-select {
        min-width: 125px;
        max-width: 145px;
        background-color: var(--bg-input);
        color: var(--text-secondary);
        border: 1px solid rgba(255,255,255,.13);
        font-size: 10px;
    }

    .transaksi-status-select:focus {
        background-color: var(--bg-input);
        color: var(--text-main);
        border-color: var(--bronze);
        box-shadow: 0 0 0 .15rem rgba(177,138,96,.12);
    }

    .transaksi-status-select option {
        background: #202426;
        color: var(--text-main);
    }

    .transaksi-final-status {
        color: var(--text-muted);
        font-size: 10px;
        font-style: italic;
    }

    /* Tombol tambah */
    .btn-transaksi-add {
        background: var(--bronze);
        color: #171717;
        border: 1px solid var(--bronze);
        font-size: 11px;
        font-weight: 600;
        padding: 9px 14px;
    }

    .btn-transaksi-add:hover {
        background: var(--bronze-light);
        color: #171717;
        border-color: var(--bronze-light);
    }

    /* Empty state */
    .transaksi-empty {
        padding: 55px 20px !important;
        text-align: center;
        color: var(--text-muted) !important;
    }

    .transaksi-empty i {
        font-size: 32px;
        color: var(--bronze);
        display: block;
        margin-bottom: 12px;
    }

    /* Pagination */
    .transaksi-table-footer {
        background: #202426;
        border-top: 1px solid var(--border-color);
        padding: 14px 20px;
    }

    .transaksi-page .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .transaksi-page .page-link {
        background: var(--bg-input);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        font-size: 11px;
    }

    .transaksi-page .page-item.active .page-link {
        background: var(--bronze);
        color: #171717;
        border-color: var(--bronze);
    }

    .transaksi-page .page-item.disabled .page-link {
        background: #191c1e;
        color: #555;
        border-color: var(--border-color);
    }

    /* Alert */
    .transaksi-alert {
        background: var(--bg-card);
        border-radius: 9px;
        font-size: 12px;
    }

    .transaksi-alert.alert-success {
        color: #a9c99e;
        border: 1px solid rgba(131,168,121,.3);
    }

    .transaksi-alert.alert-danger {
        color: #db9690;
        border: 1px solid rgba(199,125,118,.3);
    }

    .transaksi-page .btn-close {
        filter: invert(1);
    }

    @media (max-width: 768px) {
        .transaksi-search {
            min-width: 0;
            width: 100%;
        }

        .transaksi-table-header {
            padding: 17px;
        }

        .transaksi-actions {
            min-width: 220px;
        }
    }
</style>
@endpush

@section('content')

<div class="transaksi-page">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert transaksi-alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert transaksi-alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">

        <div>
            <p class="transaksi-intro mb-0">
                Kelola seluruh transaksi peminjaman peralatan laboratorium.
            </p>
        </div>

        <a href="{{ route('transaksi.create') }}" class="btn btn-transaksi-add">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Transaksi
        </a>

    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-5 col-lg-4">
            <div class="card transaksi-stat-card h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>
                            <div class="transaksi-stat-label">
                                TOTAL TRANSAKSI
                            </div>

                            <div class="transaksi-stat-value mt-2">
                                {{ $transaksis->total() }}
                            </div>

                            <div class="transaksi-intro mt-1">
                                Seluruh transaksi peminjaman
                            </div>
                        </div>

                        <div class="transaksi-stat-icon">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Transaksi --}}
    <div class="card transaksi-table-card">

        <div class="transaksi-table-header">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div>
                    <div class="transaksi-table-title">
                        <i class="bi bi-arrow-left-right me-2" style="color: var(--bronze-light)"></i>
                        Daftar Transaksi
                    </div>

                    <div class="transaksi-table-subtitle">
                        Informasi dan pengelolaan transaksi peminjaman
                    </div>
                </div>

                <form action="{{ route('transaksi.index') }}"
                      method="GET"
                      class="d-flex gap-2 transaksi-search">

                    <input
                        type="text"
                        name="q"
                        class="form-control form-control-sm"
                        placeholder="Cari peminjam, barang, status..."
                        value="{{ request('q') }}"
                        aria-label="Cari transaksi"
                    >

                    <button type="submit"
                            class="btn btn-sm btn-transaksi-add"
                            aria-label="Cari transaksi">
                        <i class="bi bi-search"></i>
                    </button>

                    @if(request('q'))
                        <a href="{{ route('transaksi.index') }}"
                           class="btn btn-sm btn-outline-secondary">
                            Reset
                        </a>
                    @endif

                </form>

            </div>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle transaksi-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Peminjam</th>
                            <th>Barang</th>
                            <th>Waktu Ambil</th>
                            <th>Waktu Kembali</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transaksis as $index => $transaksi)

                            @php
                                $statusClass = [
                                    'menunggu' => 'status-menunggu',
                                    'disetujui' => 'status-disetujui',
                                    'dipinjam' => 'status-dipinjam',
                                    'selesai' => 'status-selesai',
                                    'ditolak' => 'status-ditolak',
                                    'dibatalkan' => 'status-dibatalkan',
                                ][$transaksi->status] ?? 'status-dibatalkan';

                                $opsiStatus = [
                                    'menunggu' => ['disetujui', 'ditolak', 'dibatalkan'],
                                    'disetujui' => ['dipinjam', 'dibatalkan'],
                                    'dipinjam' => ['selesai'],
                                    'ditolak' => [],
                                    'dibatalkan' => [],
                                    'selesai' => [],
                                ][$transaksi->status] ?? [];
                            @endphp

                            <tr>

                                <td>
                                    <span class="transaksi-number">
                                        {{ $transaksis->firstItem() + $index }}
                                    </span>
                                </td>

                                <td>
                                    <div class="transaksi-name">
                                        {{ $transaksi->peminjam->nama ?? '-' }}
                                    </div>

                                    <div class="transaksi-secondary">
                                        NIM: {{ $transaksi->peminjam->nim ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="transaksi-name">
                                        {{ $transaksi->barang->nama_barang ?? '-' }}
                                    </div>

                                    <div class="transaksi-secondary">
                                        {{ $transaksi->barang->kode_aset ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="transaksi-date">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ $transaksi->waktu_ambil?->format('d/m/Y H:i') ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="transaksi-date">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        {{ $transaksi->waktu_kembali?->format('d/m/Y H:i') ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="transaksi-status {{ $statusClass }}">
                                        <i class="bi bi-circle-fill" style="font-size: 6px"></i>
                                        {{ ucfirst(str_replace('_', ' ', $transaksi->status)) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap transaksi-actions">

                                        {{-- Edit --}}
                                        @if(in_array($transaksi->status, ['menunggu', 'disetujui']))
                                            <a href="{{ route('transaksi.edit', $transaksi->id_transaksi) }}"
                                               class="btn btn-sm btn-transaksi-edit"
                                               title="Edit Transaksi">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        @endif

                                        {{-- Riwayat --}}
                                        <a href="{{ route('transaksi.riwayat', $transaksi->id_transaksi) }}"
                                           class="btn btn-sm btn-transaksi-history"
                                           title="Riwayat Status">
                                            <i class="bi bi-clock-history"></i>
                                        </a>

                                        {{-- Ubah Status --}}
                                        @if(count($opsiStatus) > 0)

                                            <form action="{{ route('transaksi.updateStatus', $transaksi->id_transaksi) }}"
                                                  method="POST"
                                                  class="d-flex gap-1"
                                                  onsubmit="return confirm('Yakin ingin mengubah status transaksi ini?')">

                                                @csrf
                                                @method('PATCH')

                                                <select name="status"
                                                        class="form-select form-select-sm transaksi-status-select"
                                                        required>

                                                    <option value="">Ubah Status</option>

                                                    @foreach($opsiStatus as $status)
                                                        <option value="{{ $status }}">
                                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                                        </option>
                                                    @endforeach

                                                </select>

                                                <button type="submit"
                                                        class="btn btn-sm btn-transaksi-save"
                                                        title="Simpan Status">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>

                                            </form>

                                        @else

                                            <span class="transaksi-final-status">
                                                Status akhir
                                            </span>

                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="transaksi-empty">
                                    <i class="bi bi-inbox"></i>

                                    <div class="fw-semibold">
                                        Data transaksi tidak ditemukan.
                                    </div>

                                    <small>
                                        Belum ada transaksi atau kata kunci tidak cocok.
                                    </small>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($transaksis->hasPages())
                <div class="transaksi-table-footer">
                    {{ $transaksis->links() }}
                </div>
            @endif

        </div>

    </div>

</div>

@endsection
