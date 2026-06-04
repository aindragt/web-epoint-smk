<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MasterData\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TahunAjaranController extends Controller
{
    /**
     * Tampilkan daftar tahun ajaran
     */
    public function index()
    {
        $tahunAjaran = TahunAjaran::orderBy('created_at', 'desc')->paginate(10);
        return view('master-data.tahun-ajaran.index', compact('tahunAjaran'));
    }

    /**
     * Tampilkan form tambah tahun ajaran
     */
    public function create()
    {
        return view('master-data.tahun-ajaran.create');
    }

    /**
     * Simpan data tahun ajaran baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'semester' => 'required|in:Ganjil,Genap',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
        ]);
        // Validasi unique combination
        $request->validate([
            'nama' => [
                Rule::unique('tahun_ajaran')->where(function ($query) use ($request) {
                    return $query->where('semester', $request->semester);
                }),
            ],
        ], [
            'nama.unique' => 'Tahun ajaran :input semester ' . $request->semester . ' sudah ada.',
        ]);

        $data = $request->all();

        // Jika di-set sebagai aktif, nonaktifkan yang lain
        if ($request->has('is_aktif') && $request->is_aktif) {
            TahunAjaran::query()->update(['is_aktif' => false]);
            $data['is_aktif'] = true;
        } else {
            $data['is_aktif'] = false;
        }

        TahunAjaran::create($data);

        return redirect()->route('master-data.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail tahun ajaran
     */
    public function show(TahunAjaran $tahunAjaran)
    {
        return view('master-data.tahun-ajaran.show', compact('tahunAjaran'));
    }

    /**
     * Tampilkan form edit tahun ajaran
     */
    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('master-data.tahun-ajaran.edit', compact('tahunAjaran'));
    }

    /**
     * Update data tahun ajaran
     */
    public function update(Request $request, TahunAjaran $tahunAjaran)
    {
        $request->validate([
            'nama' => 'required|string|max:50,' . $tahunAjaran->id,
            'semester' => 'required|in:Ganjil,Genap',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
        ]);

        $request->validate([
            'nama' => [
                Rule::unique('tahun_ajaran')->where(function ($query) use ($request) {
                    return $query->where('semester', $request->semester);
                })->ignore($tahunAjaran->id),
            ],
        ], [
            'nama.unique' => 'Tahun ajaran :input semester ' . $request->semester . ' sudah ada.',
        ]);

        $data = $request->all();

        // Jika di-set sebagai aktif, nonaktifkan yang lain
        if ($request->has('is_aktif') && $request->is_aktif) {
            TahunAjaran::where('id', '!=', $tahunAjaran->id)->update(['is_aktif' => false]);
            $data['is_aktif'] = true;
        } else {
            $data['is_aktif'] = false;
        }

        $tahunAjaran->update($data);

        return redirect()->route('master-data.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    /**
     * Hapus tahun ajaran
     */
    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->is_aktif) {
            return redirect()->route('master-data.tahun-ajaran.index')
                ->with('error', 'Tahun ajaran aktif tidak dapat dihapus.');
        }

        if ($tahunAjaran->kelas()->exists()) {
            return redirect()->route('master-data.tahun-ajaran.index')
                ->with('error', 'Tahun ajaran masih memiliki data kelas.');
        }

        $tahunAjaran->delete();

        return redirect()->route('master-data.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    /**
     * Aktifkan tahun ajaran
     */
    public function activate(TahunAjaran $tahunAjaran)
    {
        TahunAjaran::setActive($tahunAjaran->id);

        return redirect()->route('master-data.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran ' . $tahunAjaran->nama . ' berhasil diaktifkan.');
    }
}