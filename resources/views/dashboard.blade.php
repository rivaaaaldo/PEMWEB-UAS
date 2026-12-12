
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Admin')

@push('styles')
<style>
    .dashboard-page {
        color: var(--text-main);
    }

    .dashboard-intro {
        color: var(--text-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    /* Statistik */
    .dashboard-stat-card {
        height: 100%;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        transition: transform .2s ease, border-color .2s ease;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-3px);
        border-color: rgba(177,138,96,.35);
    }

    .dashboard-stat-card .card-body {
        padding: 21px;
    }

    .stat-label {
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        line-height: 1.5;
    }

    .stat-value {
        color: var(--text-main);
        font-family: 'Cormorant Garamond', serif;
        font-size: 37px;
        font-weight: 700;
        line-height: 1.15;
        margin-top: 9px;
    }

    .stat-description {
        color: var(--text-muted);
        font-size: 10px;
        margin-top: 5px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: rgba(177,138,96,.12);
        color: var(--bronze-light);
        font-size: 19px;
        flex-shrink: 0;
    }

    .stat-warning .stat-icon {
        color: #e5bd78;
        background: rgba(208,170,112,.12);
    }

    .stat-success .stat-icon {
        color: #a4c596;
        background: rgba(131,168,121,.12);
    }

    .stat-warning .stat-value {
        color: #e5bd78;
    }

    .stat-success .stat-value {
        color: #a4c596;
    }

    /* Tabel transaksi */
    .dashboard-table-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        overflow: hidden;
    }

    .dashboard-table-header {
        background: #202426;
        padding: 20px 22px;
        border-bottom: 1px solid var(--border-color);
    }

    .dashboard-table-title {
        color: var(--text-main);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .dashboard-table-subtitle {
        color: var(--text-muted);
        font-size: 10px;
    }

    .dashboard-table {
        color: var(--text-secondary);
        margin-bottom: 0;
    }

    .dashboard-table thead th {
        background: #202426;
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .7px;
        text-transform: uppercase;
        padding: 15px 16px;
        white-space: nowrap;
        border-bottom: 1px solid var(--border-color);
    }

    .dashboard-table tbody td {
        background: var(--bg-card);
        color: var(--text-secondary);
        font-size: 11px;
        padding: 15px 16px;
        border-bottom: 1px solid rgba(255,255,255,.055);
        vertical-align: middle;
        white-space: nowrap;
    }

    .dashboard-table tbody tr:hover td {
        background: var(--bg-card-hover);
        color: var(--text-main);
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dashboard-transaction-id {
        color: var(--bronze-light);
        font-weight: 700;
    }

    .dashboard-transaction-name {
        color: var(--text-main);
        font-size: 11px;
        font-weight: 600;
    }

    .dashboard-transaction-date {
        color: var(--text-secondary);
        font-size: 10px;
    }

    /* Badge status */
    .dashboard-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 700;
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

    /* Tombol */
    .btn-dashboard-view {
        color: var(--bronze-light);
        background: rgba(177,138,96,.08);
        border: 1px solid rgba(177,138,96,.3);
        border-radius: 7px;
        font-size: 10px;
        padding: 8px 12px;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-dashboard-view:hover {
        color: #171717;
        background: var(--bronze);
        border-color: var(--bronze);
    }

    /* Empty state */
    .dashboard-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: var(--text-muted) !important;
    }

    .dashboard-empty i {
        display: block;
        font-size: 30px;
        color: var(--bronze);
        margin-bottom: 10px;
    }

    @media (max-width: 576px) {
        .dashboard-stat-card .card-body {
            padding: 17px;
        }

        .stat-value {
            font-size: 32px;
        }

        .dashboard-table-header {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')

<div class="dashboard-page">

    {{-- Intro --}}
    <div class="mb-4">
        <p class="dashboard-intro mb-0">
            Ringkasan data dan aktivitas Sistem Informasi Peminjaman Peralatan Laboratorium.
        </p>
    </div>

    {{-- Kartu Statistik --}}
    <div class="row g-3 mb-4">

        {{-- Total Barang --}}
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card dashboard-stat-card">
                <div class="card-body d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="stat-label">Total Barang</div>
                        <div class="stat-value">{{ $totalBarang }}</div>
                        <div class="stat-description">Seluruh inventaris laboratorium</div>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Kategori --}}
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card dashboard-stat-card">
                <div class="card-body d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="stat-label">Total Kategori</div>
                        <div class="stat-value">{{ $totalKategori }}</div>
                        <div class="stat-description">Klasifikasi peralatan</div>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Peminjam --}}
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card dashboard-stat-card">
                <div class="card-body d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="stat-label">Total Peminjam</div>
                        <div class="stat-value">{{ $totalPeminjam }}</div>
                        <div class="stat-description">Data mahasiswa terdaftar</div>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Transaksi --}}
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card dashboard-stat-card">
                <div class="card-body d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="stat-label">Total Transaksi</div>
                        <div class="stat-value">{{ $totalTransaksi }}</div>
                        <div class="stat-description">Seluruh pengajuan peminjaman</div>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Menunggu --}}
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card dashboard-stat-card stat-warning">
                <div class="card-body d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="stat-label">Menunggu Persetujuan</div>
                        <div class="stat-value">{{ $transaksiMenunggu }}</div>
                        <div class="stat-description">Perlu ditinjau admin</div>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sedang Dipinjam --}}
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card dashboard-stat-card stat-success">
                <div class="card-body d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="stat-label">Sedang Dipinjam</div>
                        <div class="stat-value">{{ $transaksiDipinjam }}</div>
                        <div class="stat-description">Barang dalam masa peminjaman</div>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Transaksi Terbaru --}}
    <div class="card dashboard-table-card">

        <div class="dashboard-table-header">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div>
                    <div class="dashboard-table-title">
                        <i class="bi bi-clock-history me-2" style="color: var(--bronze-light)"></i>
                        5 Transaksi Terbaru
                    </div>

                    <div class="dashboard-table-subtitle">
                        Aktivitas peminjaman yang terakhir tercatat dalam sistem.
                    </div>
                </div>

                <a href="{{ route('transaksi.index') }}" class="btn-dashboard-view">
                    Lihat Semua
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle dashboard-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Peminjam</th>
                            <th>Nama Barang</th>
                            <th>Waktu Ambil</th>
                            <th>Waktu Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($transaksiTerbaru as $transaksi)

                            @php
                                $statusClass = [
                                    'menunggu' => 'status-menunggu',
                                    'disetujui' => 'status-disetujui',
                                    'dipinjam' => 'status-dipinjam',
                                    'selesai' => 'status-selesai',
                                    'ditolak' => 'status-ditolak',
                                    'dibatalkan' => 'status-dibatalkan',
                                ][$transaksi->status] ?? 'status-dibatalkan';
                            @endphp

                            <tr>

                                <td>
                                    <span class="dashboard-transaction-id">
                                        #{{ $transaksi->id_transaksi }}
                                    </span>
                                </td>

                                <td>
                                    <span class="dashboard-transaction-name">
                                        {{ $transaksi->peminjam->nama ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="dashboard-transaction-name">
                                        {{ $transaksi->barang->nama_barang ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="dashboard-transaction-date">
                                        {{ $transaksi->waktu_ambil?->format('d M Y, H:i') ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="dashboard-transaction-date">
                                        {{ $transaksi->waktu_kembali?->format('d M Y, H:i') ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="dashboard-status {{ $statusClass }}">
                                        <i class="bi bi-circle-fill" style="font-size: 6px"></i>
                                        {{ ucfirst(str_replace('_', ' ', $transaksi->status)) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="dashboard-empty">
                                    <i class="bi bi-inbox"></i>

                                    <div class="fw-semibold">
                                        Belum Ada Transaksi
                                    </div>

                                    <small>
                                        Belum ada aktivitas peminjaman yang tercatat.
                                    </small>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
