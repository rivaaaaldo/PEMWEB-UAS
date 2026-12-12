@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page-heading', 'Tambah Barang')

@section('content')

<div class="mb-4">
    <a href="{{ route('barang.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Data Barang
    </a>

    <p class="text-muted mt-2 mb-0">
        Tambahkan informasi peralatan baru ke dalam sistem.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-box-seam me-2 text-primary"></i>
            Formulir Barang Baru
        </h6>
    </div>

    <div class="card-body p-4">

        <form action="{{ route('barang.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                {{-- Kode Aset --}}
                <div class="col-md-6">
                    <label for="kode_aset" class="form-label fw-semibold">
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
                    <label for="nama_barang" class="form-label fw-semibold">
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
                    <label for="id_kategori" class="form-label fw-semibold">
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
                    <label for="kondisi" class="form-label fw-semibold">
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
                    <label for="status_aktif" class="form-label fw-semibold">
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

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('barang.index') }}" class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    Simpan Barang
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
