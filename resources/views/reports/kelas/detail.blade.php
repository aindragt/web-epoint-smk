@extends('layouts.app')

@section('title', 'Detail Kelas - ' . $kelas->nama_kelas)

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6"><h3 class="mb-0">Detail Kelas: {{ $kelas->nama_kelas }}</h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reports.kelas.rekap') }}">Rekap Kelas</a></li>
                    <li class="breadcrumb-item active">{{ $kelas->nama_kelas }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        {{-- Filter --}}
        <div class="card mb-3">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label mb-1 small">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($tahunAjaranList as $ta)
                                <option value="{{ $ta->id }}" {{ $tahunAjaranId == $ta->id ? 'selected' : '' }}>
                                    {{ $ta->nama }} - {{ $ta->semester }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('reports.kelas.rekap') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Info Kelas + Statistik --}}
        <div class="row mb-3">
            <div class="col-md-5">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Informasi Kelas</h3></div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th width="40%">Nama Kelas</th><td><strong>{{ $kelas->nama_kelas }}</strong></td></tr>
                            <tr><th>Tingkat</th><td>{{ $kelas->tingkat }}</td></tr>
                            <tr><th>Jurusan</th><td>{{ $kelas->jurusan->nama_jurusan ?? '-' }}</td></tr>
                            <tr><th>Wali Kelas</th><td>{{ $kelas->waliKelas->nama_lengkap ?? '-' }}</td></tr>
                            <tr><th>Tahun Ajaran</th>
                                <td>
                                    @foreach($tahunAjaranList as $ta)
                                        @if($ta->id == $tahunAjaranId) {{ $ta->nama }} - {{ $ta->semester }} @endif
                                    @endforeach
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="row">
                    <div class="col-6 mb-3">
                        <div class="info-box bg-primary text-white shadow-sm mb-0">
                            <span class="info-box-icon"><i class="bi bi-people-fill"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Jumlah Siswa</span>
                                <span class="info-box-number">{{ $stats['jumlah_siswa'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-box bg-info text-white shadow-sm mb-0">
                            <span class="info-box-icon"><i class="bi bi-bar-chart-fill"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Rata-rata Poin</span>
                                <span class="info-box-number">{{ $stats['rata_poin'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-danger text-white shadow-sm mb-0">
                            <span class="info-box-icon"><i class="bi bi-exclamation-circle-fill"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Pelanggaran</span>
                                <span class="info-box-number">{{ $stats['total_pelanggaran'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-success text-white shadow-sm mb-0">
                            <span class="info-box-icon"><i class="bi bi-trophy-fill"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Prestasi</span>
                                <span class="info-box-number">{{ $stats['total_prestasi'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Siswa --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Siswa & Rekap Poin</h3>
                <div class="card-tools">
                    <a href="{{ route('reports.ranking.per-kelas', $kelas->id) }}?tahun_ajaran_id={{ $tahunAjaranId }}"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-trophy me-1"></i> Lihat Ranking Kelas
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">Rank</th>
                                <th width="12%">NIS</th>
                                <th width="25%">Nama Siswa</th>
                                <th width="10%" class="text-center">Pelanggaran</th>
                                <th width="10%" class="text-center">Poin Langgar</th>
                                <th width="10%" class="text-center">Prestasi</th>
                                <th width="10%" class="text-center">Poin Prestasi</th>
                                <th width="10%" class="text-center">Poin Bersih</th>
                                <th width="8%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rekaps as $rekap)
                            <tr>
                                <td class="text-center fw-bold">{{ $rekap->ranking }}</td>
                                <td><small>{{ $rekap->siswa->nis ?? '-' }}</small></td>
                                <td><strong>{{ $rekap->siswa->nama_lengkap ?? '-' }}</strong></td>
                                <td class="text-center"><span class="badge bg-danger">{{ $rekap->total_pelanggaran }}</span></td>
                                <td class="text-center text-danger fw-bold">{{ $rekap->total_point_pelanggaran }}</td>
                                <td class="text-center"><span class="badge bg-success">{{ $rekap->total_prestasi }}</span></td>
                                <td class="text-center text-success fw-bold">{{ $rekap->total_point_prestasi }}</td>
                                <td class="text-center">
                                    @php $poin = $rekap->poin_bersih; @endphp
                                    <span class="badge fs-6 {{ $poin > 0 ? 'bg-success' : ($poin < 0 ? 'bg-danger' : 'bg-secondary') }}">
                                        {{ $poin >= 0 ? '+' : '' }}{{ $poin }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('reports.siswa.detail', $rekap->siswa_id) }}?tahun_ajaran_id={{ $tahunAjaranId }}"
                                       class="btn btn-sm btn-info" title="Detail Siswa">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-inbox fs-3 text-muted d-block mb-2"></i>
                                    Belum ada data rekap poin untuk kelas ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
