<?php

namespace App\Models\Operasional;

use App\Models\MasterData\Kelas;
use App\Models\MasterData\Prestasi;
use App\Models\MasterData\Siswa;
use App\Models\MasterData\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InputPrestasi extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel yang didefinisikan secara eksplisit.
     * * @var string
     */
    protected $table = 'input_prestasi';

    /**
     * Kolom yang dapat diisi melalui mass assignment.
     * * @var array
     */
    protected $fillable = [
        'kode_transaksi',
        'siswa_id',
        'prestasi_id',
        'kelas_id',
        'user_id',
        'tahun_ajaran_id',
        'waktu',
        'keterangan',
    ];

    /**
     * Casting tipe data kolom.
     * * @var array
     */
    protected $casts = [
        'waktu' => 'datetime',
    ];

    /**
     * Relasi ke Siswa
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /**
     * Relasi ke Master Prestasi
     */
    public function prestasi(): BelongsTo
    {
        return $this->belongsTo(Prestasi::class, 'prestasi_id');
    }

    /**
     * Relasi ke Kelas
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi ke User (Staff/Admin yang menginput)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Tahun Ajaran
     */
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }
}