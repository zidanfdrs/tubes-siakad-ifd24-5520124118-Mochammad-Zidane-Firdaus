<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\KrsController as AdminKrsController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\JadwalController as MahasiswaJadwalController;
use App\Http\Controllers\Mahasiswa\KrsController as MahasiswaKrsController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard redirect
Route::get('/dashboard', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('mahasiswa.dashboard');
    }
    return redirect()->route('login');
})->middleware('auth')->name('dashboard');

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('dosen', DosenController::class, ['names' => 'admin.dosen']);
    Route::resource('mahasiswa', MahasiswaController::class, ['names' => 'admin.mahasiswa']);
    Route::resource('matakuliah', MataKuliahController::class, ['names' => 'admin.matakuliah']);
    Route::resource('jadwal', JadwalController::class, ['names' => 'admin.jadwal']);
    Route::resource('krs', AdminKrsController::class, ['names' => 'admin.krs']);
});

// Mahasiswa Routes
Route::prefix('mahasiswa')->middleware(['auth', 'mahasiswa'])->group(function () {
    Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('mahasiswa.dashboard');
    Route::get('/jadwal', [MahasiswaJadwalController::class, 'index'])->name('mahasiswa.jadwal.index');
    Route::get('/krs', [MahasiswaKrsController::class, 'index'])->name('mahasiswa.krs.index');
    Route::post('/krs', [MahasiswaKrsController::class, 'store'])->name('mahasiswa.krs.store');
    Route::delete('/krs/{krs}', [MahasiswaKrsController::class, 'destroy'])->name('mahasiswa.krs.destroy');
    Route::get('/krs/export', [MahasiswaKrsController::class, 'export'])->name('mahasiswa.krs.export');
    
    // Settings
    Route::get('/settings', [\App\Http\Controllers\Mahasiswa\SettingController::class, 'index'])->name('mahasiswa.settings');
    Route::post('/settings', [\App\Http\Controllers\Mahasiswa\SettingController::class, 'update'])->name('mahasiswa.settings.update');
});

