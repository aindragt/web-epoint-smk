@extends('layouts.app')

@section('title', 'Detail Prestasi')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Detail Prestasi</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('operasional.input-prestasi.index') }}">Input Prestasi</a></li>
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
                                <th style="width:35%">Kode Transaksi</th>
                                <td><code>{{ $inputPrestasi->kode_transaksi }}</code></td>
                            </tr>
                            <tr>
                                <th>Tanggal Prestasi</th>
                                <td>{{ $inputPrestasi->waktu->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Siswa</th>
                                <td>
                                    <strong>{{ $inputPrestasi->siswa->nama_lengkap ?? '-' }}</strong>
                                    <br><small>NIS: {{ $inputPrestasi->siswa->nis ?? '-' }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Kelas</th>
                                <td>{{ $inputPrestasi->kelas->nama_kelas ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Prestasi</th>
                                <td>
                                    {{ $inputPrestasi->prestasi->nama_prestasi ?? '-' }}
                                    <br><small>Kategori: {{ $inputPrestasi->prestasi->kategori->nama_kategori ?? '-' }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Poin</th>
                                <td><span class="badge bg-success fs-6">+{{ $inputPrestasi->prestasi->point ?? 0 }}</span></td>
                            </tr>
                            <tr>
                                <th>Diinput Oleh</th>
                                <td>{{ $inputPrestasi->user->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Keterangan</th>
                                <td>{{ $inputPrestasi->keterangan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Tahun Ajaran</th>
                                <td>{{ $inputPrestasi->tahunAjaran->nama ?? '-' }} - {{ $inputPrestasi->tahunAjaran->semester ?? '-' }}</td>
                            </tr>
                        </table>

                        <div class="mt-3">
                            <a href="{{ route('operasional.input-prestasi.edit', $inputPrestasi->id) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-2"></i> Edit
                            </a>
                            <a href="{{ route('operasional.input-prestasi.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Siswa</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width:35%">NIS</th>
                                <td>{{ $inputPrestasi->siswa->nis ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td>{{ $inputPrestasi->siswa->nama_lengkap ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kelas</th>
                                <td>{{ $inputPrestasi->kelas->nama_kelas ?? '-' }}</td>
                            </tr>
                        </table>

                        <a href="{{ route('master-data.siswa.show', $inputPrestasi->siswa_id) }}"
                           class="btn btn-info">
                            <i class="bi bi-person me-2"></i> Lihat Detail Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
