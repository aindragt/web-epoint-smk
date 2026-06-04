@extends('layouts.app')

@section('title', 'Rekap Poin Siswa')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6"><h3 class="mb-0">Rekap Poin Siswa</h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Laporan</li>
                    <li class="breadcrumb-item active">Rekap Siswa</li>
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
                <form method="GET" action="{{ route('reports.siswa.rekap') }}" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label mb-1 small">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" class="form-select form-select-sm">
                            @foreach($tahunAjaranList as $ta)
                                <option value="{{ $ta->id }}" {{ $tahunAjaranId == $ta->id ? 'selected' : '' }}>
                                    {{ $ta->nama }} - {{ $ta->semester }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1 small">Kelas</label>
                        <select name="kelas_id" class="form-select form-select-sm">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label mb-1 small">Cari Siswa</label>
                        <input type="text" name="search" class="form-control form-control-sm"
                               value="{{ request('search') }}" placeholder="Nama atau NIS...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Statistik Ringkas --}}
        <div class="row mb-3">
            <div class="col-md-3">
                <div class="info-box bg-primary text-white shadow-sm">
                    <span class="info-box-icon"><i class="bi bi-people-fill"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Siswa</span>
                        <span class="info-box-number">{{ $rekaps->total() }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box bg-danger text-white shadow-sm">
                    <span class="info-box-icon"><i class="bi bi-exclamation-circle-fill"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Pelanggaran</span>
                        <span class="info-box-number">{{ $stats['total_pelanggaran'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box bg-success text-white shadow-sm">
                    <span class="info-box-icon"><i class="bi bi-trophy-fill"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Prestasi</span>
                        <span class="info-box-number">{{ $stats['total_prestasi'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box bg-info text-white shadow-sm">
                    <span class="info-box-icon"><i class="bi bi-bar-chart-fill"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Rata-rata Poin</span>
                        <span class="info-box-number">{{ number_format($stats['rata_poin'], 1) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Rekap Poin Siswa</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="4%">No</th>
                                <th width="12%">NIS</th>
                                <th width="22%">Nama Siswa</th>
                                <th width="14%">Kelas</th>
                                <th width="10%" class="text-center">Pelanggaran</th>
                                <th width="10%" class="text-center">Poin Langgaran</th>
                                <th width="10%" class="text-center">Prestasi</th>
                                <th width="10%" class="text-center">Poin Prestasi</th>
                                <th width="8%" class="text-center">Poin Bersih</th>
                                <th width="8%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rekaps as $rekap)
                            <tr>
                                <td>{{ $rekaps->firstItem() + $loop->index }}</td>
                                <td><small>{{ $rekap->siswa->nis ?? '-' }}</small></td>
                                <td>
                                    <strong>{{ $rekap->siswa->nama_lengkap ?? '-' }}</strong>
                                    <br><small class="text-muted">{{ $rekap->siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</small>
                                </td>
                                <td>{{ $rekap->kelas->nama_kelas ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-danger">{{ $rekap->total_pelanggaran }}</span>
                                </td>
                                <td class="text-center text-danger fw-bold">
                                    {{ $rekap->total_point_pelanggaran }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success">{{ $rekap->total_prestasi }}</span>
                                </td>
                                <td class="text-center text-success fw-bold">
                                    {{ $rekap->total_point_prestasi }}
                                </td>
                                <td class="text-center">
                                    @php $poin = $rekap->poin_bersih; @endphp
                                    <span class="badge fs-6 {{ $poin > 0 ? 'bg-success' : ($poin < 0 ? 'bg-danger' : 'bg-secondary') }}">
                                        {{ $poin > 0 ? '+' : '' }}{{ $poin }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('reports.siswa.detail', $rekap->siswa_id) }}?tahun_ajaran_id={{ $tahunAjaranId }}"
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="bi bi-inbox fs-3 text-muted d-block mb-2"></i>
                                    Belum ada data rekap poin untuk filter ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $rekaps->appends(request()->query())->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
