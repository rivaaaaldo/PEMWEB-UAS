<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\LogStatusTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['barang', 'peminjam']);

        // Fitur pencarian
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->whereHas('peminjam', function ($subQuery) use ($search) {
                    $subQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                })
                ->orWhereHas('barang', function ($subQuery) use ($search) {
                    $subQuery->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('kode_aset', 'like', "%{$search}%");
                })
                ->orWhere('status', 'like', "%{$search}%");
            });
        }

        // Urutkan transaksi terbaru
        $transaksis = $query
            ->orderBy('id_transaksi', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
{
    $barangs = Barang::where('status_aktif', 1)
        ->where('kondisi', 'baik')
        ->orderBy('nama_barang')
        ->get();

    $peminjams = Peminjam::orderBy('nama')->get();

    return view('transaksi.create', compact('barangs', 'peminjams'));
}

    public function store(Request $request)
{
    // Validasi input formulir
    $validated = $request->validate([
        'id_peminjam' => 'required|exists:peminjam,id_peminjam',
        'id_barang' => 'required|exists:barang,id_barang',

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
        'id_peminjam.required' => 'Nama peminjam wajib dipilih.',
        'id_barang.required' => 'Barang wajib dipilih.',
        'tanggal_ambil.required' => 'Tanggal pengambilan wajib diisi.',
        'tanggal_ambil.after_or_equal' => 'Tanggal pengambilan tidak boleh sebelum hari ini.',
        'jam_ambil.required' => 'Jam pengambilan wajib dipilih.',
        'tanggal_kembali.required' => 'Tanggal pengembalian wajib diisi.',
        'tanggal_kembali.after_or_equal' => 'Tanggal pengembalian tidak boleh sebelum tanggal pengambilan.',
        'jam_kembali.required' => 'Jam pengembalian wajib dipilih.',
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
                'tanggal_kembali' => 'Waktu pengembalian harus setelah waktu pengambilan.'
            ])
            ->withInput();
    }

    // Pastikan barang masih aktif dan kondisinya baik
    $barang = Barang::where('id_barang', $validated['id_barang'])
        ->where('status_aktif', 1)
        ->where('kondisi', 'baik')
        ->first();

    if (!$barang) {
        return back()
            ->withErrors([
                'id_barang' => 'Barang tidak tersedia atau kondisinya tidak layak dipinjam.'
            ])
            ->withInput();
    }
    // Periksa apakah barang sudah memiliki jadwal peminjaman yang bentrok
    $bentrok = Transaksi::where('id_barang', $validated['id_barang'])
        ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
        ->where('waktu_ambil', '<', $waktuKembali)
        ->where('waktu_kembali', '>', $waktuAmbil)
        ->exists();

    if ($bentrok) {
        return back()
            ->withErrors([
                'id_barang' => 'Barang sudah memiliki jadwal peminjaman pada waktu tersebut. Silakan pilih waktu atau barang lain.'
            ])
            ->withInput();
    }

    // Simpan transaksi dan riwayat status
    DB::transaction(function () use ($validated, $waktuAmbil, $waktuKembali) {

        $transaksi = Transaksi::create([
            'id_peminjam' => $validated['id_peminjam'],
            'id_barang' => $validated['id_barang'],
            'waktu_ambil' => $waktuAmbil,
            'waktu_kembali' => $waktuKembali,
            'status' => 'menunggu',
        ]);

        LogStatusTransaksi::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'status_lama' => null,
            'status_baru' => 'menunggu',
            'aktor' => 'Admin',
            'waktu_ubah' => now(),
        ]);
    });

    return redirect()
        ->route('transaksi.index')
        ->with('success', 'Transaksi berhasil ditambahkan.');
}
    public function edit($id)
{
    $transaksi = Transaksi::with(['barang', 'peminjam'])
        ->findOrFail($id);

    if (!in_array($transaksi->status, ['menunggu', 'disetujui'])) {
        return redirect()
            ->route('transaksi.index')
            ->with('error', 'Transaksi ini tidak dapat diedit karena statusnya sudah tidak memungkinkan.');
    }

    $barangs = Barang::where(function ($query) use ($transaksi) {
        $query->where(function ($subQuery) {
            $subQuery->where('status_aktif', 1)
                ->where('kondisi', 'baik');
        })
        ->orWhere('id_barang', $transaksi->id_barang);
})
        ->orderBy('nama_barang')
        ->get();

    $peminjams = Peminjam::orderBy('nama')->get();

    return view('transaksi.edit', compact(
        'transaksi',
        'barangs',
        'peminjams'
    ));
}

    public function update(Request $request, $id)
{
    $transaksi = Transaksi::findOrFail($id);

    if (!in_array($transaksi->status, ['menunggu', 'disetujui'])) {
        return redirect()
            ->route('transaksi.index')
            ->with('error', 'Transaksi ini tidak dapat diedit karena statusnya sudah tidak memungkinkan.');
    }

    // Validasi input
    $validated = $request->validate([
        'id_peminjam' => 'required|exists:peminjam,id_peminjam',
        'id_barang' => 'required|exists:barang,id_barang',

        'tanggal_ambil' => 'required|date_format:Y-m-d',
        'jam_ambil' => [
            'required',
            'regex:/^((0[89]|1[0-6]):(00|15|30|45)|17:00)$/'
        ],

        'tanggal_kembali' => 'required|date_format:Y-m-d',
        'jam_kembali' => [
            'required',
            'regex:/^((0[89]|1[0-6]):(00|15|30|45)|17:00)$/'
        ],
    ]);

    // Gabungkan tanggal dan jam
    $waktuAmbil = $validated['tanggal_ambil'] . ' ' . $validated['jam_ambil'] . ':00';

    $waktuKembali = $validated['tanggal_kembali'] . ' ' . $validated['jam_kembali'] . ':00';

    // Validasi urutan waktu
    if (strtotime($waktuKembali) <= strtotime($waktuAmbil)) {
        return back()
            ->withErrors([
                'tanggal_kembali' => 'Waktu pengembalian harus setelah waktu pengambilan.'
            ])
            ->withInput();
    }

    // Periksa kelayakan barang
    $barang = Barang::where('id_barang', $validated['id_barang'])
        ->where('status_aktif', 1)
        ->where('kondisi', 'baik')
        ->first();

    // Barang lama tetap boleh digunakan jika masih merupakan barang transaksi ini
    if (!$barang && $validated['id_barang'] != $transaksi->id_barang) {
        return back()
            ->withErrors([
                'id_barang' => 'Barang tidak tersedia atau kondisinya tidak layak dipinjam.'
            ])
            ->withInput();
    }

    // Periksa bentrok jadwal, kecuali transaksi yang sedang diedit
    $bentrok = Transaksi::where('id_barang', $validated['id_barang'])
        ->where('id_transaksi', '!=', $transaksi->id_transaksi)
        ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
        ->where('waktu_ambil', '<', $waktuKembali)
        ->where('waktu_kembali', '>', $waktuAmbil)
        ->exists();

    if ($bentrok) {
        return back()
            ->withErrors([
                'id_barang' => 'Barang sudah memiliki jadwal peminjaman pada waktu tersebut.'
            ])
            ->withInput();
    }

    // Simpan perubahan
    $transaksi->update([
        'id_peminjam' => $validated['id_peminjam'],
        'id_barang' => $validated['id_barang'],
        'waktu_ambil' => $waktuAmbil,
        'waktu_kembali' => $waktuKembali,
    ]);

    return redirect()
        ->route('transaksi.index')
        ->with('success', 'Transaksi berhasil diperbarui.');
}

    public function updateStatus(Request $request, $id)
{
    $transaksi = Transaksi::findOrFail($id);

    $validated = $request->validate([
        'status' => 'required|in:disetujui,ditolak,dibatalkan,dipinjam,selesai',
    ]);

    $statusLama = $transaksi->status;
    $statusBaru = $validated['status'];

    // Aturan perpindahan status
    $alurStatus = [
        'menunggu' => ['disetujui', 'ditolak', 'dibatalkan'],
        'disetujui' => ['dipinjam', 'dibatalkan'],
        'dipinjam' => ['selesai'],
        'ditolak' => [],
        'dibatalkan' => [],
        'selesai' => [],
    ];

    if (!in_array($statusBaru, $alurStatus[$statusLama] ?? [])) {
        return back()->with(
            'error',
            'Perubahan status tidak diperbolehkan.'
        );
    }

    DB::transaction(function () use (
        $transaksi,
        $statusLama,
        $statusBaru
    ) {
        $transaksi->update([
            'status' => $statusBaru,
        ]);

        LogStatusTransaksi::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'status_lama' => $statusLama,
            'status_baru' => $statusBaru,
            'aktor' => 'Admin',
            'waktu_ubah' => now(),
        ]);
    });

    return redirect()
        ->route('transaksi.index')
        ->with('success', 'Status transaksi berhasil diperbarui.');
}
    public function riwayat($id)
{
    $transaksi = Transaksi::with([
        'barang',
        'peminjam',
        'logStatus'
    ])->findOrFail($id);

    $riwayat = $transaksi->logStatus
        ->sortBy('waktu_ubah')
        ->values();

    return view('transaksi.riwayat', compact(
        'transaksi',
        'riwayat'
    ));
}
}