<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\MasterData\Kelas;
use App\Models\MasterData\TahunAjaran;
use App\Models\Operasional\RekapPoinSiswa;
use Illuminate\Http\Request;

class LaporanKelasController extends Controller
{
    /**
     * Rekap semua kelas — ringkasan per kelas
     */
    public function rekapKelas(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::getActive();
        $tahunAjaranList  = TahunAjaran::orderByDesc('tanggal_mulai')->get();

        $tahunAjaranId = $request->filled('tahun_ajaran_id')
            ? $request->tahun_ajaran_id
            : $tahunAjaranAktif?->id;

        // Ambil semua kelas pada tahun ajaran terpilih
        $kelasList = Kelas::with(['jurusan', 'waliKelas'])
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->orderBy('nama_kelas')
            ->get();

        // Untuk tiap kelas, hitung statistik dari rekap_poin_siswa
        $kelasStats = $kelasList->map(function ($kelas) use ($tahunAjaranId) {
            $rekaps = RekapPoinSiswa::where('kelas_id', $kelas->id)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->get();

            return [
                'kelas'             => $kelas,
                'jumlah_siswa'      => $rekaps->count(),
                'total_pelanggaran' => $rekaps->sum('total_pelanggaran'),
                'total_prestasi'    => $rekaps->sum('total_prestasi'),
                'rata_poin'         => $rekaps->count() ? round($rekaps->avg('poin_bersih'), 1) : 0,
                'poin_tertinggi'    => $rekaps->max('poin_bersih') ?? 0,
                'poin_terendah'     => $rekaps->min('poin_bersih') ?? 0,
            ];
        });

        return view('reports.kelas.rekap', compact(
            'kelasStats', 'tahunAjaranList', 'tahunAjaranId'
        ));
    }

    /**
     * Detail satu kelas — daftar siswa beserta rekap poinnya
     */
    public function detailKelas(Request $request, Kelas $kelas)
    {
        $tahunAjaranList = TahunAjaran::orderByDesc('tanggal_mulai')->get();

        $tahunAjaranId = $request->filled('tahun_ajaran_id')
            ? $request->tahun_ajaran_id
            : $kelas->tahun_ajaran_id;

        $kelas->load(['jurusan', 'waliKelas']);

        $rekaps = RekapPoinSiswa::with(['siswa'])
            ->where('kelas_id', $kelas->id)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->orderByDesc('poin_bersih')
            ->get();

        // Beri nomor ranking
        $rekaps = $rekaps->map(function ($item, $index) {
            $item->ranking = $index + 1;
            return $item;
        });

        $stats = [
            'jumlah_siswa'      => $rekaps->count(),
            'total_pelanggaran' => $rekaps->sum('total_pelanggaran'),
            'total_prestasi'    => $rekaps->sum('total_prestasi'),
            'rata_poin'         => $rekaps->count() ? round($rekaps->avg('poin_bersih'), 1) : 0,
        ];

        return view('reports.kelas.detail', compact(
            'kelas', 'rekaps', 'stats', 'tahunAjaranList', 'tahunAjaranId'
        ));
    }
}
