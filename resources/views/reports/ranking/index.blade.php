@extends('layouts.app')

@section('title', 'Ranking Siswa')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6"><h3 class="mb-0">Ranking Siswa</h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Laporan</li>
                    <li class="breadcrumb-item active">Ranking</li>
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
                <form method="GET" action="{{ route('reports.ranking.index') }}" class="row g-2 align-items-end">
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
                        <label class="form-label mb-1 small">Filter Kelas</label>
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

        {{-- Ranking Per Kelas (shortcut) --}}
        @if($kelasList->count())
        <div class="card mb-3">
            <div class="card-header py-2">
                <h3 class="card-title">Ranking Per Kelas</h3>
            </div>
            <div class="card-body py-2">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($kelasList as $kelas)
                        <a href="{{ route('reports.ranking.per-kelas', $kelas->id) }}?tahun_ajaran_id={{ $tahunAjaranId }}"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-people me-1"></i>{{ $kelas->nama_kelas }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Tabel Ranking --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-trophy-fill text-warning me-2"></i>
                    Ranking Keseluruhan
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="6%" class="text-center">Rank</th>
                                <th width="11%">NIS</th>
                                <th width="22%">Nama Siswa</th>
                                <th width="13%">Kelas</th>
                                <th width="10%" class="text-center">Pelanggaran</th>
                                <th width="10%" class="text-center">Poin Langgar</th>
                                <th width="10%" class="text-center">Prestasi</th>
                                <th width="10%" class="text-center">Poin Prestasi</th>
                                <th width="8%" class="text-center">Poin Bersih</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rankings as $item)
                            @php
                                $rank = $rankings->firstItem() + $loop->index;
                                $poin = $item->poin_bersih;
                            @endphp
                            <tr class="{{ $rank <= 3 ? 'table-warning' : '' }}">
                                <td class="text-center">
                                    @if($rank == 1)
                                        <i class="bi bi-trophy-fill text-warning fs-5"></i>
                                    @elseif($rank == 2)
                                        <i class="bi bi-trophy-fill text-secondary fs-5"></i>
                                    @elseif($rank == 3)
                                        <i class="bi bi-trophy-fill text-danger fs-5"></i>
                                    @else
                                        <span class="fw-bold">{{ $rank }}</span>
                                    @endif
                                </td>
                                <td><small>{{ $item->siswa->nis ?? '-' }}</small></td>
                                <td>
                                    <a href="{{ route('reports.siswa.detail', $item->siswa_id) }}?tahun_ajaran_id={{ $tahunAjaranId }}"
                                       class="text-decoration-none fw-bold">
                                        {{ $item->siswa->nama_lengkap ?? '-' }}
                                    </a>
                                </td>
                                <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-danger">{{ $item->total_pelanggaran }}</span></td>
                                <td class="text-center text-danger fw-bold">{{ $item->total_point_pelanggaran }}</td>
                                <td class="text-center"><span class="badge bg-success">{{ $item->total_prestasi }}</span></td>
                                <td class="text-center text-success fw-bold">{{ $item->total_point_prestasi }}</td>
                                <td class="text-center">
                                    <span class="badge fs-6 {{ $poin > 0 ? 'bg-success' : ($poin < 0 ? 'bg-danger' : 'bg-secondary') }}">
                                        {{ $poin >= 0 ? '+' : '' }}{{ $poin }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-inbox fs-3 text-muted d-block mb-2"></i>
                                    Belum ada data ranking untuk filter ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $rankings->appends(request()->query())->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
