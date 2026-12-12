<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('relasiKategori')
            ->orderBy('id_barang', 'desc');

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama_barang', 'like', "%{$keyword}%")
                    ->orWhere('kode_aset', 'like', "%{$keyword}%");
            });
        }

        $barangs = $query->paginate(10)->withQueryString();

        // Statistik barang
        $totalBarang = Barang::count();
        $barangAktif = Barang::where('status_aktif', 1)->count();
        $barangNonaktif = Barang::where('status_aktif', 0)->count();

        return view('barang.index', compact(
            'barangs',
            'totalBarang',
            'barangAktif',
            'barangNonaktif'
        ));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_aset' => 'required|string|max:30|unique:barang,kode_aset',
            'nama_barang' => 'required|string|max:120',
            'id_kategori' => 'nullable|exists:kategori,id_kategori',
            'kondisi' => 'required|in:baik,rusak ringan,rusak berat',
            'status_aktif' => 'required|boolean',
        ]);

        $kategori = !empty($validated['id_kategori'])
            ? Kategori::findOrFail($validated['id_kategori'])
            : null;

        $validated['kategori'] = $kategori?->nama_kategori;

        Barang::create($validated);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    
public function edit(Barang $barang)
{
    $kategoris = Kategori::orderBy('nama_kategori')->get();

    return view('barang.edit', compact('barang', 'kategoris'));
}

public function update(Request $request, Barang $barang)
{
    $validated = $request->validate([
        'kode_aset' => 'required|string|max:30|unique:barang,kode_aset,' . $barang->id_barang . ',id_barang',
        'nama_barang' => 'required|string|max:120',
        'id_kategori' => 'nullable|exists:kategori,id_kategori',
        'kondisi' => 'required|in:baik,rusak ringan,rusak berat',
        'status_aktif' => 'required|boolean',
    ]);

    $kategori = !empty($validated['id_kategori'])
        ? Kategori::findOrFail($validated['id_kategori'])
        : null;

    $validated['kategori'] = $kategori?->nama_kategori;

    $barang->update($validated);

    return redirect()
        ->route('barang.index')
        ->with('success', 'Data barang berhasil diperbarui.');
}

public function destroy(Barang $barang)
{
    // Periksa apakah barang pernah digunakan dalam transaksi
    if ($barang->transaksi()->exists()) {
        return redirect()
            ->route('barang.index')
            ->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
    }

    $barang->delete();

    return redirect()
        ->route('barang.index')
        ->with('success', 'Barang berhasil dihapus.');
}

}
