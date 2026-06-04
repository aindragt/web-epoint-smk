@extends('layouts.app')

@section('title', 'Detail Poin - ' . $siswa->nama_lengkap)

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6"><h3 class="mb-0">Detail Poin Siswa</h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reports.siswa.rekap') }}">Rekap Siswa</a></li>
                    <li class="breadcrumb-item active">{{ $siswa->nama_lengkap }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        {{-- Filter Tahun Ajaran --}}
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
                        <a href="{{ route('reports.siswa.rekap') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Info Siswa + Rekap Poin --}}
        <div class="row mb-3">
            <div class="col-md-5">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Profil Siswa</h3></div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th width="40%">NIS</th><td>{{ $siswa->nis }}</td></tr>
                            <tr><th>NISN</th><td>{{ $siswa->nisn ?? '-' }}</td></tr>
                            <tr><th>Nama</th><td><strong>{{ $siswa->nama_lengkap }}</strong></td></tr>
                            <tr><th>Jenis Kelamin</th><td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                            <tr><th>Kelas</th><td>{{ $rekap?->kelas->nama_kelas ?? $siswa->getKelasAktif()?->nama_kelas ?? '-' }}</td></tr>
                            <tr><th>Agama</th><td>{{ $siswa->agama ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Ringkasan Poin</h3></div>
                    <div class="card-body">
                        @if($rekap)
                        <div class="row text-center">
                            <div class="col-6 col-md-3 mb-3">
                                <div class="border rounded p-2">
                                    <div class="fs-4 fw-bold text-danger">{{ $rekap->total_pelanggaran }}</div>
                                    <small class="text-muted">Pelanggaran</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <div class="border rounded p-2">
                                    <div class="fs-4 fw-bold text-danger">{{ $rekap->total_point_pelanggaran }}</div>
                                    <small class="text-muted">Poin Langgar</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <div class="border rounded p-2">
                                    <div class="fs-4 fw-bold text-success">{{ $rekap->total_prestasi }}</div>
                                    <small class="text-muted">Prestasi</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <div class="border rounded p-2">
                                    <div class="fs-4 fw-bold text-success">{{ $rekap->total_point_prestasi }}</div>
                                    <small class="text-muted">Poin Prestasi</small>
                                </div>
                            </div>
                        </div>
                        @php $poin = $rekap->poin_bersih; @endphp
                        <div class="text-center mt-2">
                            <div class="fs-2 fw-bold {{ $poin >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $poin >= 0 ? '+' : '' }}{{ $poin }}
                            </div>
                            <div class="text-muted">Poin Bersih (Prestasi − Pelanggaran)</div>
                        </div>
                        @else
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Belum ada data rekap poin untuk tahun ajaran ini.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Riwayat Pelanggaran --}}
        <div class="card mb-3">
            <div class="card-header bg-danger text-white">
                <h3 class="card-title">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    Riwayat Pelanggaran
                    <span class="badge bg-white text-danger ms-2">{{ $pelanggaran->count() }}</span>
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%">Kode</th>
                                <th width="14%">Tanggal</th>
                                <th width="25%">Jenis Pelanggaran</th>
                                <th width="15%">Kategori</th>
                                <th width="8%" class="text-center">Poin</th>
                                <th width="13%">Pencatat</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pelanggaran as $i => $item)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><code>{{ $item->kode_transaksi }}</code></td>
                                <td>{{ $item->waktu->format('d/m/Y') }}</td>
                                <td>{{ $item->pelanggaran->nama_pelanggaran ?? '-' }}</td>
                                <td>{{ $item->pelanggaran->kategori->nama_kategori ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-danger">{{ $item->pelanggaran->point ?? 0 }}</span></td>
                                <td><small>{{ $item->user->nama ?? '-' }}</small></td>
                                <td><small>{{ $item->keterangan ?? '-' }}</small></td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center text-muted py-3">Tidak ada pelanggaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Riwayat Prestasi --}}
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="card-title">
                    <i class="bi bi-trophy-fill me-2"></i>
                    Riwayat Prestasi
                    <span class="badge bg-white text-success ms-2">{{ $prestasi->count() }}</span>
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%">Kode</th>
                                <th width="14%">Tanggal</th>
                                <th width="25%">Jenis Prestasi</th>
                                <th width="15%">Kategori</th>
                                <th width="8%" class="text-center">Poin</th>
                                <th width="13%">Pencatat</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prestasi as $i => $item)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><code>{{ $item->kode_transaksi }}</code></td>
                                <td>{{ $item->waktu->format('d/m/Y') }}</td>
                                <td>{{ $item->prestasi->nama_prestasi ?? '-' }}</td>
                                <td>{{ $item->prestasi->kategori->nama_kategori ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-success">{{ $item->prestasi->point ?? 0 }}</span></td>
                                <td><small>{{ $item->user->nama ?? '-' }}</small></td>
                                <td><small>{{ $item->keterangan ?? '-' }}</small></td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center text-muted py-3">Tidak ada prestasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
