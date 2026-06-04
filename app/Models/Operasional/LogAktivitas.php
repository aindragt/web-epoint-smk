<?php

namespace App\Models\Operasional;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogAktivitas extends Model
{
    use SoftDeletes;

    protected $table = 'log_aktivitas';

    protected $fillable = [
        'user_id',
        'aktivitas',
        'modul',
        'data',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'data'       => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper statis: catat aktivitas
     */
    public static function catat(string $aktivitas, string $modul, array $data = []): void
    {
        try {
            self::create([
                'user_id'    => auth()->id(),
                'aktivitas'  => $aktivitas,
                'modul'      => $modul,
                'data'       => $data ?: null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Log tidak boleh menghentikan proses utama
            \Log::warning('Gagal mencatat log aktivitas: ' . $e->getMessage());
        }
    }
}
