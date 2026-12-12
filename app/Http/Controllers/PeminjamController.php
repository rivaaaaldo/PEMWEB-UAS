<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeminjamController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjam::query();

        // Fitur pencarian
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }

        // Urutkan data terbaru
        $peminjams = $query
            ->orderBy('id_peminjam', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('peminjam.index', compact('peminjams'));
    }

    public function create()
    {
    return view('peminjam.create');
    }

    public function store(Request $request)
    {
    $validated = $request->validate([
        'nama' => 'required|string|max:120',
        'nim' => ['required','string','max:20',Rule::unique('peminjam', 'nim'),],
        'jurusan' => 'required|string|max:100',
        'no_hp' => 'required|string|max:20',
    ], [
        'nama.required' => 'Nama peminjam wajib diisi.',
        'nim.required' => 'NIM wajib diisi.',
        'nim.unique' => 'NIM sudah terdaftar.',
        'jurusan.required' => 'Jurusan wajib diisi.',
        'no_hp.required' => 'Nomor HP wajib diisi.',
    ]);

    Peminjam::create($validated);

    return redirect()
        ->route('peminjam.index')
        ->with('success', 'Data peminjam berhasil ditambahkan.');
}

public function edit(Peminjam $peminjam)
{
    return view('peminjam.edit', compact('peminjam'));
}

public function update(Request $request, Peminjam $peminjam)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:120',
        'nim' => ['required','string','max:20',Rule::unique('peminjam', 'nim')->ignore($peminjam->id_peminjam, 'id_peminjam'),],
        'jurusan' => 'required|string|max:100',
        'no_hp' => 'required|string|max:20',
    ], [
        'nama.required' => 'Nama peminjam wajib diisi.',
        'nim.required' => 'NIM wajib diisi.',
        'nim.unique' => 'NIM sudah digunakan peminjam lain.',
        'jurusan.required' => 'Jurusan wajib diisi.',
        'no_hp.required' => 'Nomor HP wajib diisi.',
    ]);

    $peminjam->update($validated);

    return redirect()
        ->route('peminjam.index')
        ->with('success', 'Data peminjam berhasil diperbarui.');
}


public function destroy(Peminjam $peminjam)
{
    if ($peminjam->transaksi()->exists()) {
        return redirect()
            ->route('peminjam.index')
            ->with('error', 'Peminjam tidak dapat dihapus karena memiliki riwayat transaksi.');
    }

    $peminjam->delete();

    return redirect()
        ->route('peminjam.index')
        ->with('success', 'Data peminjam berhasil dihapus.');
}

}
