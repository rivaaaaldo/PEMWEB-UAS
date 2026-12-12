
@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-heading', 'Tambah Kategori')

@push('styles')
<style>
    .kategori-form-page {
        color: var(--text-main);
    }

    .kategori-form-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        overflow: hidden;
    }

    .kategori-form-header {
        background: #202426;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
    }

    .kategori-form-title {
        color: var(--text-main);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .kategori-form-subtitle {
        color: var(--text-muted);
        font-size: 11px;
        margin: 0;
    }

    .kategori-form-body {
        padding: 27px;
    }

    .kategori-form-page .form-label {
        color: var(--text-secondary);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .kategori-form-page .form-control {
        background-color: var(--bg-input) !important;
        color: var(--text-main) !important;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 8px;
        font-size: 12px;
        padding: 11px 13px;
        min-height: 43px;
    }

    .kategori-form-page .form-control:focus {
        background-color: var(--bg-input) !important;
        color: var(--text-main) !important;
        border-color: var(--bronze);
        box-shadow: 0 0 0 .2rem rgba(177,138,96,.12);
    }

    .kategori-form-page .form-control::placeholder {
        color: var(--text-muted);
    }

    .kategori-form-page .form-control.is-invalid {
        border-color: var(--danger);
    }

    .kategori-form-page .invalid-feedback {
        color: #db9690;
        font-size: 11px;
    }

    .kategori-form-hint {
        color: var(--text-muted);
        font-size: 11px;
        margin-top: 9px;
    }

    .kategori-form-divider {
        border: 0;
        border-top: 1px solid var(--border-color);
        opacity: 1;
        margin: 28px 0;
    }

    .btn-kategori-cancel {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid rgba(255,255,255,.16);
    }

    .btn-kategori-cancel:hover {
        background: rgba(255,255,255,.07);
        color: var(--text-main);
        border-color: rgba(255,255,255,.3);
    }

    .btn-kategori-save {
        background: var(--bronze);
        color: #171717;
        border: 1px solid var(--bronze);
    }

    .btn-kategori-save:hover {
        background: var(--bronze-light);
        color: #171717;
        border-color: var(--bronze-light);
    }

    .kategori-back-link {
        color: var(--bronze-light);
        text-decoration: none;
        font-size: 11px;
    }

    .kategori-back-link:hover {
        color: var(--text-main);
    }

    @media (max-width: 576px) {
        .kategori-form-body {
            padding: 20px 16px;
        }

        .kategori-form-header {
            padding: 17px 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="kategori-form-page">

    <div class="mb-4">
        <a href="{{ route('kategori.index') }}" class="kategori-back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Kategori
        </a>

        <p class="kategori-form-subtitle mt-2">
            Tambahkan kategori baru untuk mengelompokkan peralatan laboratorium.
        </p>
    </div>

    <div class="card kategori-form-card">

        <div class="kategori-form-header">
            <div class="kategori-form-title">
                <i class="bi bi-tags me-2" style="color: var(--bronze-light)"></i>
                Form Tambah Kategori
            </div>

            <p class="kategori-form-subtitle">
                Masukkan informasi kategori yang akan didaftarkan.
            </p>
        </div>

        <div class="kategori-form-body">

            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf

                <div class="mb-4">

                    <label for="nama_kategori" class="form-label">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="nama_kategori"
                        id="nama_kategori"
                        class="form-control @error('nama_kategori') is-invalid @enderror"
                        placeholder="Contoh: Elektronika"
                        value="{{ old('nama_kategori') }}"
                        maxlength="60"
                        required
                        autofocus
                    >

                    @error('nama_kategori')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="kategori-form-hint">
                        <i class="bi bi-info-circle me-1"></i>
                        Maksimal 60 karakter. Nama kategori tidak boleh sama.
                    </div>

                </div>

                <hr class="kategori-form-divider">

                <div class="d-flex justify-content-end gap-2 flex-wrap">

                    <a href="{{ route('kategori.index') }}"
                       class="btn btn-kategori-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-kategori-save">
                        <i class="bi bi-save me-1"></i>
                        Simpan Kategori
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
