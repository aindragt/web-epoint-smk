<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\MasterData\Kelas;
use App\Models\MasterData\TahunAjaran;
use App\Models\Operasional\RekapPoinSiswa;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    /**
     * Ranking seluruh sekolah
     */
    public function index(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::getActive();
        $tahunAjaranList  = TahunAjaran::orderByDesc('tanggal_mulai')->get();
        $kelasList        = Kelas::where('tahun_ajaran_id', $tahunAjaranAktif?->id)
                                 ->orderBy('nama_kelas')->get();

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

        $rankings = $query->orderByDesc('poin_bersih')->paginate(25);

        return view('reports.ranking.index', compact(
            'rankings', 'tahunAjaranList', 'kelasList', 'tahunAjaranId'
        ));
    }

    /**
     * Ranking per kelas
     */
    public function perKelas(Request $request, Kelas $kelas)
    {
        $tahunAjaranList = TahunAjaran::orderByDesc('tanggal_mulai')->get();

        $tahunAjaranId = $request->filled('tahun_ajaran_id')
            ? $request->tahun_ajaran_id
            : $kelas->tahun_ajaran_id;

        $kelas->load(['jurusan', 'waliKelas']);

        $rankings = RekapPoinSiswa::with(['siswa'])
            ->where('kelas_id', $kelas->id)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->orderByDesc('poin_bersih')
            ->get()
            ->map(function ($item, $index) {
                $item->ranking = $index + 1;
                return $item;
            });

        // Daftar semua kelas untuk navigasi antar kelas
        $kelasList = Kelas::where('tahun_ajaran_id', $tahunAjaranId)
            ->orderBy('nama_kelas')->get();

        return view('reports.ranking.per-kelas', compact(
            'kelas', 'rankings', 'tahunAjaranList', 'tahunAjaranId', 'kelasList'
        ));
    }
}
