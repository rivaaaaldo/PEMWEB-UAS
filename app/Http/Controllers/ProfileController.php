<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ProfileController extends Controller
{
    public function create()
    {
        $user = auth()->user();

        if ($user->id_peminjam) {
            return redirect()->route('mahasiswa.beranda');
        }

        $otpData = Cache::get('profile_link_otp_' . $user->id);

        $otpPending = $otpData !== null;
        $pendingNim = $otpData['nim'] ?? '';

        return view('mahasiswa.profil', compact(
            'otpPending',
            'pendingNim'
        ));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->id_peminjam) {
            return redirect()->route('mahasiswa.beranda');
        }

        // Validasi NIM terlebih dahulu.
        $request->validate([
            'nim' => ['required', 'string', 'max:20'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
        ]);

        // Periksa apakah NIM sudah ada.
        $peminjamLama = Peminjam::where('nim', $request->nim)->first();

        /*
         * KONDISI 1:
         * NIM sudah terdaftar.
         * Kirim OTP ke email Google yang sedang login.
         */
        if ($peminjamLama) {
            $email = $user->email;

            if (!$email) {
                return back()->with('error', 'Email akun Google tidak ditemukan.');
            }

            $cooldownKey = 'profile_otp_cooldown_' . $user->id;
            $otpKey = 'profile_link_otp_' . $user->id;

            // Batasi permintaan OTP: satu kali setiap 60 detik.
            if (!Cache::add($cooldownKey, true, now()->addSeconds(60))) {
                return back()
                    ->withInput()
                    ->with('error', 'Tunggu 60 detik sebelum meminta OTP lagi.');
            }

            $otp = (string) random_int(100000, 999999);

            Cache::put($otpKey, [
                'nim' => $request->nim,
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(5)->timestamp,
            ], now()->addMinutes(5));

            try {
                Mail::raw(
                    "Kode OTP penautan akun PEMWEB-UAS Anda adalah: {$otp}\n\n"
                    . "Kode berlaku selama 5 menit. Jangan berikan kode ini kepada siapa pun.",
                    function ($message) use ($email) {
                        $message->to($email)
                            ->subject('Kode OTP Penautan Akun PEMWEB-UAS');
                    }
                );
            } catch (\Throwable $e) {
                Cache::forget($otpKey);
                Cache::forget($cooldownKey);

                return back()
                    ->withInput()
                    ->with('error', 'Email OTP gagal dikirim. Periksa koneksi dan konfigurasi email.');
            }

            return redirect()
                ->route('mahasiswa.profil.create')
                ->with('otp_sent', true)
                ->with('success', 'Kode OTP berhasil dikirim ke email Google Anda.');
        }

        /*
         * KONDISI 2:
         * NIM belum terdaftar.
         * Buat profil mahasiswa baru.
         */
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'jurusan' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
        ]);

        $validated['nim'] = $request->nim;

        DB::transaction(function () use ($validated, $user) {
            $peminjam = Peminjam::create($validated);

            $user->id_peminjam = $peminjam->id_peminjam;
            $user->save();
        });

        return redirect()
            ->route('mahasiswa.beranda')
            ->with('success', 'Profil mahasiswa berhasil dilengkapi.');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        $user = auth()->user();
        $otpKey = 'profile_link_otp_' . $user->id;

        $otpData = Cache::get($otpKey);

        if (!$otpData || now()->timestamp > $otpData['expires_at']) {
            Cache::forget($otpKey);

            return back()->with('error', 'Kode OTP sudah kedaluwarsa. Silakan minta OTP baru.');
        }

        if ($otpData['attempts'] >= 5) {
            Cache::forget($otpKey);

            return back()->with('error', 'Batas percobaan OTP sudah habis. Silakan minta OTP baru.');
        }

        if (!Hash::check($request->otp, $otpData['otp_hash'])) {
            $otpData['attempts']++;

            if ($otpData['attempts'] >= 5) {
                Cache::forget($otpKey);

                return back()->with('error', 'OTP salah 5 kali. Silakan minta OTP baru.');
            }

            $remainingSeconds = max(
                1,
                $otpData['expires_at'] - now()->timestamp
            );

            Cache::put($otpKey, $otpData, now()->addSeconds($remainingSeconds));

            return back()->with(
                'error',
                'Kode OTP salah. Sisa percobaan: ' . (5 - $otpData['attempts'])
            );
        }

        // OTP benar. Hubungkan akun dengan data peminjam lama.
        $berhasil = DB::transaction(function () use ($user, $otpData) {
            $peminjam = Peminjam::where('nim', $otpData['nim'])
                ->lockForUpdate()
                ->first();

            if (!$peminjam || $user->fresh()->id_peminjam) {
                return false;
            }

            // Lepaskan akun Google lama jika data sudah tertaut.
            $akunLama = User::where('id_peminjam', $peminjam->id_peminjam)
                ->lockForUpdate()
                ->first();

            if ($akunLama && $akunLama->id !== $user->id) {
                $akunLama->id_peminjam = null;
                $akunLama->save();
            }

            // Hubungkan akun Google yang sedang login.
            $user->id_peminjam = $peminjam->id_peminjam;
            $user->save();

            return true;
        });

        Cache::forget($otpKey);

        if (!$berhasil) {
            return back()->with(
                'error',
                'Penautan akun gagal. Data peminjam tidak ditemukan atau akun sudah terhubung.'
            );
        }

        Cache::forget('profile_otp_cooldown_' . $user->id);

        return redirect()
            ->route('mahasiswa.beranda')
            ->with('success', 'Akun Google berhasil ditautkan dengan data peminjam lama.');
    }
}