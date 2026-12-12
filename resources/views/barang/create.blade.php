@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page-heading', 'Tambah Barang')

@section('content')

<style>
    .form-page-description {
        color: var(--text-secondary);
        font-size: 13px;
    }

    .form-back-link {
        color: var(--bronze-light);
        font-size: 12px;
        text-decoration: none;
        transition: color .2s;
    }

    .form-back-link:hover {
        color: var(--text-main);
    }

    .item-form-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        overflow: hidden;
    }

    .item-form-header {
        background: var(--bg-card-hover);
        border-bottom: 1px solid var(--border-color);
        padding: 18px 24px;
    }

    .item-form-header h6 {
        color: var(--text-main);
        font-size: 14px;
    }

    .item-form-header i {
        color: var(--bronze-light);
    }

    .item-form-body {
        padding: 28px;
    }

    .item-form-card .form-label {
        color: var(--text-main);
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .item-form-card .form-control,
    .item-form-card .form-select {
        background-color: var(--bg-input);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        color: var(--text-main);
        font-size: 13px;
        min-height: 44px;
        padding: 11px 13px;
        box-shadow: none;
        transition: border-color .2s, background .2s;
    }

    .item-form-card .form-control::placeholder {
        color: var(--text-muted);
        opacity: .8;
    }

    .item-form-card .form-control:focus,
    .item-form-card .form-select:focus {
        background-color: var(--bg-input);
        border-color: var(--bronze);
        color: var(--text-main);
        box-shadow: 0 0 0 3px rgba(177, 138, 96, .12);
    }

    .item-form-card .form-select option {
        background: var(--bg-card);
        color: var(--text-main);
    }

    .item-form-card .form-text {
        color: var(--text-muted);
        font-size: 11px;
        margin-top: 7px;
    }

    .item-form-card .invalid-feedback {
        font-size: 11px;
    }

    .item-form-card .form-control.is-invalid,
    .item-form-card .form-select.is-invalid {
        border-color: var(--danger);
    }

    .item-form-divider {
        border-color: var(--border-color);
        opacity: 1;
    }

    .btn-form-cancel {
        background: transparent;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        color: var(--text-secondary);
        font-size: 12px;
        font-weight: 600;
        padding: 11px 20px;
        transition: all .2s;
    }

    .btn-form-cancel:hover {
        background: var(--bg-card-hover);
        border-color: var(--bronze);
        color: var(--text-main);
    }

    .btn-form-submit {
        background: var(--bronze);
        border: 1px solid var(--bronze);
        border-radius: 8px;
        color: #171717;
        font-size: 12px;
        font-weight: 700;
        padding: 11px 22px;
        transition: all .2s;
    }

    .btn-form-submit:hover {
        background: var(--bronze-light);
        border-color: var(--bronze-light);
        color: #171717;
        transform: translateY(-1px);
    }

    @media (max-width: 575.98px) {
        .item-form-body {
            padding: 20px 16px;
        }

        .item-form-header {
            padding: 16px;
        }

        .item-form-card .row {
            --bs-gutter-y: 18px;
        }

        .item-form-actions {
            display: grid !important;
            grid-template-columns: 1fr 1.5fr;
            gap: 10px !important;
        }

        .item-form-actions .btn {
            width: 100%;
            padding: 12px 8px;
            justify-content: center;
        }

        .form-page-description {
            line-height: 1.7;
        }
    }

    @media (max-width: 360px) {
        .item-form-actions {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="mb-4">
    <a href="{{ route('barang.index') }}" class="form-back-link">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Data Barang
    </a>

    <p class="form-page-description mt-2 mb-0">
        Tambahkan informasi peralatan baru ke dalam sistem.
    </p>
</div>

<div class="item-form-card shadow-sm">

    <div class="item-form-header">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-box-seam me-2"></i>
            Formulir Barang Baru
        </h6>
    </div>

    <div class="item-form-body">

        <form action="{{ route('barang.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                {{-- Kode Aset --}}
                <div class="col-md-6">
                    <label for="kode_aset" class="form-label">
                        Kode Aset <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        id="kode_aset"
                        name="kode_aset"
                        class="form-control @error('kode_aset') is-invalid @enderror"
                        value="{{ old('kode_aset') }}"
                        placeholder="Contoh: LAB-001"
                        maxlength="30"
                        required
                        autofocus
                    >

                    @error('kode_aset')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama Barang --}}
                <div class="col-md-6">
                    <label for="nama_barang" class="form-label">
                        Nama Barang <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_barang"
                        name="nama_barang"
                        class="form-control @error('nama_barang') is-invalid @enderror"
                        value="{{ old('nama_barang') }}"
                        placeholder="Masukkan nama barang"
                        maxlength="120"
                        required
                    >

                    @error('nama_barang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="col-md-6">
                    <label for="id_kategori" class="form-label">
                        Kategori
                    </label>

                    <select
                        id="id_kategori"
                        name="id_kategori"
                        class="form-select @error('id_kategori') is-invalid @enderror"
                    >
                        <option value="">Pilih kategori</option>

                        @foreach($kategoris as $kategori)
                            <option
                                value="{{ $kategori->id_kategori }}"
                                {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}
                            >
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    <div class="form-text">
                        Kategori boleh dikosongkan jika belum ditentukan.
                    </div>

                    @error('id_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kondisi --}}
                <div class="col-md-6">
                    <label for="kondisi" class="form-label">
                        Kondisi Barang <span class="text-danger">*</span>
                    </label>

                    <select
                        id="kondisi"
                        name="kondisi"
                        class="form-select @error('kondisi') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih kondisi</option>

                        <option value="baik" {{ old('kondisi') == 'baik' ? 'selected' : '' }}>
                            Baik
                        </option>

                        <option value="rusak ringan" {{ old('kondisi') == 'rusak ringan' ? 'selected' : '' }}>
                            Rusak Ringan
                        </option>

                        <option value="rusak berat" {{ old('kondisi') == 'rusak berat' ? 'selected' : '' }}>
                            Rusak Berat
                        </option>
                    </select>

                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label for="status_aktif" class="form-label">
                        Status Barang <span class="text-danger">*</span>
                    </label>

                    <select
                        id="status_aktif"
                        name="status_aktif"
                        class="form-select @error('status_aktif') is-invalid @enderror"
                        required
                    >
                        <option value="1" {{ old('status_aktif', '1') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0" {{ old('status_aktif') === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status_aktif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="item-form-divider my-4">

            <div class="item-form-actions d-flex justify-content-end gap-2">

                <a href="{{ route('barang.index') }}"
                   class="btn btn-form-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-form-submit">
                    <i class="bi bi-check-lg me-1"></i>
                    Simpan Barang
                </button>

            </div>

        </form>

    </div>
</div>

@endsection
