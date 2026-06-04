<?php

namespace App\Http\Controllers\Operasional;

use App\Http\Controllers\Controller;
use App\Models\MasterData\Siswa;
use App\Models\MasterData\Prestasi;
use App\Models\MasterData\Kelas;
use App\Models\MasterData\TahunAjaran;
use App\Models\Operasional\InputPrestasi;
use App\Models\Operasional\RekapPoinSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InputPrestasiController extends Controller
{
    /**
     * Tampilkan daftar input prestasi
     */
    public function index(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::getActive();

        $query = InputPrestasi::with(['siswa', 'prestasi.kategori', 'kelas', 'user']);

        if ($tahunAjaranAktif) {
            $query->where('tahun_ajaran_id', $tahunAjaranAktif->id);
        }

        if ($request->filled('kelas')) {
            $query->where('kelas_id', $request->kelas);
        }

        if ($request->filled('siswa')) {
            $query->where('siswa_id', $request->siswa);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('waktu', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('waktu', '<=', $request->end_date);
        }

        $inputs = $query->latest()->paginate(20);

        $kelasList = Kelas::where('tahun_ajaran_id', $tahunAjaranAktif?->id)->get();
        $siswaList = Siswa::orderBy('nama_lengkap')->get();

        return view('operasional.input-prestasi.index', compact('inputs', 'kelasList', 'siswaList'));
    }

    /**
     * Tampilkan form tambah input prestasi
     */
    public function create()
    {
        $tahunAjaranAktif = TahunAjaran::getActive();

        if (!$tahunAjaranAktif) {
            return redirect()->route('operasional.input-prestasi.index')
                ->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $siswa = Siswa::with(['kelasSiswa' => function ($q) use ($tahunAjaranAktif) {
            $q->where('tahun_ajaran_id', $tahunAjaranAktif->id)
                ->whereNull('tanggal_keluar')
                ->with('kelas');
        }])->orderBy('nama_lengkap')->get();

        $prestasi = Prestasi::with('kategori')->orderBy('nama_prestasi')->get();

        return view('operasional.input-prestasi.create', compact('siswa', 'prestasi'));
    }

    /**
     * Simpan data input prestasi baru
     */
    public function store(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::getActive();

        $request->validate([
            'siswa_id'    => 'required|exists:siswa,id',
            'prestasi_id' => 'required|exists:prestasi,id',
            'waktu'       => 'required|date',
            'keterangan'  => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $siswa = Siswa::find($request->siswa_id);

            $kelasSiswa = $siswa->kelasSiswa()
                ->where('tahun_ajaran_id', $tahunAjaranAktif->id)
                ->whereNull('tanggal_keluar')
                ->first();

            if (!$kelasSiswa) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Siswa tidak memiliki kelas aktif di tahun ajaran ini.');
            }

            $kodeTransaksi = $this->generateKodeTransaksi();

            $input = InputPrestasi::create([
                'kode_transaksi'  => $kodeTransaksi,
                'siswa_id'        => $request->siswa_id,
                'prestasi_id'     => $request->prestasi_id,
                'kelas_id'        => $kelasSiswa->kelas_id,
                'user_id'         => Auth::id(),
                'tahun_ajaran_id' => $tahunAjaranAktif->id,
                'waktu'           => $request->waktu,
                'keterangan'      => $request->keterangan,
            ]);

            // Update rekap poin siswa
            $rekap = RekapPoinSiswa::firstOrCreate(
                ['siswa_id' => $input->siswa_id, 'tahun_ajaran_id' => $input->tahun_ajaran_id],
                [
                    'kelas_id'               => $input->kelas_id,
                    'total_pelanggaran'      => 0,
                    'total_prestasi'         => 0,
                    'total_point_pelanggaran'=> 0,
                    'total_point_prestasi'   => 0,
                    'poin_bersih'            => 0,
                ]
            );
            $rekap->updateRekap();

            DB::commit();

            return redirect()->route('operasional.input-prestasi.index')
                ->with('success', 'Data prestasi berhasil disimpan. Kode transaksi: ' . $input->kode_transaksi);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Generate kode transaksi manual
     */
    private function generateKodeTransaksi(): string
    {
        $prefix = 'PRS';
        $date   = now()->format('Ymd');

        $last = InputPrestasi::whereDate('created_at', now())
            ->orderBy('id', 'desc')
            ->first();

        $newNumber = $last
            ? str_pad(intval(substr($last->kode_transaksi, -4)) + 1, 4, '0', STR_PAD_LEFT)
            : '0001';

        return $prefix . $date . $newNumber;
    }

    /**
     * Tampilkan detail input prestasi
     */
    public function show(InputPrestasi $inputPrestasi)
    {
        $inputPrestasi->load(['siswa', 'prestasi.kategori', 'kelas', 'user', 'tahunAjaran']);

        return view('operasional.input-prestasi.show', compact('inputPrestasi'));
    }

    /**
     * Tampilkan form edit input prestasi
     */
    public function edit(InputPrestasi $inputPrestasi)
    {
        $prestasi = Prestasi::with('kategori')->orderBy('nama_prestasi')->get();

        return view('operasional.input-prestasi.edit', compact('inputPrestasi', 'prestasi'));
    }

    /**
     * Update data input prestasi
     */
    public function update(Request $request, InputPrestasi $inputPrestasi)
    {
        $request->validate([
            'prestasi_id' => 'required|exists:prestasi,id',
            'waktu'       => 'required|date',
            'keterangan'  => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $inputPrestasi->update([
                'prestasi_id' => $request->prestasi_id,
                'waktu'       => $request->waktu,
                'keterangan'  => $request->keterangan,
            ]);

            $rekap = RekapPoinSiswa::where('siswa_id', $inputPrestasi->siswa_id)
                ->where('tahun_ajaran_id', $inputPrestasi->tahun_ajaran_id)
                ->first();
            if ($rekap) {
                $rekap->updateRekap();
            }

            DB::commit();

            return redirect()->route('operasional.input-prestasi.index')
                ->with('success', 'Data prestasi ' . $inputPrestasi->kode_transaksi . ' berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Hapus input prestasi
     */
    public function destroy(InputPrestasi $inputPrestasi)
    {
        DB::beginTransaction();

        try {
            $kode          = $inputPrestasi->kode_transaksi;
            $siswaId       = $inputPrestasi->siswa_id;
            $tahunAjaranId = $inputPrestasi->tahun_ajaran_id;

            $inputPrestasi->delete();

            $rekap = RekapPoinSiswa::where('siswa_id', $siswaId)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->first();
            if ($rekap) {
                $rekap->updateRekap();
            }

            DB::commit();

            return redirect()->route('operasional.input-prestasi.index')
                ->with('success', 'Data prestasi ' . $kode . ' berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
