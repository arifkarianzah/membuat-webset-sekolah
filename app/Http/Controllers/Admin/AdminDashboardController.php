<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BerkasSiswa;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalSiswa'       => User::where('role', 'siswa')->count(),
            'berkasMasuk'      => BerkasSiswa::count(),
            'menungguVerifikasi' => BerkasSiswa::where('status', 'Menunggu')->count(),
            'diterima'         => BerkasSiswa::where('status', 'Diterima')->count(),
        ]);
    }
}
