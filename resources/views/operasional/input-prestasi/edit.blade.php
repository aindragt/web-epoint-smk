@extends('layouts.app')

@section('title', 'Edit Input Prestasi')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Edit Input Prestasi</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('operasional.input-prestasi.index') }}">Input Prestasi</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Prestasi</h3>
                <div class="card-tools">
                    <a href="{{ route('operasional.input-prestasi.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                {{-- Info Read-Only --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <strong>Kode Transaksi:</strong> <code>{{ $inputPrestasi->kode_transaksi }}</code>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <strong>Siswa:</strong> {{ $inputPrestasi->siswa->nis }} - {{ $inputPrestasi->siswa->nama_lengkap }}
                            <br>
                            <strong>Kelas:</strong> {{ $inputPrestasi->kelas->nama_kelas ?? '-' }}
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('operasional.input-prestasi.update', $inputPrestasi->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="prestasi_id" class="form-label">
                                    Jenis Prestasi <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('prestasi_id') is-invalid @enderror"
                                        id="prestasi_id" name="prestasi_id" required>
                                    <option value="">Pilih Prestasi</option>
                                    @foreach($prestasi as $p)
                                        <option value="{{ $p->id }}"
                                                data-point="{{ $p->point }}"
                                                {{ old('prestasi_id', $inputPrestasi->prestasi_id) == $p->id ? 'selected' : '' }}>
                                            [{{ $p->kategori->nama_kategori ?? 'Umum' }}]
                                            {{ $p->nama_prestasi }} ({{ $p->point }} poin)
                                        </option>
                                    @endforeach
                                </select>
                                @error('prestasi_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="waktu" class="form-label">
                                    Tanggal Prestasi <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local"
                                       class="form-control @error('waktu') is-invalid @enderror"
                                       id="waktu" name="waktu"
                                       value="{{ old('waktu', $inputPrestasi->waktu->format('Y-m-d\TH:i')) }}"
                                       required>
                                @error('waktu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Informasi Poin</label>
                                <div class="alert alert-success">
                                    <i class="bi bi-trophy-fill me-2"></i>
                                    Poin: <span id="poin-terpilih">{{ $inputPrestasi->prestasi->point ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Diinput Oleh</label>
                                <div class="alert alert-info">
                                    <i class="bi bi-person-badge me-2"></i>
                                    {{ $inputPrestasi->user->nama ?? 'Tidak diketahui' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                  id="keterangan" name="keterangan" rows="3"
                                  placeholder="Masukkan keterangan tambahan (opsional)">{{ old('keterangan', $inputPrestasi->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Perhatian:</strong> Mengubah data prestasi akan mempengaruhi perhitungan poin siswa.
                    </div>

                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-2"></i> Update Prestasi
                    </button>
                    <a href="{{ route('operasional.input-prestasi.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x"></i> Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const prestasiSelect = document.getElementById('prestasi_id');
    const poinTerpilih   = document.getElementById('poin-terpilih');

    prestasiSelect.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        poinTerpilih.textContent = opt.dataset.point || 0;
    });
});
</script>
@endpush
