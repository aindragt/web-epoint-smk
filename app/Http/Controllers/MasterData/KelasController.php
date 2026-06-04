<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MasterData\Kelas;
use App\Models\MasterData\Jurusan;
use App\Models\MasterData\Guru;
use App\Models\MasterData\TahunAjaran;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Tampilkan daftar kelas
     */
    public function index(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::getActive();
        $tahunAjaranId = $request->get('tahun_ajaran', $tahunAjaranAktif?->id);

        $query = Kelas::with(['jurusan', 'tahunAjaran', 'waliKelas']);

        if ($tahunAjaranId) {
            $query->where('tahun_ajaran_id', $tahunAjaranId);
        }

        if ($request->has('jurusan') && !empty($request->jurusan)) {
            $query->where('jurusan_id', $request->jurusan);
        }

        if ($request->has('tingkat') && !empty($request->tingkat)) {
            $query->where('tingkat', $request->tingkat);
        }

        $kelas = $query->orderBy('tingkat')
                       ->orderBy('jurusan_id')
                       ->orderBy('rombel')
                       ->paginate(15);

        $tahunAjaranList = TahunAjaran::all();
        $jurusanList = Jurusan::all();
        $tingkatList = ['X', 'XI', 'XII'];

        return view('master-data.kelas.index', compact('kelas', 'tahunAjaranList', 'jurusanList', 'tingkatList'));
    }

    /**
     * Tampilkan form tambah kelas
     */
    public function create()
    {
        $jurusanList = Jurusan::all();
        $guruList = Guru::all();
        $tahunAjaranList = TahunAjaran::all();
        $tingkatList = ['X', 'XI', 'XII'];

        return view('master-data.kelas.create', compact('jurusanList', 'guruList', 'tahunAjaranList', 'tingkatList'));
    }

    /**
     * Simpan data kelas baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'tingkat' => 'required|in:X,XI,XII',
            'jurusan_id' => 'required|exists:jurusan,id',
            'rombel' => 'required|integer|min:1|max:10',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'wali_kelas_id' => 'nullable|exists:guru,id',
        ]);

        // Cek duplikat
        $exists = Kelas::where('tingkat', $request->tingkat)
            ->where('jurusan_id', $request->jurusan_id)
            ->where('rombel', $request->rombel)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->exists();

        if ($exists) {
            $jurusan = Jurusan::find($request->jurusan_id);
            $namaKelas = $request->tingkat . ' ' . $jurusan->kode_jurusan . ' ' . $request->rombel;
            
            return back()->withInput()->with('error', 'Kelas ' . $namaKelas . ' sudah ada di tahun ajaran ini.');
        }

        // Ambil jurusan untuk mendapatkan kode_jurusan (digunakan di boot method)
        $jurusan = Jurusan::find($request->jurusan_id);
        
        // Buat kelas (nama_kelas akan diisi otomatis oleh boot method)
        $kelas = Kelas::create([
            'tingkat' => $request->tingkat,
            'jurusan_id' => $request->jurusan_id,
            'rombel' => $request->rombel,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'wali_kelas_id' => $request->wali_kelas_id,
            // nama_kelas tidak perlu diisi, akan auto-generate
        ]);

        return redirect()->route('master-data.kelas.index')
            ->with('success', 'Kelas ' . $kelas->nama_lengkap . ' berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail kelas
     */
    public function show(Kelas $kelas)
    {
        $kelas->load(['jurusan', 'tahunAjaran', 'waliKelas', 'kelasSiswa' => function($q) {
            $q->with('siswa')->whereNull('tanggal_keluar');
        }]);

        return view('master-data.kelas.show', compact('kelas'));
    }

    /**
     * Tampilkan form edit kelas
     */
    public function edit(Kelas $kelas)
    {
        $jurusanList = Jurusan::all();
        $guruList = Guru::all();
        $tahunAjaranList = TahunAjaran::all();
        $tingkatList = ['X', 'XI', 'XII'];

        return view('master-data.kelas.edit', compact('kelas', 'jurusanList', 'guruList', 'tahunAjaranList', 'tingkatList'));
    }

    /**
     * Update data kelas
     */
    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'tingkat' => 'required|in:X,XI,XII',
            'jurusan_id' => 'required|exists:jurusan,id',
            'rombel' => 'required|integer|min:1|max:10',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'wali_kelas_id' => 'nullable|exists:guru,id',
        ]);

        // Cek duplikat (kecuali untuk data ini sendiri)
        $exists = Kelas::where('tingkat', $request->tingkat)
            ->where('jurusan_id', $request->jurusan_id)
            ->where('rombel', $request->rombel)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->where('id', '!=', $kelas->id)
            ->exists();

        if ($exists) {
            $jurusan = Jurusan::find($request->jurusan_id);
            $namaKelas = $request->tingkat . ' ' . $jurusan->kode_jurusan . ' ' . $request->rombel;
            
            return back()->withInput()->with('error', 'Kelas ' . $namaKelas . ' sudah ada di tahun ajaran ini.');
        }

        // Update data (nama_kelas akan di-update otomatis oleh boot method)
        $kelas->update([
            'tingkat' => $request->tingkat,
            'jurusan_id' => $request->jurusan_id,
            'rombel' => $request->rombel,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'wali_kelas_id' => $request->wali_kelas_id,
        ]);

        return redirect()->route('master-data.kelas.index')
            ->with('success', 'Kelas ' . $kelas->nama_lengkap . ' berhasil diperbarui.');
    }

    /**
     * Hapus kelas
     */
    public function destroy(Kelas $kelas)
    {
        if ($kelas->kelasSiswa()->whereNull('tanggal_keluar')->exists()) {
            return redirect()->route('master-data.kelas.index')
                ->with('error', 'Kelas masih memiliki siswa aktif.');
        }

        $namaKelas = $kelas->nama_lengkap;
        $kelas->delete();

        return redirect()->route('master-data.kelas.index')
            ->with('success', 'Kelas ' . $namaKelas . ' berhasil dihapus.');
    }
}