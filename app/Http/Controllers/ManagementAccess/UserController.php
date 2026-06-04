<?php

namespace App\Http\Controllers\ManagementAccess;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Operasional\LogAktivitas;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /** Daftar role dan label tampilan */
    private function roleList(): array
    {
        return [
            'superadmin' => 'Super Admin',
            'admin'      => 'Admin',
            'guru'       => 'Guru',
            'bk'         => 'Guru BK',
            'siswa'      => 'Siswa',
            'ortu'       => 'Orang Tua',
        ];
    }

    public function index(Request $request)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk melihat daftar user.');
        }

        $query = User::with('roles');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'LIKE', "%{$request->search}%")
                  ->orWhere('username', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $users    = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $roleList = $this->roleList();

        return view('management-access.users.index', compact('users', 'roleList'));
    }

    public function create()
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin'])) {
            abort(403);
        }

        $roleList = $this->roleList();
        return view('management-access.users.create', compact('roleList'));
    }

    public function store(Request $request)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin'])) {
            abort(403);
        }

        $request->validate([
            'nama'      => 'required|string|max:255',
            'username'  => 'required|string|max:100|unique:users,username',
            'email'     => 'nullable|email|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'role'      => 'required|in:superadmin,admin,guru,bk,siswa,ortu',
            'no_telp'   => 'nullable|string|max:20',
            'alamat'    => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        // Hanya superadmin yang boleh buat user superadmin
        if ($request->role === 'superadmin' && ! Auth::user()->hasRole('superadmin')) {
            return back()->withErrors(['role' => 'Hanya Super Admin yang dapat membuat user Super Admin.'])->withInput();
        }

        $user = User::create([
            'nama'      => $request->nama,
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'hak_akses' => $request->role,   // tetap simpan untuk backward compat
            'no_telp'   => $request->no_telp,
            'alamat'    => $request->alamat,
            'is_active' => $request->boolean('is_active', true),
        ]);

        // Assign Spatie role
        $user->assignRole($request->role);

        LogAktivitas::catat(
            'Menambah user: ' . $user->username . ' (' . $request->role . ')',
            'USER_MANAGEMENT',
            ['user_id' => $user->id, 'role' => $request->role]
        );

        return redirect()->route('management-access.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin']) && Auth::id() !== $user->id) {
            abort(403);
        }

        $user->load('roles');

        if ($user->hasAnyRole(['guru', 'bk'])) {
            $user->load('guru');
        } elseif ($user->hasRole('siswa')) {
            $user->load(['siswa', 'siswa.kelasSiswa.kelas']);
        }

        return view('management-access.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin']) && Auth::id() !== $user->id) {
            abort(403);
        }

        $roleList = $this->roleList();
        return view('management-access.users.edit', compact('user', 'roleList'));
    }

    public function update(Request $request, User $user)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin']) && Auth::id() !== $user->id) {
            abort(403);
        }

        $rules = [
            'nama'      => 'required|string|max:255',
            'username'  => 'required|string|max:100|unique:users,username,' . $user->id,
            'email'     => 'nullable|email|unique:users,email,' . $user->id,
            'no_telp'   => 'nullable|string|max:20',
            'alamat'    => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];

        if (Auth::user()->hasAnyRole(['superadmin', 'admin'])) {
            $rules['role'] = 'required|in:superadmin,admin,guru,bk,siswa,ortu';
        }

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $request->validate($rules);

        // Hanya superadmin bisa upgrade ke superadmin
        if ($request->has('role') && $request->role === 'superadmin' && ! Auth::user()->hasRole('superadmin')) {
            return back()->withErrors(['role' => 'Hanya Super Admin yang dapat mengubah user menjadi Super Admin.'])->withInput();
        }

        // Jangan turunkan superadmin terakhir
        if ($user->hasRole('superadmin') && $request->filled('role') && $request->role !== 'superadmin') {
            $superadminCount = User::role('superadmin')->count();
            if ($superadminCount <= 1) {
                return back()->withErrors(['role' => 'Tidak dapat mengubah Super Admin terakhir.'])->withInput();
            }
        }

        $data = [
            'nama'      => $request->nama,
            'username'  => $request->username,
            'email'     => $request->email,
            'no_telp'   => $request->no_telp,
            'alamat'    => $request->alamat,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->filled('role') && Auth::user()->hasAnyRole(['superadmin', 'admin'])) {
            $data['hak_akses'] = $request->role;
            $user->syncRoles([$request->role]);
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        LogAktivitas::catat(
            'Mengupdate user: ' . $user->username,
            'USER_MANAGEMENT',
            $request->except(['password', 'password_confirmation'])
        );

        if (Auth::user()->hasAnyRole(['superadmin', 'admin'])) {
            return redirect()->route('management-access.users.index')
                ->with('success', 'User berhasil diperbarui.');
        }

        return redirect()->route('management-access.users.show', $user->id)
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin'])) {
            abort(403);
        }

        if ($user->guru) {
            return back()->with('error', 'User tidak dapat dihapus karena masih terhubung dengan data guru.');
        }

        if ($user->siswa) {
            return back()->with('error', 'User tidak dapat dihapus karena masih terhubung dengan data siswa.');
        }

        if ($user->hasRole('superadmin') && User::role('superadmin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus Super Admin terakhir.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $username = $user->username;
        $user->delete();

        LogAktivitas::catat('Menghapus user: ' . $username, 'USER_MANAGEMENT', ['deleted_user_id' => $user->id]);

        return redirect()->route('management-access.users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    public function toggleActive(Request $request, User $user)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin'])) {
            abort(403);
        }

        if ($user->id === Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Anda tidak dapat mengubah status akun Anda sendiri.'], 400);
        }

        if ($user->hasRole('superadmin') && User::role('superadmin')->count() <= 1) {
            return response()->json(['success' => false, 'message' => 'Tidak dapat menonaktifkan Super Admin terakhir.'], 400);
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        LogAktivitas::catat(
            ($user->is_active ? 'Mengaktifkan' : 'Menonaktifkan') . ' user: ' . $user->username,
            'USER_MANAGEMENT'
        );

        return response()->json(['success' => true, 'is_active' => $user->is_active, 'message' => 'Status user berhasil diubah.']);
    }

    public function resetPassword(Request $request, User $user)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin'])) {
            abort(403);
        }

        $user->update(['password' => Hash::make('password123')]);

        LogAktivitas::catat('Reset password user: ' . $user->username, 'USER_MANAGEMENT');

        return back()->with('success', 'Password user berhasil direset ke: password123');
    }
}
