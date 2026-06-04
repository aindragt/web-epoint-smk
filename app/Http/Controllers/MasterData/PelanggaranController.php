<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MasterData\KategoriPelanggaran;
use App\Models\MasterData\Pelanggaran;
use Illuminate\Http\Request;

class PelanggaranController extends Controller
{
    /**
     * Tampilkan daftar pelanggaran
     */
    public function index(Request $request)
    {
        $query = Pelanggaran::with('kategori');

        if ($request->has('search') && !empty($request->search)) {
            $query->where('nama_pelanggaran', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kategori') && !empty($request->kategori)) {
            $query->where('kategori_id', $request->kategori);
        }

        $pelanggaran = $query->orderBy('nama_pelanggaran')->paginate(15);
        $kategoriList = KategoriPelanggaran::all();

        return view('master-data.pelanggaran.index', compact('pelanggaran', 'kategoriList'));
    }

    /**
     * Tampilkan form tambah pelanggaran
     */
    public function create()
    {
        $kategoriList = KategoriPelanggaran::all();
        return view('master-data.pelanggaran.create', compact('kategoriList'));
    }

    /**
     * Simpan data pelanggaran baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_pelanggaran,id',
            'nama_pelanggaran' => 'required|max:255',
            'point' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
        ]);

        Pelanggaran::create($request->all());

        return redirect()->route('master-data.pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail pelanggaran
     */
    public function show(Pelanggaran $pelanggaran)
    {
        return view('master-data.pelanggaran.show', compact('pelanggaran'));
    }

    /**
     * Tampilkan form edit pelanggaran
     */
    public function edit(Pelanggaran $pelanggaran)
    {
        $kategoriList = KategoriPelanggaran::all();
        return view('master-data.pelanggaran.edit', compact('pelanggaran', 'kategoriList'));
    }

    /**
     * Update data pelanggaran
     */
    public function update(Request $request, Pelanggaran $pelanggaran)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_pelanggaran,id',
            'nama_pelanggaran' => 'required|max:255',
            'point' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
        ]);

        $pelanggaran->update($request->all());

        return redirect()->route('master-data.pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    /**
     * Hapus pelanggaran
     */
    public function destroy(Pelanggaran $pelanggaran)
    {
        if ($pelanggaran->inputPelanggaran()->exists()) {
            return redirect()->route('master-data.pelanggaran.index')
                ->with('error', 'Pelanggaran sudah pernah digunakan.');
        }

        $pelanggaran->delete();

        return redirect()->route('master-data.pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil dihapus.');
    }
}