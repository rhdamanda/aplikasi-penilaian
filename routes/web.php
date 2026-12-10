<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/profile/photo', [AuthController::class, 'updatePhoto'])->name('profile.photo.update');

    Route::resource('siswas', SiswaController::class);
    Route::resource('mata-pelajarans', MataPelajaranController::class);

    // Harus diletakkan sebelum Route::resource('nilais', ...)
    Route::get('/nilais/export-pdf', [NilaiController::class, 'exportPdf'])->name('nilais.exportPdf');
    Route::resource('nilais', NilaiController::class);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});