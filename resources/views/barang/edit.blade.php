
@extends('layouts.app')

@section('title', 'Edit Barang')
@section('page-heading', 'Edit Barang')

@push('styles')
<style>
    .edit-barang-page {
        color: var(--text-main);
    }

    .edit-back-link {
        color: var(--bronze-light);
        font-size: 11px;
        text-decoration: none;
        transition: .2s;
    }

    .edit-back-link:hover {
        color: var(--text-main);
    }

    .edit-description {
        color: var(--text-muted);
        font-size: 12px;
    }

    .edit-form-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 13px;
        overflow: hidden;
    }

    .edit-form-header {
        background: #202426;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
    }

    .edit-form-title {
        color: var(--text-main);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .edit-form-subtitle {
        color: var(--text-muted);
        font-size: 11px;
        margin: 0;
    }

    .edit-form-body {
        padding: 27px;
    }

    .edit-barang-page .form-label {
        color: var(--text-secondary);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .edit-barang-page .form-control,
    .edit-barang-page .form-select {
        background-color: var(--bg-input) !important;
        color: var(--text-main) !important;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 8px;
        font-size: 12px;
        padding: 11px 13px;
        min-height: 42px;
    }

    .edit-barang-page .form-control:focus,
    .edit-barang-page .form-select:focus {
        background-color: var(--bg-input) !important;
        color: var(--text-main) !important;
        border-color: var(--bronze);
        box-shadow: 0 0 0 .2rem rgba(177,138,96,.12);
    }

    .edit-barang-page .form-select option {
        background: #202426;
        color: var(--text-main);
    }

    .edit-barang-page .form-control::placeholder {
        color: var(--text-muted);
    }

    .edit-barang-page .invalid-feedback {
        color: #db9690;
        font-size: 11px;
    }

    .edit-barang-page .form-control.is-invalid,
    .edit-barang-page .form-select.is-invalid {
        border-color: var(--danger);
    }

    .edit-divider {
        border: 0;
        border-top: 1px solid var(--border-color);
        opacity: 1;
        margin: 28px 0;
    }

    .btn-cancel-edit {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid rgba(255,255,255,.16);
    }

    .btn-cancel-edit:hover {
        background: rgba(255,255,255,.07);
        color: var(--text-main);
        border-color: rgba(255,255,255,.3);
    }

    .btn-save-edit {
        background: var(--bronze);
        color: #171717;
        border: 1px solid var(--bronze);
    }

    .btn-save-edit:hover {
        background: var(--bronze-light);
        color: #171717;
        border-color: var(--bronze-light);
    }

    @media (max-width: 576px) {
        .edit-form-body {
            padding: 20px 16px;
        }

        .edit-form-header {
            padding: 17px 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="edit-barang-page">

    {{-- BACK LINK --}}
    <div class="mb-4">
        <a href="{{ route('barang.index') }}" class="edit-back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Barang
        </a>

        <p class="edit-description mt-2 mb-0">
            Perbarui informasi peralatan laboratorium.
        </p>
    </div>

    {{-- FORM CARD --}}
    <div class="card edit-form-card">

        <div class="edit-form-header">
            <div class="edit-form-title">
                <i class="bi bi-pencil-square me-2" style="color: var(--bronze-light)"></i>
                Form Edit Barang
            </div>

            <p class="edit-form-subtitle">
                Perbarui informasi barang sesuai kebutuhan.
            </p>
        </div>

        <div class="edit-form-body">

            <form action="{{ route('barang.update', $barang->id_barang) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- KODE ASET --}}
                    <div class="col-md-6">
                        <label for="kode_aset" class="form-label">
                            Kode Aset
                        </label>

                        <input
                            type="text"
                            id="kode_aset"
                            name="kode_aset"
                            class="form-control @error('kode_aset') is-invalid @enderror"
                            value="{{ old('kode_aset', $barang->kode_aset) }}"
                            maxlength="30"
                            required
                        >

                        @error('kode_aset')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NAMA BARANG --}}
                    <div class="col-md-6">
                        <label for="nama_barang" class="form-label">
                            Nama Barang
                        </label>

                        <input
                            type="text"
                            id="nama_barang"
                            name="nama_barang"
                            class="form-control @error('nama_barang') is-invalid @enderror"
                            value="{{ old('nama_barang', $barang->nama_barang) }}"
                            maxlength="120"
                            required
                        >

                        @error('nama_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- KATEGORI --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Kategori
                        </label>

                        <select
                            name="id_kategori"
                            class="form-select @error('id_kategori') is-invalid @enderror"
                        >
                            <option value="">Pilih Kategori</option>

                            @foreach($kategoris as $kategori)
                                <option
                                    value="{{ $kategori->id_kategori }}"
                                    {{ old('id_kategori', $barang->id_kategori) == $kategori->id_kategori ? 'selected' : '' }}
                                >
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>

                        @error('id_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- KONDISI --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Kondisi Barang
                        </label>

                        <select
                            name="kondisi"
                            class="form-select @error('kondisi') is-invalid @enderror"
                            required
                        >
                            <option value="baik"
                                {{ old('kondisi', $barang->kondisi) == 'baik' ? 'selected' : '' }}>
                                Baik
                            </option>

                            <option value="rusak ringan"
                                {{ old('kondisi', $barang->kondisi) == 'rusak ringan' ? 'selected' : '' }}>
                                Rusak Ringan
                            </option>

                            <option value="rusak berat"
                                {{ old('kondisi', $barang->kondisi) == 'rusak berat' ? 'selected' : '' }}>
                                Rusak Berat
                            </option>
                        </select>

                        @error('kondisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Status Barang
                        </label>

                        <select
                            name="status_aktif"
                            class="form-select @error('status_aktif') is-invalid @enderror"
                            required
                        >
                            <option value="1"
                                {{ old('status_aktif', $barang->status_aktif) == '1' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0"
                                {{ old('status_aktif', $barang->status_aktif) == '0' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>

                        @error('status_aktif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="edit-divider">

                {{-- ACTIONS --}}
                <div class="d-flex justify-content-end gap-2 flex-wrap">

                    <a href="{{ route('barang.index') }}"
                       class="btn btn-cancel-edit">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save-edit">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
