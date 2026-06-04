<?php

namespace App\Http\Controllers\Operasional;

use App\Http\Controllers\Controller;
use App\Models\Operasional\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogAktivitasController extends Controller
{
    /**
     * Tampilkan daftar log aktivitas
     */
    public function index(Request $request)
    {
        $query = LogAktivitas::with('user');

        // Filter berdasarkan user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan modul
        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter berdasarkan keyword aktivitas
        if ($request->filled('search')) {
            $query->where('aktivitas', 'like', '%' . $request->search . '%');
        }

        $logs = $query->latest()->paginate(25);

        // Daftar user & modul untuk filter dropdown
        $userList  = User::orderBy('nama')->get();
        $modulList = LogAktivitas::select('modul')->distinct()->orderBy('modul')->pluck('modul');

        return view('operasional.log-aktivitas.index', compact('logs', 'userList', 'modulList'));
    }

    /**
     * Tampilkan detail log aktivitas
     */
    public function show(LogAktivitas $logAktivitas)
    {
        $logAktivitas->load('user');

        return view('operasional.log-aktivitas.show', compact('logAktivitas'));
    }

    /**
     * Hapus semua log aktivitas
     */
    public function clear(Request $request)
    {
        DB::beginTransaction();

        try {
            // Soft delete semua log
            LogAktivitas::query()->delete();

            DB::commit();

            return redirect()->route('operasional.log-aktivitas.index')
                ->with('success', 'Semua log aktivitas berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
