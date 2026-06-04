@extends('layouts.app')

@section('title', 'Rekap Laporan Kelas')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6"><h3 class="mb-0">Rekap Laporan Kelas</h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Laporan</li>
                    <li class="breadcrumb-item active">Rekap Kelas</li>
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
                <form method="GET" action="{{ route('reports.kelas.rekap') }}" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label mb-1 small">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" class="form-select form-select-sm">
                            @foreach($tahunAjaranList as $ta)
                                <option value="{{ $ta->id }}" {{ $tahunAjaranId == $ta->id ? 'selected' : '' }}>
                                    {{ $ta->nama }} - {{ $ta->semester }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Rekap Kelas --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Ringkasan per Kelas</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th width="16%">Kelas</th>
                                <th width="18%">Wali Kelas</th>
                                <th width="8%" class="text-center">Siswa</th>
                                <th width="10%" class="text-center">Pelanggaran</th>
                                <th width="10%" class="text-center">Prestasi</th>
                                <th width="10%" class="text-center">Rata Poin</th>
                                <th width="10%" class="text-center">Poin Tertinggi</th>
                                <th width="10%" class="text-center">Poin Terendah</th>
                                <th width="8%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kelasStats as $i => $item)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><strong>{{ $item['kelas']->nama_kelas }}</strong></td>
                                <td>{{ $item['kelas']->waliKelas->nama_lengkap ?? 'Belum ditentukan' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $item['jumlah_siswa'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger">{{ $item['total_pelanggaran'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success">{{ $item['total_prestasi'] }}</span>
                                </td>
                                <td class="text-center fw-bold {{ $item['rata_poin'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $item['rata_poin'] >= 0 ? '+' : '' }}{{ $item['rata_poin'] }}
                                </td>
                                <td class="text-center text-success">{{ $item['poin_tertinggi'] }}</td>
                                <td class="text-center text-danger">{{ $item['poin_terendah'] }}</td>
                                <td class="text-center">
                                    <a href="{{ route('reports.kelas.detail', $item['kelas']->id) }}?tahun_ajaran_id={{ $tahunAjaranId }}"
                                       class="btn btn-sm btn-info" title="Detail Kelas">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="bi bi-inbox fs-3 text-muted d-block mb-2"></i>
                                    Tidak ada data kelas untuk tahun ajaran ini.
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
