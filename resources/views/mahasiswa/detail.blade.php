@extends('layouts.mahasiswa')

@section('title', 'Detail Barang')

@section('content')

@php
    $kondisi = strtolower(trim($barang->kondisi ?? ''));
    $layakDipinjam = $kondisi === 'baik' && $barang->status_aktif == 1;
@endphp

<section class="detail-section">
    <div class="container">

        <a href="{{ route('mahasiswa.katalog') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Katalog
        </a>

        @if(session('success'))
            <div class="alert alert-success mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-5 align-items-start">

            {{-- FOTO BARANG --}}
            <div class="col-lg-6">
                <div class="detail-image">
                    @if($barang->foto_barang)
                        <img
                            src="{{ asset('storage/' . $barang->foto_barang) }}"
                            alt="{{ $barang->nama_barang }}"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="image-fallback" style="display:none;">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    @else
                        <div class="image-fallback">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    @endif
                </div>
            </div>

            {{-- INFORMASI BARANG --}}
            <div class="col-lg-6">
                <div class="detail-info">

                    <span class="detail-label">LABORATORY COLLECTION</span>

                    <h1>{{ $barang->nama_barang }}</h1>

                    <p class="detail-description">
                        Informasi lengkap peralatan laboratorium
                        yang tersedia dalam sistem inventaris.
                    </p>

                    <div class="detail-status">
                        @if($layakDipinjam)
                            <span class="status-available">
                                <i class="bi bi-check-circle-fill"></i>
                                Layak Dipinjam
                            </span>
                        @else
                            <span class="status-unavailable">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                Tidak Tersedia untuk Dipinjam
                            </span>
                        @endif
                    </div>

                    <div class="detail-divider"></div>

                    <div class="detail-specifications">

                        <div class="spec-item">
                            <span>Kode Aset</span>
                            <strong>{{ $barang->kode_aset }}</strong>
                        </div>

                        <div class="spec-item">
                            <span>Nama Barang</span>
                            <strong>{{ $barang->nama_barang }}</strong>
                        </div>

                        <div class="spec-item">
                            <span>Kategori</span>
                            <strong>
                                {{ $barang->relasiKategori->nama_kategori ?? '-' }}
                            </strong>
                        </div>

                        <div class="spec-item">
                            <span>Kondisi</span>
                            <strong>{{ ucfirst($barang->kondisi ?? '-') }}</strong>
                        </div>

                        <div class="spec-item">
                            <span>Status Inventaris</span>
                            <strong>
                                {{ $barang->status_aktif ? 'Aktif' : 'Tidak Aktif' }}
                            </strong>
                        </div>

                    </div>

                    <div class="detail-divider"></div>

                    @if($layakDipinjam)
                        <div class="borrow-notice">
                            <i class="bi bi-info-circle"></i>
                            Barang ini memenuhi kondisi dasar untuk diajukan
                            dalam peminjaman.
                        </div>
                    @else
                        <div class="borrow-notice unavailable-notice">
                            <i class="bi bi-exclamation-triangle"></i>
                            Barang ini belum dapat diajukan untuk peminjaman.
                            Silakan pilih peralatan lainnya.
                        </div>
                    @endif

                    @if($layakDipinjam)
                        <a href="{{ route('mahasiswa.pengajuan', $barang->id_barang) }}"
                        class="btn-back-catalog me-2">
                            Ajukan Peminjaman
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    @endif

                    <a href="{{ route('mahasiswa.katalog') }}"
                       class="btn-back-catalog">
                        Jelajahi Barang Lain
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
.detail-section {
    padding: 55px 0 90px;
    color: var(--text-main);
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--text-muted);
    text-decoration: none;
    margin-bottom: 35px;
    transition: .2s;
}

.back-link:hover {
    color: var(--bronze-light);
}

.detail-image {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    overflow: hidden;
    height: 510px;
}

.detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-fallback {
    width: 100%;
    height: 100%;
    min-height: 350px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--bronze);
    font-size: 90px;
    background: var(--bg-soft);
}

.detail-info {
    padding: 8px 0;
}

.detail-label {
    color: var(--bronze-light);
    font-size: 11px;
    letter-spacing: 3px;
    font-weight: 600;
}

.detail-info h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(38px, 5vw, 54px);
    font-weight: 600;
    margin: 15px 0;
    line-height: 1.1;
}

.detail-description {
    color: var(--text-muted);
    line-height: 1.8;
    max-width: 480px;
}

.detail-status {
    margin: 25px 0;
}

.status-available,
.status-unavailable {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 10px 15px;
    border-radius: 3px;
    font-size: 12px;
    letter-spacing: .5px;
}

.status-available {
    color: var(--success);
    background: rgba(131, 168, 121, .1);
    border: 1px solid rgba(131, 168, 121, .25);
}

.status-unavailable {
    color: #d49b78;
    background: rgba(212, 155, 120, .1);
    border: 1px solid rgba(212, 155, 120, .25);
}

.detail-divider {
    height: 1px;
    background: var(--border-color);
    margin: 25px 0;
}

.spec-item {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    padding: 13px 0;
    border-bottom: 1px solid rgba(255,255,255,.05);
}

.spec-item span {
    color: var(--text-muted);
    font-size: 13px;
}

.spec-item strong {
    color: var(--text-main);
    font-size: 13px;
    font-weight: 500;
    text-align: right;
}

.borrow-notice {
    color: var(--success);
    background: rgba(131, 168, 121, .08);
    border-left: 2px solid var(--success);
    padding: 15px;
    font-size: 12px;
    line-height: 1.7;
}

.unavailable-notice {
    color: #d49b78;
    background: rgba(212, 155, 120, .08);
    border-left-color: #d49b78;
}

.btn-back-catalog {
    display: inline-flex;
    align-items: center;
    gap: 18px;
    margin-top: 25px;
    padding: 14px 22px;
    background: var(--bronze);
    color: #111315;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .5px;
    transition: .2s;
}

.btn-back-catalog:hover {
    background: var(--bronze-light);
    color: #111315;
}

@media (max-width: 991px) {
    .detail-image {
        height: 400px;
    }
}

@media (max-width: 576px) {
    .detail-section {
        padding-top: 35px;
    }

    .detail-image {
        height: 300px;
    }

    .spec-item {
        gap: 10px;
    }
}
</style>
@endpush
