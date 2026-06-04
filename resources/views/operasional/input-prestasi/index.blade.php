@extends('layouts.app')

@section('title', 'Input Prestasi')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Input Prestasi</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Operasional</a></li>
                    <li class="breadcrumb-item active">Input Prestasi</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Input Prestasi</h3>
                <div class="card-tools">
                    <a href="{{ route('operasional.input-prestasi.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Input Prestasi
                    </a>
                </div>
            </div>
            <div class="card-body">
                {{-- Filter --}}
                <form method="GET" action="{{ route('operasional.input-prestasi.index') }}" class="row g-2 mb-3">
                    <div class="col-md-3">
                        <select name="kelas" class="form-select">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ request('kelas') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="siswa" class="form-select">
                            <option value="">Semua Siswa</option>
                            @foreach($siswaList as $s)
                                <option value="{{ $s->id }}" {{ request('siswa') == $s->id ? 'selected' : '' }}>
                                    {{ $s->nis }} - {{ $s->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="start_date" class="form-control"
                               value="{{ request('start_date') }}" placeholder="Dari Tanggal">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="end_date" class="form-control"
                               value="{{ request('end_date') }}" placeholder="Sampai Tanggal">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%">Kode</th>
                                <th width="10%">Tanggal</th>
                                <th width="18%">Siswa</th>
                                <th width="12%">Kelas</th>
                                <th width="22%">Prestasi</th>
                                <th width="6%">Poin</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inputs as $item)
                            <tr>
                                <td>{{ $inputs->firstItem() + $loop->index }}</td>
                                <td><code>{{ $item->kode_transaksi }}</code></td>
                                <td>{{ $item->waktu->format('d/m/Y') }}</td>
                                <td>
                                    <strong>{{ $item->siswa->nama_lengkap ?? '-' }}</strong>
                                    <br><small class="text-muted">{{ $item->siswa->nis ?? '-' }}</small>
                                </td>
                                <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                                <td>
                                    {{ $item->prestasi->nama_prestasi ?? '-' }}
                                    <br><small class="text-muted">{{ $item->prestasi->kategori->nama_kategori ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $item->prestasi->point ?? 0 }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('operasional.input-prestasi.show', $item->id) }}"
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('operasional.input-prestasi.edit', $item->id) }}"
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('operasional.input-prestasi.destroy', $item->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus data prestasi ini?')"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    <div class="alert alert-warning mb-0">
                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                        Tidak ada data prestasi.
                                        <a href="{{ route('operasional.input-prestasi.create') }}" class="alert-link">
                                            Input prestasi baru
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $inputs->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
