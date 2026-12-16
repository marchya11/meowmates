<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KucingController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Member\PengajuanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LaporanController;


// Halaman publik (tamu dan adopter)
Route::get('/', [MemberController::class, 'index'])
    ->name('member.index')->middleware('isMember');
Route::get('detail-kucing/{kucing}', [MemberController::class, 'detailKucing'])
    ->name('member.detailKucing')->middleware('isMember');

// Hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::post('/register-member', [AuthController::class, 'registerMember'])->name('registerMember');
    Route::post('/login-member', [AuthController::class, 'loginMember'])->name('loginMember');
});

// Hanya untuk yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ===== MEMBER (harus login sebagai adopter) =====
Route::middleware(['auth', 'isMember'])->group(function () {
    Route::prefix('member')->name('member.')->group(function () {
        Route::get('/profil', [MemberController::class, 'tampilProfil'])->name('profil');
        Route::put('/profil', [MemberController::class, 'updateProfil'])->name('profil.update');

        Route::get('/ganti-password', [MemberController::class, 'tampilGantiPassword'])->name('ganti-password');
        Route::put('/ganti-password', [MemberController::class, 'updateGantiPassword'])->name('ganti-password.update');

        // ===== PENGAJUAN ADOPSI (Tahap 5) =====
        Route::get('/ajukan/{kucing}', [PengajuanController::class, 'create'])->name('pengajuan.create');
        Route::post('/ajukan', [PengajuanController::class, 'store'])->name('pengajuan.store');
        Route::get('/adopsi-saya', [PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/adopsi-saya/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
        Route::put('/adopsi-saya/{pengajuan}/batal', [PengajuanController::class, 'batal'])->name('pengajuan.batal');
        Route::get('/adopsi-saya/{pengajuan}/bukti', [PengajuanController::class, 'bukti'])->name('pengajuan.bukti');
    });
});

// ===== ADMIN =====
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [DashboardController::class, 'tampilProfil'])->name('profil');
        Route::put('/profil', [DashboardController::class, 'updateProfil'])->name('profil.update');

        Route::get('/ganti-password', [DashboardController::class, 'tampilGantiPassword'])->name('ganti-password');
        Route::put('/ganti-password', [DashboardController::class, 'updateGantiPassword'])->name('ganti-password.update');

        // ===== TRANSAKSI PENGAJUAN ADMIN =====
        Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
        Route::put('/pengajuan/{pengajuan}/proses', [AdminPengajuanController::class, 'proses'])->name('pengajuan.proses');
        Route::get('/pengajuan/{pengajuan}/bukti', [AdminPengajuanController::class, 'bukti'])->name('pengajuan.bukti');
                // ===== EXPORT EXCEL =====
        Route::get('/export-kucing', [LaporanController::class, 'kucingExcel'])->name('export.kucing');
    });

    // ===== MASTER DATA =====
    Route::prefix('admin/master')->name('admin.master.')->group(function () {
        Route::resource('kucing', KucingController::class);

        Route::put('user/reset-password/{user}', [UserController::class, 'resetPassword'])->name('user.resetPassword');
        Route::resource('user', UserController::class);
    });
});