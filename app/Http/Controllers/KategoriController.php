<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Models\Barang;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::withCount('barang')
            ->orderBy('id_kategori', 'desc');

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where('nama_kategori', 'like', "%{$keyword}%");
        }

        $kategoris = $query->paginate(10)->withQueryString();

        // Statistik
        $totalBarang = Barang::count();

        return view('kategori.index', compact(
            'kategoris',
            'totalBarang'
        ));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:60|unique:kategori,nama_kategori',
        ]);

        Kategori::create($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

public function edit(Kategori $kategori)
{
    return view('kategori.edit', compact('kategori'));
}

public function update(Request $request, Kategori $kategori)
{
    $validated = $request->validate([
        'nama_kategori' => 'required|string|max:60|unique:kategori,nama_kategori,' . $kategori->id_kategori . ',id_kategori',
    ]);

    $kategori->update($validated);

    return redirect()
        ->route('kategori.index')
        ->with('success', 'Kategori berhasil diperbarui.');
}

public function destroy(Kategori $kategori)
{
    // Periksa apakah kategori masih digunakan oleh barang
    if ($kategori->barang()->exists()) {
        return redirect()
            ->route('kategori.index')
            ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang.');
    }

    $kategori->delete();

    return redirect()
        ->route('kategori.index')
        ->with('success', 'Kategori berhasil dihapus.');
}

}