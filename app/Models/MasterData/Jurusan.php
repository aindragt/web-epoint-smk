<?php

namespace App\Models\MasterData;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jurusan extends Model
{
    use SoftDeletes;

    protected $table = 'jurusan';
    
    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi'
    ];
    // protected $guarded = [
    //     'id',
    // ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    // Relasi ke Kelas (untuk nanti)
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'jurusan_id');
    }
}