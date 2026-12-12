<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // Mengarahkan mahasiswa ke halaman login Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Menerima respons dari Google
    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();

        // Pastikan email Google sudah terverifikasi
        if (!($googleUser->user['verified_email'] ?? false)) {
            return redirect()
                ->route('mahasiswa.beranda')
                ->with('error', 'Email Google belum terverifikasi.');
        }

        // Cari akun berdasarkan Google ID
        $user = User::where('google_id', $googleUser->getId())->first();

        if (!$user) {
            // Periksa apakah email sudah terdaftar
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user && $user->google_id) {
                abort(403, 'Email sudah terhubung dengan akun Google lain.');
            }

            if (!$user) {
                $user = new User();
            }
        }

        // Simpan identitas Google
        $user->name = $googleUser->getName();
        $user->email = $googleUser->getEmail();
        $user->google_id = $googleUser->getId();
        $user->email_verified_at = now();
        $user->save();

        // Buat sesi login
        Auth::login($user);
        request()->session()->regenerate();

        // Arahkan ke pengisian profil jika akun baru
        if (!$user->id_peminjam) {
            return redirect()->route('mahasiswa.profil.create');
        }

        return redirect()->route('mahasiswa.beranda')
            ->with('success', 'Berhasil login menggunakan Google.');
    }

    // Logout mahasiswa
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('mahasiswa.beranda')
            ->with('success', 'Berhasil logout.');
    }
}
