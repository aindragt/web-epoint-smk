@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Log Aktivitas</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Operasional</a></li>
                    <li class="breadcrumb-item active">Log Aktivitas</li>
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
                <h3 class="card-title">Daftar Log Aktivitas</h3>
                <div class="card-tools">
                    <form action="{{ route('operasional.log-aktivitas.clear') }}"
                          method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus SEMUA log aktivitas? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Hapus Semua Log
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                {{-- Filter --}}
                <form method="GET" action="{{ route('operasional.log-aktivitas.index') }}" class="row g-2 mb-3">
                    <div class="col-md-2">
                        <select name="user_id" class="form-select">
                            <option value="">Semua User</option>
                            @foreach($userList as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="modul" class="form-select">
                            <option value="">Semua Modul</option>
                            @foreach($modulList as $modul)
                                <option value="{{ $modul }}" {{ request('modul') == $modul ? 'selected' : '' }}>
                                    {{ $modul }}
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
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control"
                               value="{{ request('search') }}" placeholder="Cari aktivitas...">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Waktu</th>
                                <th width="15%">User</th>
                                <th width="10%">Modul</th>
                                <th width="35%">Aktivitas</th>
                                <th width="12%">IP Address</th>
                                <th width="8%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td>{{ $logs->firstItem() + $loop->index }}</td>
                                <td>
                                    <small>{{ $log->created_at->format('d/m/Y') }}</small>
                                    <br><small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $log->user->nama ?? 'Sistem' }}</strong>
                                    <br><small class="text-muted">{{ $log->user?->getRoleNames()->first() ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $log->modul }}</span>
                                </td>
                                <td>{{ $log->aktivitas }}</td>
                                <td><code>{{ $log->ip_address ?? '-' }}</code></td>
                                <td>
                                    <a href="{{ route('operasional.log-aktivitas.show', $log->id) }}"
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="alert alert-info mb-0">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Tidak ada log aktivitas yang ditemukan.
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $logs->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
