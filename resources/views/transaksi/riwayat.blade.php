
@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-heading', 'Riwayat Status Transaksi')

@push('styles')
<style>
    .riwayat-page {
        color: var(--text-main);
    }

    .riwayat-intro {
        color: var(--text-muted);
        font-size: 11px;
    }

    .riwayat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        overflow: hidden;
    }

    .riwayat-card-header {
        background: #202426;
        padding: 20px 23px;
        border-bottom: 1px solid var(--border-color);
    }

    .riwayat-card-title {
        color: var(--text-main);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .riwayat-card-description {
        color: var(--text-muted);
        font-size: 10px;
    }

    .riwayat-back {
        color: var(--bronze-light);
        border: 1px solid rgba(177,138,96,.35);
        background: rgba(177,138,96,.08);
        font-size: 10px;
        padding: 8px 13px;
        border-radius: 7px;
        text-decoration: none;
        white-space: nowrap;
    }

    .riwayat-back:hover {
        color: #171717;
        background: var(--bronze);
        border-color: var(--bronze);
    }

    /* Detail transaksi */
    .riwayat-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .riwayat-detail-item {
        padding: 14px 16px;
        background: #202426;
        border: 1px solid var(--border-color);
        border-radius: 9px;
    }

    .riwayat-detail-label {
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .7px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .riwayat-detail-value {
        color: var(--text-main);
        font-size: 12px;
        font-weight: 600;
    }

    .riwayat-detail-icon {
        color: var(--bronze-light);
        margin-right: 6px;
    }

    .riwayat-id {
        color: var(--bronze-light);
        font-family: 'Cormorant Garamond', serif;
        font-size: 25px;
        font-weight: 700;
    }

    /* Tabel */
    .riwayat-table {
        color: var(--text-secondary);
        margin-bottom: 0;
    }

    .riwayat-table thead th {
        background: #202426;
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .7px;
        text-transform: uppercase;
        padding: 15px 17px;
        white-space: nowrap;
        border-bottom: 1px solid var(--border-color);
    }

    .riwayat-table tbody td {
        background: var(--bg-card);
        color: var(--text-secondary);
        font-size: 11px;
        padding: 16px 17px;
        border-bottom: 1px solid rgba(255,255,255,.055);
        vertical-align: middle;
    }

    .riwayat-table tbody tr:hover td {
        background: var(--bg-card-hover);
        color: var(--text-main);
    }

    .riwayat-table tbody tr:last-child td {
        border-bottom: none;
    }

    .riwayat-number {
        color: var(--text-muted);
        font-size: 10px;
    }

    .riwayat-actor {
        color: var(--text-main);
        font-weight: 600;
    }

    .riwayat-time {
        color: var(--text-secondary);
        font-size: 10px;
        white-space: nowrap;
    }

    /* Status */
    .riwayat-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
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

    .riwayat-created {
        color: var(--text-muted);
        font-size: 10px;
        font-style: italic;
    }

    /* Empty state */
    .riwayat-empty {
        padding: 55px 20px !important;
        text-align: center;
        color: var(--text-muted) !important;
    }

    .riwayat-empty i {
        display: block;
        font-size: 34px;
        color: var(--bronze);
        margin-bottom: 12px;
    }

    @media (max-width: 576px) {
        .riwayat-detail-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .riwayat-card-header {
            padding: 17px;
        }

        .riwayat-card-body {
            padding: 17px !important;
        }
    }
</style>
@endpush

@section('content')

<div class="riwayat-page">

    {{-- Navigasi --}}
    <div class="mb-3">
        <a href="{{ route('transaksi.index') }}"
           class="text-decoration-none"
           style="color: var(--bronze-light); font-size: 11px;">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Transaksi
        </a>
    </div>

    {{-- Detail Transaksi --}}
    <div class="card riwayat-card mb-4">

        <div class="riwayat-card-header">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div>
                    <div class="riwayat-card-title">
                        <i class="bi bi-receipt me-2" style="color: var(--bronze-light)"></i>
                        Detail Transaksi
                    </div>

                    <div class="riwayat-card-description">
                        Informasi transaksi peminjaman barang.
                    </div>
                </div>

                <div class="riwayat-id">
                    #{{ $transaksi->id_transaksi }}
                </div>

            </div>
        </div>

        <div class="card-body riwayat-card-body p-4">

            <div class="riwayat-detail-grid">

                <div class="riwayat-detail-item">
                    <div class="riwayat-detail-label">
                        <i class="bi bi-person riwayat-detail-icon"></i>
                        Nama Peminjam
                    </div>

                    <div class="riwayat-detail-value">
                        {{ $transaksi->peminjam->nama ?? '-' }}
                    </div>
                </div>

                <div class="riwayat-detail-item">
                    <div class="riwayat-detail-label">
                        <i class="bi bi-box-seam riwayat-detail-icon"></i>
                        Nama Barang
                    </div>

                    <div class="riwayat-detail-value">
                        {{ $transaksi->barang->nama_barang ?? '-' }}
                    </div>
                </div>

                <div class="riwayat-detail-item">
                    <div class="riwayat-detail-label">
                        <i class="bi bi-calendar-event riwayat-detail-icon"></i>
                        Waktu Pengambilan
                    </div>

                    <div class="riwayat-detail-value">
                        {{ $transaksi->waktu_ambil?->format('d/m/Y H:i') ?? '-' }}
                    </div>
                </div>

                <div class="riwayat-detail-item">
                    <div class="riwayat-detail-label">
                        <i class="bi bi-calendar-check riwayat-detail-icon"></i>
                        Waktu Pengembalian
                    </div>

                    <div class="riwayat-detail-value">
                        {{ $transaksi->waktu_kembali?->format('d/m/Y H:i') ?? '-' }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- Riwayat Perubahan Status --}}
    <div class="card riwayat-card">

        <div class="riwayat-card-header">
            <div class="riwayat-card-title">
                <i class="bi bi-clock-history me-2" style="color: var(--bronze-light)"></i>
                Riwayat Perubahan Status
            </div>

            <div class="riwayat-card-description">
                Catatan seluruh aktivitas perubahan status transaksi.
            </div>
        </div>

        <div class="card-body p-0">

            @if($riwayat->isEmpty())

                <div class="riwayat-empty">
                    <i class="bi bi-clock-history"></i>

                    <div class="fw-semibold">
                        Belum Ada Riwayat
                    </div>

                    <small>
                        Belum ada catatan perubahan status transaksi ini.
                    </small>
                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-hover align-middle riwayat-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Status Sebelumnya</th>
                                <th>Status Baru</th>
                                <th>Aktor</th>
                                <th>Waktu Perubahan</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($riwayat as $index => $log)

                                @php
                                    $statusClass = [
                                        'menunggu' => 'status-menunggu',
                                        'disetujui' => 'status-disetujui',
                                        'dipinjam' => 'status-dipinjam',
                                        'selesai' => 'status-selesai',
                                        'ditolak' => 'status-ditolak',
                                        'dibatalkan' => 'status-dibatalkan',
                                    ][$log->status_baru] ?? 'status-dibatalkan';
                                @endphp

                                <tr>

                                    <td>
                                        <span class="riwayat-number">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($log->status_lama)
                                            {{ ucfirst(str_replace('_', ' ', $log->status_lama)) }}
                                        @else
                                            <span class="riwayat-created">
                                                <i class="bi bi-plus-circle me-1"></i>
                                                Transaksi dibuat
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="riwayat-status {{ $statusClass }}">
                                            <i class="bi bi-circle-fill" style="font-size: 6px"></i>
                                            {{ ucfirst(str_replace('_', ' ', $log->status_baru)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="riwayat-actor">
                                            {{ $log->aktor }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="riwayat-time">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $log->waktu_ubah?->format('d/m/Y H:i:s') ?? '-' }}
                                        </span>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>
    </div>

</div>

@endsection
