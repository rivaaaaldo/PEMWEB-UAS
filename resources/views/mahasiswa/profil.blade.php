
@extends('layouts.mahasiswa')

@section('title', 'Lengkapi Profil')

@section('content')

<style>
    .profile-form .form-label {
        color: var(--text-main);
    }

    .profile-form .form-control {
        background-color: #222426;
        color: #f4f0e8;
        border: 1px solid rgba(177, 138, 96, 0.35);
        padding: 12px 14px;
    }

    .profile-form .form-control:focus {
        background-color: #222426;
        color: #f4f0e8;
        border-color: var(--bronze-light);
        box-shadow: 0 0 0 0.2rem rgba(177, 138, 96, 0.15);
    }

    .profile-form .form-control::placeholder {
        color: #a6a19a;
    }

    .profile-info {
        background: var(--bg-soft);
        color: var(--text-muted);
        font-size: .85rem;
    }
</style>

<section class="py-5">
    <div class="container" style="max-width: 760px;">

        <div class="text-center mb-5">
            <span class="text-uppercase small"
                  style="color: var(--bronze-light); letter-spacing: 3px;">
                Student Registration
            </span>

            <h1 class="mt-3"
                style="font-family: 'Cormorant Garamond', serif; font-size: 3rem;">
                Lengkapi Profil Anda
            </h1>

            <p style="color: var(--text-muted);">
                Satu langkah lagi sebelum Anda dapat menggunakan layanan peminjaman laboratorium.
            </p>
        </div>

        <div class="card border-0 p-4 p-md-5"
             style="background: var(--bg-card); border: 1px solid var(--border-color) !important; border-radius: 18px;">

            <div class="mb-4 pb-3" style="border-bottom: 1px solid var(--border-color);">
                <div class="small mb-1" style="color: var(--text-muted);">
                    Akun Google terhubung
                </div>

                <div class="fw-semibold" style="color: var(--text-main);">
                    <i class="bi bi-google me-2" style="color: var(--bronze-light);"></i>
                    {{ auth()->user()->email }}
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($otpPending)

                <div class="p-3 mb-4 rounded-3 profile-info">
                    <i class="bi bi-envelope-check me-2"
                       style="color: var(--bronze-light);"></i>
                    Kode OTP telah dikirim ke email Google Anda.
                    Periksa inbox atau folder spam.
                </div>

                <form action="{{ route('mahasiswa.profil.verify-otp') }}"
                      method="POST"
                      class="profile-form">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label">Kode Verifikasi OTP</label>
                        <input type="text"
                               name="otp"
                               class="form-control text-center"
                               placeholder="Masukkan 6 digit OTP"
                               inputmode="numeric"
                               maxlength="6"
                               pattern="[0-9]{6}"
                               autocomplete="one-time-code"
                               required>
                    </div>

                    <button type="submit"
                            class="btn w-100 py-3 fw-semibold"
                            style="background: var(--bronze); color: #111315; border-radius: 8px;">
                        Verifikasi dan Hubungkan Akun
                        <i class="bi bi-shield-check ms-2"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="small mb-2" style="color: var(--text-muted);">
                        Tidak menerima kode OTP?
                    </p>

                    <form action="{{ route('mahasiswa.profil.store') }}" method="POST">
                        @csrf
                        <input type="hidden"
                                name="nim"
                                value="{{ $pendingNim }}">

                        <button type="submit"
                                class="btn btn-link text-decoration-none"
                                style="color: var(--bronze-light);">
                            Minta OTP kembali
                        </button>
                    </form>
                </div>

            @else

                <form action="{{ route('mahasiswa.profil.store') }}"
                      method="POST"
                      class="profile-form">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="{{ old('nama', auth()->user()->name) }}"
                               maxlength="120"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text"
                               name="nim"
                               class="form-control"
                               value="{{ old('nim') }}"
                               maxlength="20"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Program Studi / Jurusan</label>
                        <input type="text"
                               name="jurusan"
                               class="form-control"
                               value="{{ old('jurusan') }}"
                               maxlength="100"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Nomor HP</label>
                        <input type="tel"
                               name="no_hp"
                               class="form-control"
                               value="{{ old('no_hp') }}"
                               maxlength="20"
                               required>
                    </div>

                    <div class="p-3 mb-4 rounded-3 profile-info">
                        <i class="bi bi-shield-lock me-2"
                           style="color: var(--bronze-light);"></i>
                        Jika NIM belum terdaftar, profil baru akan dibuat.
                        Jika NIM sudah terdaftar, sistem akan meminta verifikasi OTP.
                    </div>

                    <button type="submit"
                            class="btn w-100 py-3 fw-semibold"
                            style="background: var(--bronze); color: #111315; border-radius: 8px;">
                        Lanjutkan
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>

            @endif

        </div>
    </div>
</section>

@endsection
