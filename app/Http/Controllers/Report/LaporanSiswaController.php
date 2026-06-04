<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\MasterData\Kelas;
use App\Models\MasterData\Siswa;
use App\Models\MasterData\TahunAjaran;
use App\Models\Operasional\InputPelanggaran;
use App\Models\Operasional\InputPrestasi;
use App\Models\Operasional\RekapPoinSiswa;
use Illuminate\Http\Request;

class LaporanSiswaController extends Controller
{
    /**
     * Rekap poin semua siswa (tabel ringkasan)
     */
    public function rekapSiswa(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::getActive();
        $tahunAjaranList  = TahunAjaran::orderByDesc('tanggal_mulai')->get();
        $kelasList        = Kelas::where('tahun_ajaran_id', $tahunAjaranAktif?->id)
                                 ->orderBy('nama_kelas')->get();

        // Bisa ganti tahun ajaran lewat filter
        $tahunAjaranId = $request->filled('tahun_ajaran_id')
            ? $request->tahun_ajaran_id
            : $tahunAjaranAktif?->id;

        $query = RekapPoinSiswa::with(['siswa', 'kelas'])
            ->where('tahun_ajaran_id', $tahunAjaranId);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('search')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
            });
        }

        $rekaps = $query->orderByDesc('poin_bersih')->paginate(20);

        // Statistik ringkas
        $stats = [
            'total_siswa'        => $query->toBase()->getCountForPagination(),
            'rata_poin'          => $query->clone()->avg('poin_bersih') ?? 0,
            'total_pelanggaran'  => $query->clone()->sum('total_pelanggaran'),
            'total_prestasi'     => $query->clone()->sum('total_prestasi'),
        ];

        return view('reports.siswa.rekap', compact(
            'rekaps', 'tahunAjaranList', 'kelasList',
            'tahunAjaranId', 'stats'
        ));
    }

    /**
     * Detail poin satu siswa — riwayat pelanggaran & prestasi
     */
    public function detailSiswa(Request $request, Siswa $siswa)
    {
        $tahunAjaranAktif = TahunAjaran::getActive();
        $tahunAjaranList  = TahunAjaran::orderByDesc('tanggal_mulai')->get();

        $tahunAjaranId = $request->filled('tahun_ajaran_id')
            ? $request->tahun_ajaran_id
            : $tahunAjaranAktif?->id;

        $rekap = RekapPoinSiswa::where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->with(['kelas'])
            ->first();

        $pelanggaran = InputPelanggaran::with(['pelanggaran.kategori', 'kelas', 'user'])
            ->where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->latest('waktu')
            ->get();

        $prestasi = InputPrestasi::with(['prestasi.kategori', 'kelas', 'user'])
            ->where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->latest('waktu')
            ->get();

        return view('reports.siswa.detail', compact(
            'siswa', 'rekap', 'pelanggaran', 'prestasi',
            'tahunAjaranList', 'tahunAjaranId'
        ));
    }
}
