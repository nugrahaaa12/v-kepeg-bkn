<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN UTAMA (Otomatis cek login)
Route::get('/', function () {
    // Jika user sudah login, langsung gass masuk ke V-Kepeg
    if (auth()->check()) {
        return redirect()->route('vkepeg');
    }
    // Jika belum login, tendang ke halaman login Breeze
    return redirect()->route('login');
});

// 2. HALAMAN V-KEPEG (Pameran Virtual 3D)
// Dijaga ketat oleh middleware 'auth' agar tidak bisa diintip tanpa login
Route::get('/vkepeg', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('vkepeg');

// 3. HALAMAN DASHBOARD (Bawaan Breeze, tetap dipertahankan jika nanti butuh)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 4. MANAGEMENT PROFILE USER (Bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Memuat rute autentikasi bawaan dari Laravel Breeze (login, register, logout, dll)
require __DIR__.'/auth.php';