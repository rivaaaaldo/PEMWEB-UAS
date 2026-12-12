<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // Menampilkan halaman login admin
    public function showLogin()
    {
        if (session('admin_authenticated')) {
            return redirect()->route('dashboard');
        }

        return view('admin.login');
    }

    // Memproses login admin
    public function login(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $adminPassword = config('admin.password');

        if (!$adminPassword || !Hash::check($request->password, $adminPassword)) {
            return back()
                ->withErrors([
                    'password' => 'Password admin tidak sesuai.',
                ])
                ->onlyInput();
        }

        $request->session()->regenerate();

        $request->session()->put('admin_authenticated', true);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Login admin berhasil.');
    }

    // Logout admin
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('mahasiswa.beranda')
            ->with('success', 'Anda berhasil logout dari panel admin.');
    }
}