<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'foto',
        'no_telp',
        'alamat',
        'hak_akses',
        'is_active',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    /**
     * Accessor untuk URL foto
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && $this->foto !== 'default.jpg') {
            if (Storage::disk('public')->exists('users/' . $this->foto)) {
                return asset('storage/users/' . $this->foto);
            }
        }

        return asset('images/default-avatar.png');
    }

    /**
     * Accessor: nama role yang ditampilkan ke user
     */
    public function getRoleDisplayNameAttribute(): string
    {
        $map = [
            'superadmin' => 'Super Administrator',
            'admin'      => 'Administrator',
            'bk'         => 'Guru BK',
            'guru'       => 'Guru',
            'siswa'      => 'Siswa',
            'ortu'       => 'Orang Tua',
        ];

        // Gunakan Spatie role jika ada, fallback ke hak_akses
        $roleName = $this->getRoleNames()->first() ?? $this->hak_akses;
        return $map[$roleName] ?? ucfirst($roleName);
    }

    // =============================================
    // RELASI
    // =============================================

    public function guru()
    {
        return $this->hasOne(\App\Models\MasterData\Guru::class, 'user_id', 'id');
    }

    public function siswa()
    {
        return $this->hasOne(\App\Models\MasterData\Siswa::class, 'user_id', 'id');
    }

    public function logAktivitas()
    {
        return $this->hasMany(\App\Models\Operasional\LogAktivitas::class, 'user_id', 'id');
    }

    // =============================================
    // HELPER METHODS — BERBASIS SPATIE ROLE
    // =============================================

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('superadmin');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isGuru(): bool
    {
        return $this->hasRole('guru');
    }

    public function isBK(): bool
    {
        return $this->hasRole('bk');
    }

    public function isSiswa(): bool
    {
        return $this->hasRole('siswa');
    }

    public function isOrtu(): bool
    {
        return $this->hasRole('ortu');
    }

    public function canAccessAdmin(): bool
    {
        return $this->hasAnyRole(['superadmin', 'admin', 'bk']);
    }

    public function canInputData(): bool
    {
        return $this->hasAnyRole(['superadmin', 'admin', 'guru', 'bk']);
    }

    public function canManageMaster(): bool
    {
        return $this->hasAnyRole(['superadmin', 'admin']);
    }

    public function canManageUsers(): bool
    {
        return $this->hasAnyRole(['superadmin', 'admin']);
    }

    public function canDeleteUser(User $targetUser): bool
    {
        if ($this->hasRole('superadmin')) {
            return $targetUser->id !== $this->id && ! $targetUser->hasRole('superadmin');
        }

        if ($this->hasRole('admin')) {
            return ! $targetUser->hasAnyRole(['superadmin', 'admin'])
                && $targetUser->id !== $this->id;
        }

        return false;
    }

    public function canEditUser(User $targetUser): bool
    {
        if ($this->hasRole('superadmin')) {
            return true;
        }

        if ($this->hasRole('admin')) {
            return ! $targetUser->hasRole('superadmin');
        }

        return false;
    }
}
