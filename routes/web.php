<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <-- Import fasad Auth
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\IzinController;
use App\Http\Controllers\Karyawan\IzinController as KaryawanIzinController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute Halaman Utama
Route::get('/', function () {
    return redirect()->route('login');
});

// RUTE UNTUK TAMU (YANG BELUM LOGIN)
// -----------------------------------------------------------------
Route::middleware('guest')->group(function () {
    
    // Rute untuk MENAMPILKAN form login
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');

    // Rute untuk MEMPROSES data login
    Route::post('login', [LoginController::class, 'login'])->name('login.process');
});


// RUTE UNTUK USER YANG SUDAH LOGIN
// -----------------------------------------------------------------
Route::middleware('auth')->group(function () {

    // Rute untuk LOGOUT
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Rute Dashboard Utama (Sebagai Pengarah)
    Route::get('/dashboard', function() {
        if(Auth::user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('karyawan.dashboard');
        }
    })->name('dashboard');

    // ==========================================================
    // === GRUP RUTE KHUSUS ADMIN ===
    // ==========================================================
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        
        // Rute: /admin/dashboard
        Route::get('/dashboard', function () {return view('admin.dashboard'); })->name('admin.dashboard');

        // --- CRUD Akun Karyawan ---
        Route::get('/kelola-akun', [AkunController::class, 'index'])->name('admin.akun.index');
        Route::get('/kelola-akun/tambah', [AkunController::class, 'create'])->name('admin.akun.create');
        Route::post('/kelola-akun', [AkunController::class, 'store'])->name('admin.akun.store');
        Route::post('/kelola-akun/{user}/reset', [AkunController::class, 'resetPassword'])->name('admin.akun.reset');
        Route::get('/kelola-akun/{user}/edit', [AkunController::class, 'edit'])->name('admin.akun.edit');
        Route::put('/kelola-akun/{user}', [AkunController::class, 'update'])->name('admin.akun.update');
        Route::post('/kelola-akun/{user}/toggle', [AkunController::class, 'toggleStatus'])->name('admin.akun.toggle');
        
        // --- Approval Izin ---
        Route::get('/approval-izin', [IzinController::class, 'index'])->name('admin.izin.index');
        Route::post('/approval-izin/{izin}/setujui', [IzinController::class, 'setujui'])->name('admin.izin.setujui');
        Route::post('/approval-izin/{izin}/tolak', [IzinController::class, 'tolak'])->name('admin.izin.tolak');

        // --- Laporan & Kalender ---
        Route::get('/rekap-laporan', function() {return "Halaman Rekap Laporan (TODO)";})->name('admin.laporan.index');
        Route::get('/kalender-kerja', function() {
            return "Halaman Kalender Kerja (TODO)";
        })->name('admin.kalender.index');
    
    });


    // ==========================================================
    // === GRUP RUTE KHUSUS KARYAWAN ===
    // (Ini bagian yang saya rapikan untuk Anda)
    // ==========================================================
    Route::middleware('role:karyawan')->prefix('karyawan')->group(function () {
        
        // Rute: /karyawan/dashboard
        Route::get('/dashboard', function () {return view('karyawan.dashboard'); })->name('karyawan.dashboard');

        
        // --- Fitur Izin / Sakit ---
        
       // Menampilkan halaman form untuk buat izin
        Route::get('/izin/tambah', [KaryawanIzinController::class, 'create'])->name('karyawan.izin.create');
        
        // Menyimpan data (submit) dari form izin
        Route::post('/izin', [KaryawanIzinController::class, 'store'])->name('karyawan.izin.store');

        // Menampilkan halaman riwayat izin/sakit
        Route::get('/izin/riwayat', [KaryawanIzinController::class, 'index'])->name('karyawan.izin.riwayat');

        // ... (Rute fitur absensi selfie akan ditambahkan di sini nanti) ...

    });

});