<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Route Utama CV Publik
Route::get('/', [CvController::class, 'index'])->name('cv.index');
Route::post('/kirim-pesan', [CvController::class, 'kirimPesan'])->name('pesan.kirim');

// Route Autentikasi Admin (Login & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Halaman Admin Terproteksi Middleware Auth (Session)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/skill', [AdminController::class, 'storeSkill'])->name('admin.skill.store');
    Route::get('/skill/{id}/edit', [AdminController::class, 'editSkill'])->name('admin.skill.edit');
    Route::put('/skill/{id}', [AdminController::class, 'updateSkill'])->name('admin.skill.update');
    Route::delete('/skill/{id}', [AdminController::class, 'destroySkill'])->name('admin.skill.destroy');
    Route::get('/pesan', [AdminController::class, 'pesan'])->name('admin.pesan');
});

// Route Latihan Sebelumnya (Tetap Dipertahankan)
Route::get('/halo', function () {
    return 'Halo dari Laravel!';
});
Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');
Route::get('/sapa/{nama?}', function ($nama = 'Tamu') {
    return 'Halo, ' . $nama . '! Selamat datang di CV Laravel.';
});