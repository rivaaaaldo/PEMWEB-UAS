<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\LogStatusTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function beranda()
    {
        $totalBarang = Barang::where('status_aktif', 1)->count();

        $totalKategori = Kategori::count();

        $barangTerbaru = Barang::with('relasiKategori')
            ->where('status_aktif', 1)
            ->latest('id_barang')
            ->take(4)
            ->get();

        return view('mahasiswa.beranda', compact(
            'totalBarang',
            'totalKategori',
            'barangTerbaru'
        ));
    }

    public function katalog(Request $request)
    {
        $query = Barang::with('relasiKategori')
            ->where('status_aktif', 1);

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama_barang', 'like', "%{$keyword}%")
                    ->orWhere('kode_aset', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $barangs = $query
            ->orderBy('nama_barang')
            ->paginate(12)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('mahasiswa.katalog', compact(
            'barangs',
            'kategoris'
        ));
    }

    public function detail(Barang $barang)
    {
        abort_unless($barang->status_aktif, 404);

        $barang->load('relasiKategori');

        return view('mahasiswa.detail', compact('barang'));
    }

    public function pengajuan(Barang $barang)
    {
        // Pastikan mahasiswa sudah melengkapi profil
        if (!auth()->user()->peminjam) {
            return redirect()->route('mahasiswa.profil.create')
                ->with('error', 'Lengkapi profil mahasiswa terlebih dahulu.');
        }

        abort_unless(
            $barang->status_aktif == 1 &&
            strtolower(trim($barang->kondisi ?? '')) === 'baik',
            404
        );

        return view('mahasiswa.pengajuan', compact('barang'));
    }

    public function storePengajuan(Request $request, Barang $barang)
    {
        // Ambil identitas dari akun yang sedang login
        $peminjam = $request->user()->peminjam;

        if (!$peminjam) {
            return redirect()->route('mahasiswa.profil.create')
                ->with('error', 'Lengkapi profil mahasiswa terlebih dahulu.');
        }

        // Validasi jadwal peminjaman
        $validated = $request->validate([
            'tanggal_ambil' => 'required|date_format:Y-m-d|after_or_equal:today',
            'jam_ambil' => [
                'required',
                'regex:/^((0[89]|1[0-6]):(00|15|30|45)|17:00)$/'
            ],

            'tanggal_kembali' => 'required|date_format:Y-m-d|after_or_equal:tanggal_ambil',
            'jam_kembali' => [
                'required',
                'regex:/^((0[89]|1[0-6]):(00|15|30|45)|17:00)$/'
            ],
        ], [
            'tanggal_ambil.required' => 'Tanggal pengambilan wajib diisi.',
            'tanggal_ambil.after_or_equal' => 'Tanggal pengambilan tidak boleh sebelum hari ini.',
            'tanggal_kembali.after_or_equal' => 'Tanggal pengembalian tidak boleh sebelum tanggal pengambilan.',
            'jam_ambil.regex' => 'Jam pengambilan harus antara 08.00 sampai 17.00 dengan interval 15 menit.',
            'jam_kembali.regex' => 'Jam pengembalian harus antara 08.00 sampai 17.00 dengan interval 15 menit.',
        ]);

        // Gabungkan tanggal dan jam
        $waktuAmbil = $validated['tanggal_ambil'] . ' ' . $validated['jam_ambil'] . ':00';

        $waktuKembali = $validated['tanggal_kembali'] . ' ' . $validated['jam_kembali'] . ':00';

        // Pastikan waktu pengembalian setelah waktu pengambilan
        if (strtotime($waktuKembali) <= strtotime($waktuAmbil)) {
            return back()
                ->withErrors([
                    'jam_kembali' => 'Waktu pengembalian harus setelah waktu pengambilan.'
                ])
                ->withInput();
        }

        // Pastikan barang masih aktif dan kondisinya baik
        $barangTersedia = Barang::where('id_barang', $barang->id_barang)
            ->where('status_aktif', 1)
            ->where('kondisi', 'baik')
            ->exists();

        if (!$barangTersedia) {
            return back()
                ->withErrors([
                    'barang' => 'Barang tidak tersedia atau kondisinya tidak layak dipinjam.'
                ])
                ->withInput();
        }

        // Periksa bentrok jadwal
        $bentrok = Transaksi::where('id_barang', $barang->id_barang)
            ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
            ->where('waktu_ambil', '<', $waktuKembali)
            ->where('waktu_kembali', '>', $waktuAmbil)
            ->exists();

        if ($bentrok) {
            return back()
                ->withErrors([
                    'jadwal' => 'Barang sudah memiliki jadwal peminjaman pada waktu tersebut. Silakan pilih waktu lain.'
                ])
                ->withInput();
        }

        // Simpan transaksi dan riwayat status
        DB::transaction(function () use (
            $peminjam,
            $barang,
            $waktuAmbil,
            $waktuKembali
        ) {
            $transaksi = Transaksi::create([
                'id_peminjam' => $peminjam->id_peminjam,
                'id_barang' => $barang->id_barang,
                'waktu_ambil' => $waktuAmbil,
                'waktu_kembali' => $waktuKembali,
                'status' => 'menunggu',
            ]);

            LogStatusTransaksi::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'status_lama' => null,
                'status_baru' => 'menunggu',
                'aktor' => 'Mahasiswa',
                'waktu_ubah' => now(),
            ]);
        });

        return redirect()
            ->route('mahasiswa.detail', $barang->id_barang)
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan sedang menunggu persetujuan admin.');
    }

    public function riwayat()
    {
        $peminjam = auth()->user()->peminjam;

        if (!$peminjam) {
            return redirect()->route('mahasiswa.profil.create')
                ->with('error', 'Lengkapi profil mahasiswa terlebih dahulu.');
        }

        $transaksis = Transaksi::with(['barang', 'logStatus'])
            ->where('id_peminjam', $peminjam->id_peminjam)
            ->orderByDesc('created_at')
            ->paginate(10);

        $totalPengajuan = Transaksi::where('id_peminjam', $peminjam->id_peminjam)
            ->count();

        $menunggu = Transaksi::where('id_peminjam', $peminjam->id_peminjam)
            ->where('status', 'menunggu')
            ->count();

        $disetujui = Transaksi::where('id_peminjam', $peminjam->id_peminjam)
            ->where('status', 'disetujui')
            ->count();

        $dipinjam = Transaksi::where('id_peminjam', $peminjam->id_peminjam)
            ->where('status', 'dipinjam')
            ->count();

        $ditolak = Transaksi::where('id_peminjam', $peminjam->id_peminjam)
            ->where('status', 'ditolak')
            ->count();

        $dibatalkan = Transaksi::where('id_peminjam', $peminjam->id_peminjam)
            ->where('status', 'dibatalkan')
            ->count();

        $selesai = Transaksi::where('id_peminjam', $peminjam->id_peminjam)
            ->where('status', 'selesai')
            ->count();

        return view('mahasiswa.riwayat', compact(
            'transaksis',
            'totalPengajuan',
            'menunggu',
            'disetujui',
            'dipinjam',
            'selesai',
            'ditolak',
            'dibatalkan'
        ));
    }

}
