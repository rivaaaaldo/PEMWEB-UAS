
@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('page-heading', 'Tambah Transaksi')

@push('styles')
<style>
    .transaksi-form-page {
        color: var(--text-main);
    }

    .transaksi-form-intro {
        color: var(--text-muted);
        font-size: 12px;
    }

    .transaksi-form-back-link {
        color: var(--bronze-light);
        font-size: 11px;
        text-decoration: none;
        transition: color .2s ease;
    }

    .transaksi-form-back-link:hover {
        color: var(--text-main);
    }

    .transaksi-form-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        overflow: hidden;
    }

    .transaksi-form-header {
        padding: 22px 26px;
        background: #202426;
        border-bottom: 1px solid var(--border-color);
    }

    .transaksi-form-title {
        color: var(--text-main);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .transaksi-form-description {
        color: var(--text-muted);
        font-size: 11px;
    }

    .form-section-title {
        color: var(--text-main);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .form-section-description {
        color: var(--text-muted);
        font-size: 11px;
    }

    .transaksi-form-page .form-label {
        color: var(--text-secondary);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .transaksi-form-page .form-control,
    .transaksi-form-page .form-select {
        background-color: var(--bg-input);
        color: var(--text-main);
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 8px;
        font-size: 12px;
        padding: 11px 13px;
        min-height: 42px;
    }

    .transaksi-form-page .form-control:focus,
    .transaksi-form-page .form-select:focus {
        background-color: var(--bg-input);
        color: var(--text-main);
        border-color: var(--bronze);
        box-shadow: 0 0 0 .2rem rgba(177,138,96,.12);
    }

    .transaksi-form-page .form-control::placeholder {
        color: var(--text-muted);
    }

    .transaksi-form-page .form-select option {
        background: #202426;
        color: var(--text-main);
    }

    .transaksi-form-page input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        opacity: .7;
        cursor: pointer;
    }

    .transaksi-form-page .is-invalid {
        border-color: var(--danger) !important;
    }

    .transaksi-form-page .invalid-feedback {
        color: #dc9690;
        font-size: 10px;
    }

    .transaksi-form-divider {
        border-color: var(--border-color);
        opacity: 1;
        margin: 28px 0;
    }

    .transaksi-info-box {
        background: rgba(106,167,190,.08);
        border: 1px solid rgba(106,167,190,.2);
        border-radius: 9px;
        color: #a5cbd8;
        padding: 15px 17px;
        font-size: 11px;
        line-height: 1.7;
    }

    .transaksi-info-box i {
        color: #88bfd0;
        font-size: 16px;
    }

    .transaksi-info-box strong {
        color: #d1e5eb;
    }

    .transaksi-form-footer {
        border-top: 1px solid var(--border-color);
        padding-top: 22px;
    }

    .btn-transaksi-primary {
        background: var(--bronze);
        border: 1px solid var(--bronze);
        color: #171717;
        font-size: 11px;
        font-weight: 700;
        padding: 10px 17px;
        border-radius: 7px;
        transition: all .2s ease;
    }

    .btn-transaksi-primary:hover {
        background: var(--bronze-light);
        border-color: var(--bronze-light);
        color: #171717;
    }

    .btn-transaksi-cancel {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        font-size: 11px;
        padding: 10px 17px;
        border-radius: 7px;
        transition: all .2s ease;
    }

    .btn-transaksi-cancel:hover {
        background: var(--bg-card-hover);
        color: var(--text-main);
        border-color: rgba(255,255,255,.2);
    }

    @media (max-width: 768px) {
        .transaksi-form-header {
            padding: 18px;
        }

        .transaksi-form-body {
            padding: 20px !important;
        }
    }

    @media (max-width: 575.98px) {
        .transaksi-form-footer {
            display: grid !important;
            grid-template-columns: 1fr 1.5fr;
            gap: 10px !important;
        }

        .transaksi-form-footer .btn {
            width: 100%;
            text-align: center;
            justify-content: center;
        }
    }

    @media (max-width: 360px) {
        .transaksi-form-footer {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="transaksi-form-page">

    {{-- Navigasi Kembali --}}
    <div class="mb-3">
        <a href="{{ route('transaksi.index') }}"
           class="transaksi-form-back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Transaksi
        </a>
    </div>

    <div class="mb-4">
        <p class="transaksi-form-intro mb-0">
            Masukkan data peminjaman peralatan laboratorium.
        </p>
    </div>

    <div class="card transaksi-form-card">

        <div class="transaksi-form-header">
            <div class="transaksi-form-title">
                <i class="bi bi-plus-circle me-2" style="color: var(--bronze-light)"></i>
                Form Tambah Transaksi
            </div>

            <div class="transaksi-form-description">
                Lengkapi identitas peminjam dan jadwal peminjaman.
            </div>
        </div>

        <div class="card-body transaksi-form-body p-4 p-lg-5">

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                {{-- Informasi Peminjaman --}}
                <div class="mb-4">
                    <div class="form-section-title">
                        <i class="bi bi-person-lines-fill me-2" style="color: var(--bronze-light)"></i>
                        Informasi Peminjaman
                    </div>

                    <div class="form-section-description">
                        Pilih identitas peminjam dan barang yang akan dipinjam.
                    </div>
                </div>

                <div class="row g-3">

                    {{-- Peminjam --}}
                    <div class="col-md-6">
                        <label for="id_peminjam" class="form-label">
                            Nama Peminjam
                        </label>

                        <select id="id_peminjam"
                                name="id_peminjam"
                                class="form-select @error('id_peminjam') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Peminjam --</option>

                            @foreach ($peminjams as $peminjam)
                                <option value="{{ $peminjam->id_peminjam }}"
                                    {{ old('id_peminjam') == $peminjam->id_peminjam ? 'selected' : '' }}>
                                    {{ $peminjam->nama }} ({{ $peminjam->nim }})
                                </option>
                            @endforeach

                        </select>

                        @error('id_peminjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Barang --}}
                    <div class="col-md-6">
                        <label for="id_barang" class="form-label">
                            Barang yang Dipinjam
                        </label>

                        <select id="id_barang"
                                name="id_barang"
                                class="form-select @error('id_barang') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Barang --</option>

                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id_barang }}"
                                    {{ old('id_barang') == $barang->id_barang ? 'selected' : '' }}>
                                    {{ $barang->nama_barang }} ({{ $barang->kode_aset }})
                                </option>
                            @endforeach

                        </select>

                        @error('id_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="transaksi-form-divider">

                {{-- Jadwal Peminjaman --}}
                <div class="mb-4">
                    <div class="form-section-title">
                        <i class="bi bi-calendar-week me-2" style="color: var(--bronze-light)"></i>
                        Jadwal Peminjaman
                    </div>

                    <div class="form-section-description">
                        Tentukan waktu pengambilan dan pengembalian barang.
                    </div>
                </div>

                <div class="row g-4">

                    {{-- Waktu Ambil --}}
                    <div class="col-md-6">

                        <label for="tanggal_ambil" class="form-label">
                            <i class="bi bi-calendar-event me-1"></i>
                            Tanggal Pengambilan
                        </label>

                        <input type="date"
                               id="tanggal_ambil"
                               name="tanggal_ambil"
                               class="form-control mb-3 @error('tanggal_ambil') is-invalid @enderror"
                               value="{{ old('tanggal_ambil') }}"
                               required
                               min="{{ date('Y-m-d') }}">

                        @error('tanggal_ambil')
                            <div class="invalid-feedback mb-2">{{ $message }}</div>
                        @enderror

                        <label for="jam_ambil" class="form-label">
                            Jam Pengambilan
                        </label>

                        <select id="jam_ambil"
                                name="jam_ambil"
                                class="form-select @error('jam_ambil') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Jam Pengambilan --</option>

                            @for ($jam = 8; $jam <= 17; $jam++)
                                @foreach (['00', '15', '30', '45'] as $menit)
                                    @if ($jam < 17 || $menit === '00')
                                        @php
                                            $waktu = sprintf('%02d:%s', $jam, $menit);
                                        @endphp

                                        <option value="{{ $waktu }}"
                                            {{ old('jam_ambil') == $waktu ? 'selected' : '' }}>
                                            {{ $waktu }}
                                        </option>
                                    @endif
                                @endforeach
                            @endfor

                        </select>

                        @error('jam_ambil')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Waktu Kembali --}}
                    <div class="col-md-6">

                        <label for="tanggal_kembali" class="form-label">
                            <i class="bi bi-calendar-check me-1"></i>
                            Tanggal Pengembalian
                        </label>

                        <input type="date"
                               id="tanggal_kembali"
                               name="tanggal_kembali"
                               class="form-control mb-3 @error('tanggal_kembali') is-invalid @enderror"
                               value="{{ old('tanggal_kembali') }}"
                               required
                               min="{{ date('Y-m-d') }}">

                        @error('tanggal_kembali')
                            <div class="invalid-feedback mb-2">{{ $message }}</div>
                        @enderror

                        <label for="jam_kembali" class="form-label">
                            Jam Pengembalian
                        </label>

                        <select id="jam_kembali"
                                name="jam_kembali"
                                class="form-select @error('jam_kembali') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Jam Pengembalian --</option>

                            @for ($jam = 8; $jam <= 17; $jam++)
                                @foreach (['00', '15', '30', '45'] as $menit)
                                    @if ($jam < 17 || $menit === '00')
                                        @php
                                            $waktu = sprintf('%02d:%s', $jam, $menit);
                                        @endphp

                                        <option value="{{ $waktu }}"
                                            {{ old('jam_kembali') == $waktu ? 'selected' : '' }}>
                                            {{ $waktu }}
                                        </option>
                                    @endif
                                @endforeach
                            @endfor

                        </select>

                        @error('jam_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                {{-- Informasi --}}
                <div class="transaksi-info-box mt-4 mb-4">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-info-circle-fill mt-1"></i>

                        <div>
                            Transaksi baru otomatis memiliki status
                            <strong>Menunggu</strong> setelah disimpan.

                            <br>

                            Jam operasional peminjaman adalah pukul
                            <strong>08.00–17.00</strong> dengan interval
                            <strong>15 menit</strong>.
                        </div>
                    </div>
                </div>

                <div class="transaksi-form-footer d-flex justify-content-end gap-2">

                    <a href="{{ route('transaksi.index') }}"
                       class="btn btn-transaksi-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-transaksi-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Transaksi
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
