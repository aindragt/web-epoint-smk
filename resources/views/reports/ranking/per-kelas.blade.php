@extends('layouts.app')

@section('title', 'Ranking Kelas - ' . $kelas->nama_kelas)

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6"><h3 class="mb-0">Ranking Kelas: {{ $kelas->nama_kelas }}</h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reports.ranking.index') }}">Ranking</a></li>
                    <li class="breadcrumb-item active">{{ $kelas->nama_kelas }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        {{-- Filter + Navigasi Kelas --}}
        <div class="card mb-3">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end mb-2">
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
                        <a href="{{ route('reports.ranking.index') }}?tahun_ajaran_id={{ $tahunAjaranId }}"
                           class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Semua Ranking
                        </a>
                    </div>
                </form>
                {{-- Navigasi antar kelas --}}
                <div class="d-flex flex-wrap gap-1">
                    @foreach($kelasList as $k)
                        <a href="{{ route('reports.ranking.per-kelas', $k->id) }}?tahun_ajaran_id={{ $tahunAjaranId }}"
                           class="btn btn-sm {{ $k->id == $kelas->id ? 'btn-primary' : 'btn-outline-secondary' }}">
                            {{ $k->nama_kelas }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Info Kelas --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th width="40%">Kelas</th><td><strong>{{ $kelas->nama_kelas }}</strong></td></tr>
                            <tr><th>Tingkat</th><td>{{ $kelas->tingkat }}</td></tr>
                            <tr><th>Jurusan</th><td>{{ $kelas->jurusan->nama_jurusan ?? '-' }}</td></tr>
                            <tr><th>Wali Kelas</th><td>{{ $kelas->waliKelas->nama_lengkap ?? '-' }}</td></tr>
                            <tr><th>Jumlah Siswa</th><td><span class="badge bg-primary">{{ $rankings->count() }}</span></td></tr>
                        </table>
                    </div>
                </div>
            </div>
            @if($rankings->count())
            <div class="col-md-8">
                <div class="row">
                    @foreach($rankings->take(3) as $top)
                    <div class="col-md-4">
                        <div class="card text-center border-{{ $loop->index == 0 ? 'warning' : ($loop->index == 1 ? 'secondary' : 'danger') }}">
                            <div class="card-body py-3">
                                <div class="fs-3">
                                    @if($loop->index == 0) 🥇
                                    @elseif($loop->index == 1) 🥈
                                    @else 🥉
                                    @endif
                                </div>
                                <div class="fw-bold">{{ $top->siswa->nama_lengkap ?? '-' }}</div>
                                <div class="text-muted small">{{ $top->siswa->nis ?? '-' }}</div>
                                <div class="fs-5 fw-bold {{ $top->poin_bersih >= 0 ? 'text-success' : 'text-danger' }} mt-1">
                                    {{ $top->poin_bersih >= 0 ? '+' : '' }}{{ $top->poin_bersih }} poin
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Tabel Ranking --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-trophy-fill text-warning me-2"></i>
                    Ranking Kelas {{ $kelas->nama_kelas }}
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="6%" class="text-center">Rank</th>
                                <th width="12%">NIS</th>
                                <th width="28%">Nama Siswa</th>
                                <th width="10%" class="text-center">Pelanggaran</th>
                                <th width="10%" class="text-center">Poin Langgar</th>
                                <th width="10%" class="text-center">Prestasi</th>
                                <th width="10%" class="text-center">Poin Prestasi</th>
                                <th width="10%" class="text-center">Poin Bersih</th>
                                <th width="8%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rankings as $item)
                            @php $poin = $item->poin_bersih; @endphp
                            <tr class="{{ $item->ranking <= 3 ? 'table-warning' : '' }}">
                                <td class="text-center">
                                    @if($item->ranking == 1) <i class="bi bi-trophy-fill text-warning fs-5"></i>
                                    @elseif($item->ranking == 2) <i class="bi bi-trophy-fill text-secondary fs-5"></i>
                                    @elseif($item->ranking == 3) <i class="bi bi-trophy-fill text-danger fs-5"></i>
                                    @else <span class="fw-bold">{{ $item->ranking }}</span>
                                    @endif
                                </td>
                                <td><small>{{ $item->siswa->nis ?? '-' }}</small></td>
                                <td><strong>{{ $item->siswa->nama_lengkap ?? '-' }}</strong></td>
                                <td class="text-center"><span class="badge bg-danger">{{ $item->total_pelanggaran }}</span></td>
                                <td class="text-center text-danger fw-bold">{{ $item->total_point_pelanggaran }}</td>
                                <td class="text-center"><span class="badge bg-success">{{ $item->total_prestasi }}</span></td>
                                <td class="text-center text-success fw-bold">{{ $item->total_point_prestasi }}</td>
                                <td class="text-center">
                                    <span class="badge fs-6 {{ $poin > 0 ? 'bg-success' : ($poin < 0 ? 'bg-danger' : 'bg-secondary') }}">
                                        {{ $poin >= 0 ? '+' : '' }}{{ $poin }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('reports.siswa.detail', $item->siswa_id) }}?tahun_ajaran_id={{ $tahunAjaranId }}"
                                       class="btn btn-sm btn-info" title="Detail Siswa">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-inbox fs-3 text-muted d-block mb-2"></i>
                                    Belum ada data ranking untuk kelas ini.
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
