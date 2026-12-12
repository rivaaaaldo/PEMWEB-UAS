@extends('layouts.mahasiswa')

@section('title', 'Pengajuan Peminjaman')

@section('content')

<section class="form-section">
    <div class="container">

        <a href="{{ route('mahasiswa.detail', $barang->id_barang) }}"
           class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Detail Barang
        </a>

        <div class="form-heading">
            <span class="detail-label">BORROWING REQUEST</span>
            <h1>Pengajuan Peminjaman</h1>
            <p>Lengkapi informasi berikut untuk mengajukan peminjaman peralatan laboratorium.</p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="selected-item">
                    <div class="selected-image">
                        @if($barang->foto_barang)
                            <img src="{{ asset('storage/' . $barang->foto_barang) }}"
                                 alt="{{ $barang->nama_barang }}"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="image-fallback" style="display:none;">
                                <i class="bi bi-box-seam"></i>
                            </div>
                        @else
                            <div class="image-fallback">
                                <i class="bi bi-box-seam"></i>
                            </div>
                        @endif
                    </div>

                    <div class="selected-body">
                        <span class="detail-label">SELECTED EQUIPMENT</span>
                        <h4>{{ $barang->nama_barang }}</h4>

                        <div class="selected-meta">
                            <span>Kode Aset</span>
                            <strong>{{ $barang->kode_aset }}</strong>
                        </div>

                        <div class="selected-meta">
                            <span>Kategori</span>
                            <strong>{{ $barang->relasiKategori->nama_kategori ?? '-' }}</strong>
                        </div>

                        <div class="selected-meta">
                            <span>Kondisi</span>
                            <strong>{{ ucfirst($barang->kondisi) }}</strong>
                        </div>
                    </div>
                </div>

                <div class="form-notice">
                    <i class="bi bi-info-circle"></i>
                    <p>Pengajuan akan berstatus menunggu sampai diproses oleh admin laboratorium.</p>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="request-card">

                    <form action="{{ route('mahasiswa.pengajuan.store', $barang->id_barang) }}" method="POST">
                        @csrf

                        @if(session('error'))
                            <div class="alert alert-danger mb-4">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger mb-4">
                                <strong>Pengajuan belum dapat dikirim.</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        
                        <div class="form-block">
                            <h5><span>01</span> Identitas Peminjam</h5>
                            <p class="form-description">
                                Identitas berikut diambil otomatis dari profil akun Google Anda.
                            </p>

                            @php
                                $peminjam = auth()->user()->peminjam;
                            @endphp

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control"
                                        value="{{ $peminjam->nama }}" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">NIM</label>
                                    <input type="text" class="form-control"
                                        value="{{ $peminjam->nim }}" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Program Studi / Jurusan</label>
                                    <input type="text" class="form-control"
                                        value="{{ $peminjam->jurusan }}" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Nomor HP</label>
                                    <input type="text" class="form-control"
                                        value="{{ $peminjam->no_hp }}" readonly>
                                </div>
                            </div>

                            <div class="schedule-hint mt-3">
                                <i class="bi bi-shield-check me-1"></i>
                                Identitas terhubung dengan akun Google yang sedang login.
                            </div>
                        </div>


                        <div class="form-divider"></div>

                        <div class="form-block">
                            <h5><span>02</span> Jadwal Peminjaman</h5>
                            <p class="form-description">Tentukan waktu mulai dan selesai peminjaman.</p>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date" class="form-control" 
                                            value="{{ old('tanggal_ambil') }}"
                                           name="tanggal_ambil" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Selesai</label>
                                    <input type="date" class="form-control"
                                            value="{{ old('tanggal_kembali') }}"
                                           name="tanggal_kembali" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Jam Mulai</label>
                                    <select name="jam_ambil" class="form-select" required>
                                        <option value="">Pilih jam mulai</option>
                                        @for($jam = 8; $jam <= 17; $jam++)
                                            @for($menit = 0; $menit < 60; $menit += 15)
                                                @if($jam < 17 || $menit == 0)
                                                    @php
                                                        $waktu = sprintf('%02d:%02d', $jam, $menit);
                                                    @endphp
                                                    <option value="{{ $waktu }}"
                                                        {{ old('jam_ambil') == $waktu ? 'selected' : '' }}>
                                                        {{ $waktu }}
                                                    </option>
                                                @endif
                                            @endfor
                                        @endfor
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Jam Selesai</label>
                                    <select name="jam_kembali" class="form-select" required>
                                        <option value="">Pilih jam selesai</option>
                                        @for($jam = 8; $jam <= 17; $jam++)
                                            @for($menit = 0; $menit < 60; $menit += 15)
                                                @if($jam < 17 || $menit == 0)
                                                    @php
                                                        $waktu = sprintf('%02d:%02d', $jam, $menit);
                                                    @endphp
                                                    <option value="{{ $waktu }}"
                                                        {{ old('jam_kembali') == $waktu ? 'selected' : '' }}>
                                                        {{ $waktu }}
                                                    </option>
                                                @endif
                                            @endfor
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            <div class="schedule-hint">
                                <i class="bi bi-clock"></i>
                                Jam operasional peminjaman: 08.00–17.00 WIB.
                            </div>
                        </div>

                        <div class="form-divider"></div>

                        <div class="form-block">
                            <h5><span>03</span> Konfirmasi</h5>
                            <label class="confirmation-check">
                                <input type="checkbox" required>
                                <span>Saya menyatakan bahwa informasi yang diisi benar dan bersedia mengikuti ketentuan peminjaman laboratorium.</span>
                            </label>
                        </div>

                        <button type="submit" class="submit-request">
                            Kirim Pengajuan
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
.form-section {
    padding: 50px 0 90px;
    color: var(--text-main);
}

.form-heading {
    margin-bottom: 35px;
}

.form-heading h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 48px;
    margin: 12px 0;
}

.form-heading p,
.form-description {
    color: var(--text-muted);
    font-size: 13px;
}

.selected-item,
.request-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 5px;
    overflow: hidden;
}

.selected-image {
    height: 220px;
    background: var(--bg-soft);
}

.selected-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.selected-body {
    padding: 23px;
}

.selected-body h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 27px;
    margin: 12px 0 20px;
}

.selected-meta {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 0;
    border-top: 1px solid rgba(255,255,255,.06);
    font-size: 12px;
}

.selected-meta span {
    color: var(--text-muted);
}

.selected-meta strong {
    font-weight: 500;
    text-align: right;
}

.form-notice {
    display: flex;
    gap: 12px;
    margin-top: 18px;
    padding: 17px;
    background: rgba(177,138,96,.08);
    border-left: 2px solid var(--bronze);
    color: var(--bronze-light);
    font-size: 12px;
    line-height: 1.7;
}

.form-notice p {
    margin: 0;
}

.request-card {
    padding: 30px;
}

.form-block h5 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-block h5 span {
    color: var(--bronze-light);
    margin-right: 12px;
    font-size: 12px;
    letter-spacing: 1px;
}

.form-description {
    margin-bottom: 23px;
}

.form-label {
    color: var(--text-muted);
    font-size: 12px;
    margin-bottom: 9px;
}

.form-control,
.form-select {
    background-color: var(--bg-soft);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 3px;
    color: var(--text-main);
    padding: 12px;
    font-size: 13px;
}

.form-control:focus,
.form-select:focus {
    background-color: var(--bg-soft);
    color: var(--text-main);
    border-color: var(--bronze);
    box-shadow: 0 0 0 2px rgba(177,138,96,.12);
}

.form-control::placeholder {
    color: #77736d;
}

.form-select option {
    background: var(--bg-card);
    color: var(--text-main);
}

.form-divider {
    height: 1px;
    background: var(--border-color);
    margin: 30px 0;
}

.schedule-hint {
    margin-top: 18px;
    color: var(--bronze-light);
    font-size: 12px;
}

.confirmation-check {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    color: var(--text-muted);
    font-size: 12px;
    line-height: 1.7;
}

.confirmation-check input {
    accent-color: var(--bronze);
    margin-top: 4px;
}

.submit-request {
    width: 100%;
    margin-top: 30px;
    padding: 15px;
    border: 0;
    background: var(--bronze);
    color: #111315;
    font-weight: 600;
    font-size: 13px;
    letter-spacing: .5px;
}

.submit-request:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.submit-hint {
    text-align: center;
    color: var(--text-muted);
    font-size: 11px;
    margin: 12px 0 0;
}

@media (max-width: 576px) {
    .form-heading h1 {
        font-size: 38px;
    }

    .request-card {
        padding: 20px;
    }
}
</style>
@endpush
