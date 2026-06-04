<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // =============================================
        // DEFINISI PERMISSIONS
        // =============================================
        $permissions = [
            // Master Data
            'master-data.jurusan',
            'master-data.kelas',
            'master-data.tahun-ajaran',
            'master-data.guru',
            'master-data.siswa',
            'master-data.kategori-pelanggaran',
            'master-data.pelanggaran',
            'master-data.kategori-prestasi',
            'master-data.prestasi',

            // Operasional
            'operasional.kelas-siswa',
            'operasional.input-pelanggaran',
            'operasional.input-prestasi',
            'operasional.log-aktivitas',

            // Management
            'management.users',

            // Laporan
            'laporan.siswa',
            'laporan.kelas',
            'laporan.ranking',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // =============================================
        // DEFINISI ROLES + ASSIGN PERMISSIONS
        // =============================================

        // SUPERADMIN — akses penuh ke semua
        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);
        $superadmin->syncPermissions(Permission::all());

        // ADMIN — akses penuh kecuali beberapa operasional sensitif
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'master-data.jurusan',
            'master-data.kelas',
            'master-data.tahun-ajaran',
            'master-data.guru',
            'master-data.siswa',
            'master-data.kategori-pelanggaran',
            'master-data.pelanggaran',
            'master-data.kategori-prestasi',
            'master-data.prestasi',
            'operasional.kelas-siswa',
            'operasional.input-pelanggaran',
            'operasional.input-prestasi',
            'operasional.log-aktivitas',
            'management.users',
            'laporan.siswa',
            'laporan.kelas',
            'laporan.ranking',
        ]);

        // BK — input + siswa master data + laporan
        $bk = Role::firstOrCreate(['name' => 'bk', 'guard_name' => 'web']);
        $bk->syncPermissions([
            'master-data.siswa',
            'master-data.kategori-pelanggaran',
            'master-data.pelanggaran',
            'master-data.kategori-prestasi',
            'master-data.prestasi',
            'operasional.kelas-siswa',
            'operasional.input-pelanggaran',
            'operasional.input-prestasi',
            'laporan.siswa',
            'laporan.kelas',
            'laporan.ranking',
        ]);

        // GURU — hanya input pelanggaran/prestasi + laporan kelas
        $guru = Role::firstOrCreate(['name' => 'guru', 'guard_name' => 'web']);
        $guru->syncPermissions([
            'operasional.input-pelanggaran',
            'operasional.input-prestasi',
            'laporan.kelas',
            'laporan.ranking',
        ]);

        // SISWA — hanya lihat laporan siswa & ranking
        $siswa = Role::firstOrCreate(['name' => 'siswa', 'guard_name' => 'web']);
        $siswa->syncPermissions([
            'laporan.siswa',
            'laporan.ranking',
        ]);

        // ORTU — sama seperti siswa
        $ortu = Role::firstOrCreate(['name' => 'ortu', 'guard_name' => 'web']);
        $ortu->syncPermissions([
            'laporan.siswa',
            'laporan.ranking',
        ]);

        // =============================================
        // ASSIGN ROLE KE EXISTING USERS BERDASARKAN hak_akses
        // =============================================
        $roleMap = [
            'superadmin' => 'superadmin',
            'admin'      => 'admin',
            'bk'         => 'bk',
            'guru'       => 'guru',
            'siswa'      => 'siswa',
            'ortu'       => 'ortu',
        ];

        User::withTrashed()->get()->each(function (User $user) use ($roleMap) {
            $roleName = $roleMap[$user->hak_akses] ?? null;
            if ($roleName) {
                $user->syncRoles([$roleName]);
            }
        });

        $this->command->info('Roles, permissions, dan assignment ke users selesai.');
    }
}
