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
                    <li class="breadcrumb-item"><a href="{{ route('operasional.input-prestasi.index') }}">Input Prestasi</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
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
                <h3 class="card-title">Form Input Prestasi</h3>
                <div class="card-tools">
                    <a href="{{ route('operasional.input-prestasi.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('operasional.input-prestasi.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="siswa_id" class="form-label">
                                    Pilih Siswa <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('siswa_id') is-invalid @enderror"
                                        id="siswa_id" name="siswa_id" required>
                                    <option value="">Pilih Siswa</option>
                                    @foreach($siswa as $s)
                                        @php $kelasAktif = $s->kelasSiswa->first()?->kelas; @endphp
                                        <option value="{{ $s->id }}"
                                                data-kelas="{{ $kelasAktif?->nama_kelas }}"
                                                {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                                            {{ $s->nis }} - {{ $s->nama_lengkap }}
                                            @if($kelasAktif)
                                                ({{ $kelasAktif->nama_kelas }})
                                            @else
                                                (Belum punya kelas)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('siswa_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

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
                                                {{ old('prestasi_id') == $p->id ? 'selected' : '' }}>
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
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="waktu" class="form-label">
                                    Tanggal Prestasi <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local"
                                       class="form-control @error('waktu') is-invalid @enderror"
                                       id="waktu" name="waktu"
                                       value="{{ old('waktu', now()->format('Y-m-d\TH:i')) }}"
                                       required>
                                @error('waktu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Informasi</label>
                                <div class="alert alert-info mb-2" id="info-kelas" style="display:none;">
                                    <i class="bi bi-info-circle-fill me-2"></i>
                                    Kelas: <span id="kelas-terpilih"></span>
                                </div>
                                <div class="alert alert-success" id="info-poin">
                                    <i class="bi bi-trophy-fill me-2"></i>
                                    Poin: <span id="poin-terpilih">0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                  id="keterangan" name="keterangan" rows="3"
                                  placeholder="Masukkan keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-trophy me-2"></i> Simpan Prestasi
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
    const siswaSelect   = document.getElementById('siswa_id');
    const prestasiSelect = document.getElementById('prestasi_id');
    const infoKelas     = document.getElementById('info-kelas');
    const kelasTerpilih = document.getElementById('kelas-terpilih');
    const poinTerpilih  = document.getElementById('poin-terpilih');

    siswaSelect.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const kelas = opt.dataset.kelas;
        if (kelas) {
            kelasTerpilih.textContent = kelas;
            infoKelas.style.display = '';
        } else {
            infoKelas.style.display = 'none';
        }
    });

    prestasiSelect.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        poinTerpilih.textContent = opt.dataset.point || 0;
    });

    // Trigger saat ada nilai lama (old input)
    if (siswaSelect.value)   siswaSelect.dispatchEvent(new Event('change'));
    if (prestasiSelect.value) prestasiSelect.dispatchEvent(new Event('change'));
});
</script>
@endpush
