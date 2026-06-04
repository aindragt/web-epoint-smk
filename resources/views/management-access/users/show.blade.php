@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6"><h3 class="mb-0">Detail User</h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('management-access.users.index') }}">Users</a></li>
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
                        <h3 class="card-title">Informasi User: <strong>{{ $user->username }}</strong></h3>
                        <div class="card-tools">
                            <a href="{{ route('management-access.users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                            <a href="{{ route('management-access.users.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama</th>
                                <td>{{ $user->nama }}</td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td><code>{{ $user->username }}</code></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $user->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td>
                                    @foreach($user->getRoleNames() as $role)
                                        <span class="badge bg-primary">{{ $role }}</span>
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <th>No. Telepon</th>
                                <td>{{ $user->no_telp ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $user->alamat ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Non-aktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Bergabung</th>
                                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>

                        {{-- Reset Password --}}
                        @can('management.users')
                        <form action="{{ route('management-access.users.reset-password', $user->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Reset password user {{ $user->username }} ke password123?')">
                            @csrf
                            <button type="submit" class="btn btn-outline-warning btn-sm">
                                <i class="bi bi-key me-1"></i> Reset Password
                            </button>
                        </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
