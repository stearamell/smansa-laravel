<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// ── Halaman utama → redirect ke daftar siswa ──
Route::get('/', fn() => redirect()->route('siswa.index'));

// ── Kembali ke Website Utama ──
define('WEBSITE_URL', env('WEBSITE_URL', 'http://localhost:63342/smansa_integrated/index.html'));
Route::get('/website', fn() => redirect(WEBSITE_URL))->name('website');

// ── API Publik (tidak butuh login) — untuk landing page website ──
Route::prefix('api/public')->group(function () {
    Route::get('/siswa',  [PublicController::class, 'siswa'])->name('public.siswa');
    Route::get('/stats',  [PublicController::class, 'stats'])->name('public.stats');
    Route::get('/kelas',  [PublicController::class, 'kelas'])->name('public.kelas');
});

// ── Auth ──
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::post('/password/change', [AuthController::class, 'changePassword'])
    ->middleware('auth')->name('password.change');

// ── Siswa CRUD ──
Route::middleware('auth')->group(function () {
    Route::resource('siswa', SiswaController::class);
    Route::get('/siswa-export',  [SiswaController::class, 'export'])->name('siswa.export');
    Route::post('/siswa-import', [SiswaController::class, 'import'])->name('siswa.import');
});
