<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MasterData\KategoriPelanggaran;
use Illuminate\Http\Request;

class KategoriPelanggaranController extends Controller
{
    /**
     * Tampilkan daftar kategori pelanggaran
     */
    public function index()
    {
        $kategori = KategoriPelanggaran::withCount('pelanggaran')
            ->orderBy('nama_kategori')
            ->paginate(10);
        
        return view('master-data.kategori-pelanggaran.index', compact('kategori'));
    }

    /**
     * Tampilkan form tambah kategori
     */
    public function create()
    {
        return view('master-data.kategori-pelanggaran.create');
    }

    /**
     * Simpan data kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori_pelanggaran|max:100',
            'deskripsi' => 'nullable',
        ]);

        KategoriPelanggaran::create($request->all());

        return redirect()->route('master-data.kategori-pelanggaran.index')
            ->with('success', 'Kategori pelanggaran berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail kategori
     */
    public function show(KategoriPelanggaran $kategoriPelanggaran)
    {
        return view('master-data.kategori-pelanggaran.show', compact('kategoriPelanggaran'));
    }

    /**
     * Tampilkan form edit kategori
     */
    public function edit(KategoriPelanggaran $kategoriPelanggaran)
    {
        return view('master-data.kategori-pelanggaran.edit', compact('kategoriPelanggaran'));
    }

    /**
     * Update data kategori
     */
    public function update(Request $request, KategoriPelanggaran $kategoriPelanggaran)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategori_pelanggaran,nama_kategori,' . $kategoriPelanggaran->id,
            'deskripsi' => 'nullable',
        ]);

        $kategoriPelanggaran->update($request->all());

        return redirect()->route('master-data.kategori-pelanggaran.index')
            ->with('success', 'Kategori pelanggaran berhasil diperbarui.');
    }

    /**
     * Hapus kategori
     */
    public function destroy(KategoriPelanggaran $kategoriPelanggaran)
    {
        if ($kategoriPelanggaran->pelanggaran()->exists()) {
            return redirect()->route('master-data.kategori-pelanggaran.index')
                ->with('error', 'Kategori masih memiliki data pelanggaran.');
        }

        $kategoriPelanggaran->delete();

        return redirect()->route('master-data.kategori-pelanggaran.index')
            ->with('success', 'Kategori pelanggaran berhasil dihapus.');
    }
}