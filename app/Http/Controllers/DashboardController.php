<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Peminjam;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $totalPeminjam = Peminjam::count();
        $totalTransaksi = Transaksi::count();

        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();
        $transaksiDipinjam = Transaksi::where('status', 'dipinjam')->count();

        $transaksiTerbaru = Transaksi::with(['barang', 'peminjam'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalBarang',
            'totalKategori',
            'totalPeminjam',
            'totalTransaksi',
            'transaksiMenunggu',
            'transaksiDipinjam',
            'transaksiTerbaru'
        ));
    }
}
