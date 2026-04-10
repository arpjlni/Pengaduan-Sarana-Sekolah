<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\AspirasiController as AdminAspirasi;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\AspirasiController as SiswaAspirasi;

// Auth
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('auth.admin')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Aspirasi
    Route::get('/aspirasi', [AdminAspirasi::class, 'index'])->name('aspirasi.index');
    Route::get('/aspirasi/{aspirasi}', [AdminAspirasi::class, 'show'])->name('aspirasi.show');
    Route::patch('/aspirasi/{aspirasi}/status', [AdminAspirasi::class, 'updateStatus'])->name('aspirasi.status');
    Route::patch('/aspirasi/{aspirasi}/feedback', [AdminAspirasi::class, 'beriFeedback'])->name('aspirasi.feedback');

    // Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::patch('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // Siswa
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::patch('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update')->whereNumber('siswa');
    Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy')->whereNumber('siswa');
});

// Siswa Routes
Route::prefix('siswa')->name('siswa.')->middleware('auth.siswa')->group(function () {
    Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');
    Route::get('/aspirasi/buat', [SiswaAspirasi::class, 'create'])->name('aspirasi.create');
    Route::post('/aspirasi', [SiswaAspirasi::class, 'store'])->name('aspirasi.store');
    Route::get('/aspirasi/history', [SiswaAspirasi::class, 'history'])->name('aspirasi.history');
    Route::get('/aspirasi/{aspirasi}', [SiswaAspirasi::class, 'show'])->name('aspirasi.show');
});
