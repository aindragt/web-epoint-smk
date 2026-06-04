@extends('layouts.app')

@section('title', 'Detail Jenis Prestasi')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Detail Jenis Prestasi</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('master-data.prestasi.index') }}">Jenis Prestasi</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Prestasi</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 30%">Kategori</th>
                                <td>
                                    <span class="badge bg-info">{{ $prestasi->kategori->nama_kategori ?? '-' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Nama Prestasi</th>
                                <td>{{ $prestasi->nama_prestasi }}</td>
                            </tr>
                            <tr>
                                <th>Poin</th>
                                <td><span class="badge bg-success">{{ $prestasi->point }}</span></td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $prestasi->deskripsi }}</td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $prestasi->created_at ? $prestasi->created_at->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Diperbarui</th>
                                <td>{{ $prestasi->updated_at ? $prestasi->updated_at->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                        </table>
                        
                        <div class="mt-3">
                            <a href="{{ route('master-data.prestasi.edit', $prestasi->id) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-2"></i> Edit
                            </a>
                            <a href="{{ route('master-data.prestasi.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Statistik Penggunaan</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-success"><i class="bi bi-star"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Frekuensi Penggunaan</span>
                                <span class="info-box-number">{{ $prestasi->inputPrestasi_count ?? 0 }} kali</span>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning mt-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Catatan:</strong> Prestasi yang sudah digunakan tidak dapat dihapus.
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Kategori</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Kategori:</strong> {{ $prestasi->kategori->nama_kategori ?? '-' }}</p>
                        <p><strong>Deskripsi Kategori:</strong> {{ $prestasi->kategori->deskripsi ?? '-' }}</p>
                        <a href="{{ route('master-data.kategori-prestasi.show', $prestasi->kategori_id) }}" 
                           class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> Lihat Detail Kategori
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection