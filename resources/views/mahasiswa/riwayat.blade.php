@extends('layouts.mahasiswa')

@section('title', 'Riwayat Peminjaman')

@section('content')

<style>
    .history-hero {
        padding: 65px 0 45px;
        background: linear-gradient(135deg, #191b1d, #111315);
        border-bottom: 1px solid rgba(177, 138, 96, .2);
    }

    .history-card {
        background: #1b1d1f;
        border: 1px solid rgba(177, 138, 96, .2);
        border-radius: 12px;
        padding: 24px;
        height: 100%;
    }

    .history-stat-label {
        color: #a6a19a;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .history-stat-number {
        color: #f4f0e8;
        font-family: 'Cormorant Garamond', serif;
        font-size: 38px;
        line-height: 1;
    }

    .history-stat-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(177, 138, 96, .12);
        color: #d0aa80;
        font-size: 18px;
    }

    .history-item {
        background: #1b1d1f;
        border: 1px solid rgba(177, 138, 96, .2);
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 18px;
        transition: border-color .2s;
    }

    .history-item:hover {
        border-color: rgba(177, 138, 96, .65);
    }

    .history-item-title {
        color: #f4f0e8;
        font-family: 'Cormorant Garamond', serif;
        font-size: 25px;
        font-weight: 600;
    }

    .history-muted {
        color: #a6a19a;
        font-size: 12px;
    }

    .history-divider {
        border-color: rgba(177, 138, 96, .18);
        margin: 20px 0;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .status-menunggu {
        color: #e5c27b;
        background: rgba(229, 194, 123, .12);
    }

    .status-disetujui {
        color: #83b8a0;
        background: rgba(131, 184, 160, .12);
    }

    .status-dipinjam {
        color: #91b8df;
        background: rgba(145, 184, 223, .12);
    }

    .status-selesai {
        color: #83a879;
        background: rgba(131, 168, 121, .12);
    }

    .status-ditolak,
    .status-dibatalkan {
        color: #d98b83;
        background: rgba(217, 139, 131, .12);
    }

    .history-detail {
        color: #d0aa80;
        font-size: 12px;
        text-decoration: none;
    }

    .history-detail:hover {
        color: #f4f0e8;
    }

    .empty-history {
        background: #1b1d1f;
        border: 1px dashed rgba(177, 138, 96, .35);
        border-radius: 12px;
        padding: 65px 20px;
        text-align: center;
    }

    .empty-history i {
        color: #b18a60;
        font-size: 42px;
    }
</style>

<section class="history-hero">
    <div class="container">
        <div class="section-label mb-3">PERSONAL DASHBOARD</div>
        <h1 class="section-title mb-3">Riwayat Peminjaman</h1>
        <p class="mb-0" style="color: #a6a19a;">
            Pantau status dan seluruh aktivitas pengajuan peminjaman peralatan laboratorium Anda.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        {{-- STATISTIK --}}
        <div class="row g-3 mb-5">

            <div class="col-6 col-lg-3">
                <div class="history-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="history-stat-label">Total Pengajuan</div>
                        <div class="history-stat-icon">
                            <i class="bi bi-clipboard-data"></i>
                        </div>
                    </div>
                    <div class="history-stat-number">{{ $totalPengajuan }}</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="history-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="history-stat-label">Menunggu</div>
                        <div class="history-stat-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                    <div class="history-stat-number">{{ $menunggu }}</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="history-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="history-stat-label">Disetujui</div>
                        <div class="history-stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                    <div class="history-stat-number">{{ $disetujui }}</div>
                </div>
            </div>

            {{-- SEDANG DIPINJAM --}}
            <div class="col-6 col-lg-3">
                <div class="history-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="history-stat-label">Sedang Dipinjam</div>
                        <div class="history-stat-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                    <div class="history-stat-number">{{ $dipinjam }}</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="history-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="history-stat-label">Selesai</div>
                        <div class="history-stat-icon">
                            <i class="bi bi-check2-all"></i>
                        </div>
                    </div>
                    <div class="history-stat-number">{{ $selesai }}</div>
                </div>
            </div>

            {{-- DITOLAK --}}
            <div class="col-6 col-lg-3">
                <div class="history-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="history-stat-label">Ditolak</div>
                        <div class="history-stat-icon">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                    <div class="history-stat-number">{{ $ditolak }}</div>
                </div>
            </div>

            {{-- DIBATALKAN --}}
            <div class="col-6 col-lg-3">
                <div class="history-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="history-stat-label">Dibatalkan</div>
                        <div class="history-stat-icon">
                            <i class="bi bi-slash-circle"></i>
                        </div>
                    </div>
                    <div class="history-stat-number">{{ $dibatalkan }}</div>
                </div>
            </div>

        </div>

        {{-- DAFTAR TRANSAKSI --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="section-label mb-2">ACTIVITY RECORD</div>
                <h2 class="section-title mb-0" style="font-size: 30px;">
                    Daftar Pengajuan
                </h2>
            </div>

            <a href="{{ route('mahasiswa.katalog') }}"
               class="btn btn-outline-bronze">
                <i class="bi bi-plus-lg me-1"></i>
                Pengajuan Baru
            </a>
        </div>

        @forelse($transaksis as $transaksi)

            <div class="history-item">

                <div class="d-flex flex-column flex-md-row
                            justify-content-between align-items-md-start gap-3">

                    <div>
                        <div class="history-muted mb-2">
                            PENGAJUAN #{{ $transaksi->id_transaksi }}
                        </div>

                        <h3 class="history-item-title mb-1">
                            {{ $transaksi->barang->nama_barang ?? 'Barang tidak tersedia' }}
                        </h3>

                        <div class="history-muted">
                            <i class="bi bi-upc-scan me-1"></i>
                            {{ $transaksi->barang->kode_aset ?? '-' }}
                        </div>
                    </div>

                    <div>
                        @php
                            $status = $transaksi->status;
                        @endphp

                        <span class="status-badge status-{{ $status }}">
                            {{ strtoupper($status) }}
                        </span>
                    </div>

                </div>

                <hr class="history-divider">

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="history-muted mb-2">
                            <i class="bi bi-calendar-event me-1"></i>
                            Waktu Pengambilan
                        </div>
                        <div class="text-light">
                            {{ \Carbon\Carbon::parse($transaksi->waktu_ambil)->translatedFormat('d F Y') }}
                        </div>
                        <div class="history-muted mt-1">
                            {{ \Carbon\Carbon::parse($transaksi->waktu_ambil)->format('H:i') }} WIB
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="history-muted mb-2">
                            <i class="bi bi-calendar-check me-1"></i>
                            Waktu Pengembalian
                        </div>
                        <div class="text-light">
                            {{ \Carbon\Carbon::parse($transaksi->waktu_kembali)->translatedFormat('d F Y') }}
                        </div>
                        <div class="history-muted mt-1">
                            {{ \Carbon\Carbon::parse($transaksi->waktu_kembali)->format('H:i') }} WIB
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="history-muted mb-2">
                            <i class="bi bi-clock me-1"></i>
                            Diajukan Pada
                        </div>
                        <div class="text-light">
                            {{ $transaksi->created_at
                                ? \Carbon\Carbon::parse($transaksi->created_at)->translatedFormat('d F Y')
                                : '-' }}
                        </div>
                    </div>

                </div>

                {{-- RIWAYAT PERUBAHAN STATUS --}}
                @if($transaksi->logStatus->isNotEmpty())
                    <hr class="history-divider">

                    <div class="history-muted mb-3">
                        <i class="bi bi-clock-history me-1"></i>
                        RIWAYAT STATUS
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @foreach($transaksi->logStatus->sortBy('waktu_ubah') as $log)
                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <div class="small text-light">
                                    @if($log->status_lama)
                                        {{ ucfirst($log->status_lama) }}
                                        <i class="bi bi-arrow-right mx-1"
                                           style="color: #b18a60;"></i>
                                    @endif

                                    <strong>{{ ucfirst($log->status_baru) }}</strong>

                                    <span class="history-muted ms-2">
                                        oleh {{ $log->aktor }}
                                    </span>
                                </div>

                                <span class="history-muted">
                                    {{ \Carbon\Carbon::parse($log->waktu_ubah)->translatedFormat('d M Y, H:i') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>

        @empty

            <div class="empty-history">
                <i class="bi bi-inbox"></i>

                <h3 class="history-item-title mt-3 mb-2">
                    Belum Ada Pengajuan
                </h3>

                <p class="history-muted mb-4">
                    Anda belum memiliki riwayat peminjaman peralatan laboratorium.
                </p>

                <a href="{{ route('mahasiswa.katalog') }}"
                   class="btn btn-bronze">
                    Jelajahi Katalog
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if($transaksis->hasPages())
            <div class="mt-4">
                {{ $transaksis->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
</section>

@endsection
