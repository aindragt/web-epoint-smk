<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MasterData\KategoriPrestasi;
use Illuminate\Http\Request;

class KategoriPrestasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = KategoriPrestasi::withCount('prestasi');

        if ($request->has('search') && !empty($request->search)) {
            $query->where('nama_kategori', 'like', '%' . $request->search . '%');
        }

        $kategori = $query->paginate(10);

        return view('master-data.kategori-prestasi.index', compact('kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master-data.kategori-prestasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_prestasi,nama_kategori',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        KategoriPrestasi::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);
        
        return redirect()->route('master-data.kategori-prestasi.index')
        ->with('success', 'Kategori prestasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('master-data.kategori-prestasi.show', [
            'kategoriPrestasi' => KategoriPrestasi::withCount('prestasi')->findOrFail($id)
        ]);
        
        // return view('master-data.kategori-prestasi.show', compact('kategoriPrestasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('master-data.kategori-prestasi.edit', [
            'kategori' => KategoriPrestasi::findOrFail($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kategori = KategoriPrestasi::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_prestasi,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('master-data.kategori-prestasi.index')
        ->with('success', 'Kategori prestasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori = KategoriPrestasi::findOrFail($id);
        $kategori->delete();

        return redirect()->route('master-data.kategori-prestasi.index')
        ->with('success', 'Kategori prestasi berhasil dihapus.');
    }
}
