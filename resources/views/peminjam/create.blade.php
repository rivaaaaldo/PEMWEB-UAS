
@extends('layouts.app')

@section('title', 'Tambah Peminjam')
@section('page-heading', 'Tambah Peminjam')

@push('styles')
<style>
    .peminjam-form-page {
        color: var(--text-main);
    }

    .peminjam-form-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        overflow: hidden;
    }

    .peminjam-form-header {
        background: #202426;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
    }

    .peminjam-form-title {
        color: var(--text-main);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .peminjam-form-subtitle {
        color: var(--text-muted);
        font-size: 11px;
        margin: 0;
    }

    .peminjam-form-body {
        padding: 27px;
    }

    .peminjam-form-page .form-label {
        color: var(--text-secondary);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .peminjam-form-page .form-control {
        background-color: var(--bg-input) !important;
        color: var(--text-main) !important;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 8px;
        font-size: 12px;
        padding: 11px 13px;
        min-height: 43px;
    }

    .peminjam-form-page .form-control::placeholder {
        color: var(--text-muted);
    }

    .peminjam-form-page .form-control:focus {
        background-color: var(--bg-input) !important;
        color: var(--text-main) !important;
        border-color: var(--bronze);
        box-shadow: 0 0 0 .2rem rgba(177,138,96,.12);
    }

    .peminjam-form-page .form-control.is-invalid {
        border-color: var(--danger);
    }

    .peminjam-form-page .invalid-feedback {
        color: #db9690;
        font-size: 11px;
    }

    .peminjam-form-divider {
        border: 0;
        border-top: 1px solid var(--border-color);
        opacity: 1;
        margin: 28px 0;
    }

    .peminjam-back-link {
        color: var(--bronze-light);
        text-decoration: none;
        font-size: 11px;
    }

    .peminjam-back-link:hover {
        color: var(--text-main);
    }

    .btn-peminjam-cancel {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid rgba(255,255,255,.16);
    }

    .btn-peminjam-cancel:hover {
        background: rgba(255,255,255,.07);
        color: var(--text-main);
        border-color: rgba(255,255,255,.3);
    }

    .btn-peminjam-save {
        background: var(--bronze);
        color: #171717;
        border: 1px solid var(--bronze);
    }

    .btn-peminjam-save:hover {
        background: var(--bronze-light);
        color: #171717;
        border-color: var(--bronze-light);
    }

    @media (max-width: 576px) {
        .peminjam-form-body {
            padding: 20px 16px;
        }

        .peminjam-form-header {
            padding: 17px 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="peminjam-form-page">

    <div class="mb-4">
        <a href="{{ route('peminjam.index') }}" class="peminjam-back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Peminjam
        </a>

        <p class="peminjam-form-subtitle mt-2">
            Masukkan informasi mahasiswa yang akan didaftarkan sebagai peminjam.
        </p>
    </div>

    <div class="card peminjam-form-card">

        <div class="peminjam-form-header">
            <div class="peminjam-form-title">
                <i class="bi bi-person-plus me-2" style="color: var(--bronze-light)"></i>
                Form Tambah Peminjam
            </div>

            <p class="peminjam-form-subtitle">
                Lengkapi identitas mahasiswa dengan benar.
            </p>
        </div>

        <div class="peminjam-form-body">

            <form action="{{ route('peminjam.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-12">
                        <label for="nama" class="form-label">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama lengkap"
                            maxlength="120"
                            required
                            autofocus
                        >

                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="nim" class="form-label">
                            NIM
                        </label>

                        <input
                            type="text"
                            id="nim"
                            name="nim"
                            class="form-control @error('nim') is-invalid @enderror"
                            value="{{ old('nim') }}"
                            placeholder="Masukkan NIM"
                            maxlength="20"
                            required
                        >

                        @error('nim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="jurusan" class="form-label">
                            Jurusan
                        </label>

                        <input
                            type="text"
                            id="jurusan"
                            name="jurusan"
                            class="form-control @error('jurusan') is-invalid @enderror"
                            value="{{ old('jurusan') }}"
                            placeholder="Masukkan jurusan"
                            maxlength="100"
                            required
                        >

                        @error('jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="no_hp" class="form-label">
                            Nomor HP
                        </label>

                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            class="form-control @error('no_hp') is-invalid @enderror"
                            value="{{ old('no_hp') }}"
                            placeholder="Contoh: 081234567890"
                            maxlength="20"
                            inputmode="tel"
                            required
                        >

                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="peminjam-form-divider">

                <div class="d-flex justify-content-end gap-2 flex-wrap">

                    <a href="{{ route('peminjam.index') }}"
                       class="btn btn-peminjam-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-peminjam-save">
                        <i class="bi bi-save me-1"></i>
                        Simpan Peminjam
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
