
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminAuthController;

// ==========================================
// AUTENTIKASI GOOGLE MAHASISWA
// ==========================================

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])
    ->name('auth.google');

Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])
    ->name('auth.google.callback');

Route::post('/mahasiswa/logout', [AuthController::class, 'logout'])
    ->name('mahasiswa.logout');

// ==========================================
// AUTENTIKASI ADMIN
// ==========================================

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('admin.auth')
    ->name('admin.logout');

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return redirect()->route('mahasiswa.beranda');
});

// ==========================================
// HALAMAN ADMIN (WAJIB LOGIN)
// ==========================================

Route::middleware('admin.auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data Barang
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::get('/barang/create', [BarangController::class, 'create'])
        ->name('barang.create');

    Route::post('/barang', [BarangController::class, 'store'])
        ->name('barang.store');

    Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])
        ->name('barang.edit');

    Route::put('/barang/{barang}', [BarangController::class, 'update'])
        ->name('barang.update');

    Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])
        ->name('barang.destroy');

    // Data Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/create', [KategoriController::class, 'create'])
        ->name('kategori.create');

    Route::post('/kategori', [KategoriController::class, 'store'])
        ->name('kategori.store');

    Route::get('/kategori/{kategori}/edit', [KategoriController::class, 'edit'])
        ->name('kategori.edit');

    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])
        ->name('kategori.update');

    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])
        ->name('kategori.destroy');

    // Data Peminjam
    Route::get('/peminjam', [PeminjamController::class, 'index'])
        ->name('peminjam.index');

    Route::get('/peminjam/create', [PeminjamController::class, 'create'])
        ->name('peminjam.create');

    Route::post('/peminjam', [PeminjamController::class, 'store'])
        ->name('peminjam.store');

    Route::get('/peminjam/{peminjam}/edit', [PeminjamController::class, 'edit'])
        ->name('peminjam.edit');

    Route::put('/peminjam/{peminjam}', [PeminjamController::class, 'update'])
        ->name('peminjam.update');

    Route::delete('/peminjam/{peminjam}', [PeminjamController::class, 'destroy'])
        ->name('peminjam.destroy');

    // Data Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    Route::get('/transaksi/create', [TransaksiController::class, 'create'])
        ->name('transaksi.create');

    Route::post('/transaksi', [TransaksiController::class, 'store'])
        ->name('transaksi.store');

    Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit'])
        ->name('transaksi.edit');

    Route::put('/transaksi/{id}', [TransaksiController::class, 'update'])
        ->name('transaksi.update');

    Route::patch('/transaksi/{id}/status', [TransaksiController::class, 'updateStatus'])
        ->name('transaksi.updateStatus');

    Route::get('/transaksi/{id}/riwayat', [TransaksiController::class, 'riwayat'])
        ->name('transaksi.riwayat');
});

// ==========================================
// FRONTEND MAHASISWA
// ==========================================

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {

    Route::get('/', [MahasiswaController::class, 'beranda'])
        ->name('beranda');

    Route::get('/katalog', [MahasiswaController::class, 'katalog'])
        ->name('katalog');

    Route::get('/barang/{barang}', [MahasiswaController::class, 'detail'])
        ->name('detail');

    // Halaman mahasiswa yang membutuhkan login Google
    Route::middleware('auth')->group(function () {

        Route::get('/profil', [ProfileController::class, 'create'])
            ->name('profil.create');

        Route::post('/profil', [ProfileController::class, 'store'])
            ->name('profil.store');

        Route::post('/profil/verifikasi-otp', [ProfileController::class, 'verifyOtp'])
            ->name('profil.verify-otp');

        Route::get('/pengajuan/{barang}', [MahasiswaController::class, 'pengajuan'])
            ->name('pengajuan');

        Route::post('/pengajuan/{barang}', [MahasiswaController::class, 'storePengajuan'])
            ->name('pengajuan.store');

        Route::get('/riwayat', [MahasiswaController::class, 'riwayat'])
            ->name('riwayat');
    });
});
