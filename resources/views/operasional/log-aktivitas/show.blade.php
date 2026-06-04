@extends('layouts.app')

@section('title', 'Detail Log Aktivitas')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Detail Log Aktivitas</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('operasional.log-aktivitas.index') }}">Log Aktivitas</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Log</h3>
                        <div class="card-tools">
                            <a href="{{ route('operasional.log-aktivitas.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width:25%">ID Log</th>
                                <td><code>#{{ $logAktivitas->id }}</code></td>
                            </tr>
                            <tr>
                                <th>Waktu</th>
                                <td>{{ $logAktivitas->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <th>User</th>
                                <td>
                                    <strong>{{ $logAktivitas->user->nama ?? 'Sistem' }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $logAktivitas->user->username ?? '-' }} &middot;
                                        {{ $logAktivitas->user?->getRoleNames()->first() ?? '-' }}
                                    </small>
                                </td>
                            </tr>
                            <tr>
                                <th>Modul</th>
                                <td><span class="badge bg-secondary">{{ $logAktivitas->modul }}</span></td>
                            </tr>
                            <tr>
                                <th>Aktivitas</th>
                                <td>{{ $logAktivitas->aktivitas }}</td>
                            </tr>
                            <tr>
                                <th>IP Address</th>
                                <td><code>{{ $logAktivitas->ip_address ?? '-' }}</code></td>
                            </tr>
                            <tr>
                                <th>User Agent</th>
                                <td>
                                    <small class="text-muted">{{ $logAktivitas->user_agent ?? '-' }}</small>
                                </td>
                            </tr>
                            @if($logAktivitas->data)
                            <tr>
                                <th>Data Tambahan</th>
                                <td>
                                    <pre class="bg-light p-2 rounded" style="font-size:0.8rem; max-height:200px; overflow-y:auto;">{{ json_encode($logAktivitas->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
