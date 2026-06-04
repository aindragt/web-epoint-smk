<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MasterData\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    /**
     * Tampilkan daftar guru
     */
    public function index(Request $request)
    {
        $query = Guru::with('user');

        if ($request->has('search') && !empty($request->search)) {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%');
            });
        }

        $guru = $query->orderBy('nama_lengkap')->paginate(15);

        return view('master-data.guru.index', compact('guru'));
    }

    /**
     * Tampilkan form tambah guru
     */
    public function create()
    {
        return view('master-data.guru.create');
    }

    /**
     * Simpan data guru baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:guru|max:50',
            'nuptk' => 'nullable|unique:guru|max:50',
            'nama_lengkap' => 'required|max:255',
            'tempat_lahir' => 'nullable|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|max:20',
            'alamat' => 'nullable',
            'no_telp' => 'nullable|max:20',
            'pendidikan_terakhir' => 'nullable|max:100',
            'jabatan' => 'nullable|max:100',
            'email' => 'nullable|email|unique:users,email',
            'username' => 'required|unique:users,username|max:100',
        ]);

        // Buat user baru
        $user = User::create([
            'nama' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make('guru123'),
            'hak_akses' => 'guru',
            'is_active' => true,
        ]);

        // Assign Spatie role
        $user->assignRole('guru');

        // Buat data guru
        $guru = Guru::create([
            'user_id' => $user->id,
            'nip' => $request->nip,
            'nuptk' => $request->nuptk,
            'nama_lengkap' => $request->nama_lengkap,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'jabatan' => $request->jabatan,
        ]);

        return redirect()->route('master-data.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan. Password default: guru123');
    }

    /**
     * Tampilkan detail guru
     */
    public function show(Guru $guru)
    {
        $guru->load(['user', 'waliKelas']);
        return view('master-data.guru.show', compact('guru'));
    }

    /**
     * Tampilkan form edit guru
     */
    public function edit(Guru $guru)
    {
        return view('master-data.guru.edit', compact('guru'));
    }

    /**
     * Update data guru
     */
    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nip' => 'required|max:50|unique:guru,nip,' . $guru->id,
            'nuptk' => 'nullable|max:50|unique:guru,nuptk,' . $guru->id,
            'nama_lengkap' => 'required|max:255',
            'tempat_lahir' => 'nullable|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|max:20',
            'alamat' => 'nullable',
            'no_telp' => 'nullable|max:20',
            'pendidikan_terakhir' => 'nullable|max:100',
            'jabatan' => 'nullable|max:100',
            'email' => 'nullable|email|unique:users,email,' . $guru->user_id,
        ]);

        // Update user
        $guru->user->update([
            'nama' => $request->nama_lengkap,
            'email' => $request->email,
        ]);

        // Update guru
        $guru->update($request->except(['email', 'username']));

        return redirect()->route('master-data.guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    /**
     * Hapus guru
     */
    public function destroy(Guru $guru)
    {
        if ($guru->waliKelas()->exists()) {
            return redirect()->route('master-data.guru.index')
                ->with('error', 'Guru masih menjadi wali kelas.');
        }

        $userId = $guru->user_id;
        $guru->delete();
        User::where('id', $userId)->delete();

        return redirect()->route('master-data.guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }

    /**
     * Reset password guru
     */
    public function resetPassword(Guru $guru)
    {
        $guru->user->update([
            'password' => Hash::make('guru123')
        ]);

        return redirect()->route('master-data.guru.show', $guru->id)
            ->with('success', 'Password berhasil direset ke: guru123');
    }
}