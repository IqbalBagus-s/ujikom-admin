<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// ── Guest only ────────────────────────────────────────────────────
Route::middleware('guest:admin')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// ── Auth required ─────────────────────────────────────────────────
Route::middleware('auth.admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // ── Profile Admin ─────────────────────────────────────────────
    Route::get('/profile',        [AdminController::class, 'profile'])->name('admin.profile');
    Route::get('/profile/edit',   [AdminController::class, 'profileEdit'])->name('admin.profile.edit');
    Route::put('/profile',        [AdminController::class, 'profileUpdate'])->name('admin.profile.update');

    // ── Pegawai ──────────────────────────────────────────────────
    Route::get('/pegawai',               [AdminController::class, 'pegawai'])->name('pegawai.index');
    Route::get('/pegawai/tambah',        [AdminController::class, 'create'])->name('pegawai.create');
    Route::post('/pegawai/tambah',       [AdminController::class, 'store'])->name('pegawai.store');

    Route::get('/pegawai/{id}',          [AdminController::class, 'show'])->name('pegawai.show');
    Route::get('/pegawai/{id}/edit',     [AdminController::class, 'edit'])->name('pegawai.edit');
    Route::put('/pegawai/{id}',          [AdminController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{id}',       [AdminController::class, 'destroy'])->name('pegawai.destroy');
});