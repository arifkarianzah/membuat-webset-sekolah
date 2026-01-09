<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\DataSiswaController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Siswa\DataDiriController;
use App\Http\Controllers\Siswa\BerkasController;
use App\Http\Controllers\Siswa\FormPendaftaranController;



Route::middleware('auth')->group(function () {

    // tampilkan form
    Route::get('/siswa/form-pendaftaran', [FormPendaftaranController::class, 'create'])
        ->name('siswa.form-pendaftaran');

    // SIMPAN FORM (INI YANG KURANG)
    Route::post('/siswa/form-pendaftaran', [FormPendaftaranController::class, 'store'])
        ->name('siswa.form-pendaftaran.store');

});



/*
|--------------------------------------------------------------------------
| HALAMAN UMUM
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| ADMIN (WAJIB LOGIN + ROLE ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Data Siswa (INI YANG KEMARIN ERROR)
        Route::get('/data-siswa', [DataSiswaController::class, 'index'])
            ->name('data-siswa');

        // Verifikasi Berkas
        Route::get('/verifikasi', [VerifikasiController::class, 'index'])
            ->name('verifikasi');

        Route::put('/verifikasi/{id}', [VerifikasiController::class, 'update'])
            ->name('verifikasi.update');

        // Laporan
        Route::get('/laporan', function () {
            return view('admin.laporan');
        })->name('laporan');
    });

/*
|--------------------------------------------------------------------------
| SISWA (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/siswa/dashboard', function () {
        return view('siswa.dashboard');
    })->name('siswa.dashboard');



    Route::middleware('auth')->group(function () {

    Route::get('/siswa/form-pendaftaran', function () {
        return view('siswa.form-pendaftaran');
    })->name('siswa.form-pendaftaran');

});


    Route::get('/siswa/data-diri', [DataDiriController::class, 'index'])
        ->name('siswa.data-diri');

    Route::post('/siswa/data-diri', [DataDiriController::class, 'store'])
        ->name('siswa.data-diri.store');

    Route::get('/siswa/upload-berkas', [BerkasController::class, 'index'])
        ->name('siswa.upload-berkas');

    Route::post('/siswa/upload-berkas', [BerkasController::class, 'store'])
        ->name('siswa.upload-berkas.store');

    Route::get('/siswa/status', function () {
        return view('siswa.status');
    })->name('siswa.status');

    Route::get('/siswa/pengumuman', function () {
        return view('siswa.pengumuman');
    })->name('siswa.pengumuman');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
