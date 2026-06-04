<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MasterData\KategoriPrestasi;
use App\Models\MasterData\Prestasi;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Prestasi::with('kategori');

        // Filter berdasarkan kategori
        if ($request->filled('nama_kategori')) {
            $query->whereHas('kategori', function($q) use ($request) {
                $q->where('nama_kategori', $request->nama_kategori);
            });
        }

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where('nama_prestasi', 'LIKE', '%' . $request->search . '%');
        }

        $prestasi = $query->orderBy('nama_prestasi', 'desc')->paginate(10);
        $kategoriList = KategoriPrestasi::orderBy('nama_kategori')->get();

        return view('master-data.prestasi.index', compact('prestasi', 'kategoriList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master-data.prestasi.create', [
            'kategoriList' => KategoriPrestasi::orderBy('nama_kategori')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_prestasi,id',
            'nama_prestasi' => 'required|string|max:255',
            'point' => 'required|integer|min:0|max:100',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        Prestasi::create([
            'kategori_id' => $request->kategori_id,
            'nama_prestasi' => $request->nama_prestasi,
            'point' => $request->point,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('master-data.prestasi.index')
                         ->with('success', 'Prestasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prestasi $prestasi)
    {
        return view('master-data.prestasi.show', compact('prestasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestasi $prestasi)
    {
        return view('master-data.prestasi.edit', [
            'prestasi' => $prestasi,
            'kategoriList' => KategoriPrestasi::orderBy('nama_kategori')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prestasi $prestasi)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_prestasi,id',
            'nama_prestasi' => 'required|string|max:255',
            'point' => 'required|integer|min:0|max:100',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        $prestasi->update($request->all());

        return redirect()->route('master-data.prestasi.index')
        ->with('success', 'Prestasi berhasil diperbarui.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestasi $prestasi)
    {
        $prestasi->delete();

        return redirect()->route('master-data.prestasi.index')
        ->with('success', 'Prestasi berhasil dihapus.');
    }
}
