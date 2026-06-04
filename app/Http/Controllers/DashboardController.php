<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class DashboardController extends Controller implements HasMiddleware
{
    /**
     * Define middleware for the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('check.user.active'),
        ];
    }

    /**
     * Display dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Untuk sementara, hanya tampilkan view admin dashboard
        // Nanti bisa ditambahkan logic redirect berdasarkan role
        return $this->adminDashboard();
    }

    /**
     * Admin Dashboard - Data Statis
     */
    public function adminDashboard()
    {
        // Data statis untuk sementara
        $data = [
            'user' => Auth::user(),
            'pageTitle' => 'Dashboard Admin',
            'statistik' => [
                'total_siswa' => 150,
                'total_guru' => 25,
                'total_kelas' => 12,
                'total_pelanggaran' => 45,
                'total_prestasi' => 30,
            ],
            'menuAktif' => 'dashboard',
        ];

        return view('dashboard.admin', $data);
    }
}