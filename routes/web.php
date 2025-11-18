<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AuthCheck;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AbsenController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KelolaSiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\GuruProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;

/*
|--------------------------------------------------------------------------
| AUTH LOGIN / LOGOUT
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // PASTIKAN DI LUAR PREFIX ADMIN

/*
|--------------------------------------------------------------------------
| LUPA PASSWORD
|--------------------------------------------------------------------------
*/
Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetCode'])->name('password.sendCode');
Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.resetForm');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset');

/*
|--------------------------------------------------------------------------
| Redirect Halaman Utama
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect('/admin/guru'));

/*
|--------------------------------------------------------------------------
| ROUTE ADMIN & GURU
|--------------------------------------------------------------------------
*/
// Route::middleware(AuthCheck::class)->group(function () {

    // ----------------- ADMIN -----------------
    // Admin Guru
    Route::prefix('admin/guru')->name('guru.')->group(function () {
        Route::get('/', [GuruController::class, 'index'])->name('index');
        Route::post('/', [GuruController::class, 'store'])->name('store');
        Route::put('/{id}', [GuruController::class, 'update'])->name('update');
        Route::delete('/{id}', [GuruController::class, 'destroy'])->name('destroy');
    });

    // Admin Siswa
    Route::prefix('admin/siswa')->name('siswa.')->group(function () {
        Route::get('/', [KelolaSiswaController::class, 'index'])->name('index');
        Route::get('/create', [KelolaSiswaController::class, 'create'])->name('create');
        Route::post('/', [KelolaSiswaController::class, 'store'])->name('store');
        Route::get('/{id}', [KelolaSiswaController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [KelolaSiswaController::class, 'edit'])->name('edit');
        Route::put('/{id}', [KelolaSiswaController::class, 'update'])->name('update');
        Route::delete('/{id}', [KelolaSiswaController::class, 'destroy'])->name('destroy');
    });

    // Admin Jurusan
    Route::prefix('admin/jurusan')->name('admin.jurusan.')->group(function () {
        Route::get('/', [JurusanController::class, 'index'])->name('index');
        Route::get('/create', [JurusanController::class, 'create'])->name('create');
        Route::post('/', [JurusanController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [JurusanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [JurusanController::class, 'update'])->name('update');
        Route::delete('/{id}', [JurusanController::class, 'destroy'])->name('destroy');
    });

    // Admin Kelas
    Route::prefix('admin/kelas')->name('kelas.')->group(function () {
        Route::get('/', [KelasController::class, 'index'])->name('index');
        Route::get('/create', [KelasController::class, 'create'])->name('create');
        Route::post('/', [KelasController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [KelasController::class, 'edit'])->name('edit');
        Route::put('/{id}', [KelasController::class, 'update'])->name('update');
        Route::delete('/{id}', [KelasController::class, 'destroy'])->name('destroy');
    });

    // Admin Laporan
    Route::prefix('admin/laporan')->name('laporan.')->group(function () {
        Route::get('/siswa', [LaporanController::class, 'laporanSiswa'])->name('siswa');
        Route::get('/guru', [LaporanController::class, 'laporanGuru'])->name('guru');
        Route::get('/export', [LaporanController::class, 'exportExcel'])->name('exportExcel');
        Route::get('/export-guru', [LaporanController::class, 'exportExcelGuru'])->name('exportExcelGuru');
    });

    // Admin Absen
    Route::prefix('admin/absen')->name('absen.')->group(function () {
        Route::get('/siswa', [AbsenController::class, 'createSiswa'])->name('siswa');
        Route::post('/siswa/store', [AbsenController::class, 'storeSiswa'])->name('siswa.store');
        Route::get('/guru', [AbsenController::class, 'createGuru'])->name('guru.create');
        Route::post('/guru/store', [AbsenController::class, 'storeGuru'])->name('guru.store');
    });

    // Admin Import
    Route::get('/admin/halaman-import', [PageController::class, 'showImportPage'])->name('import.page');
    Route::get('/admin/laporan-absen', [AbsenController::class, 'laporan'])->name('absen.laporan');

    // ----------------- GURU -----------------
    Route::prefix('guruu')->name('guruu.')->group(function () {
        // Kehadiran
        Route::get('/rekap-kehadiran', [KehadiranController::class, 'index'])->name('kehadiran.index');
        Route::get('/rekap-kehadiran/export', [KehadiranController::class, 'exportExcel'])->name('kehadiran.export');

        // Profil
        Route::get('/guru/profil', [GuruProfileController::class, 'index'])->name('guru.profil');
        Route::get('/guru/profil/edit', [GuruProfileController::class, 'edit'])->name('guru.profil.edit');
        Route::post('/guru/profil/update', [GuruProfileController::class, 'update'])->name('guru.profil.update');
    });

// });
