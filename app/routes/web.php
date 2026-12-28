<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KabarController as AdminKabarController;
use App\Http\Controllers\Member\KabarController as MemberKabarController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Admin\KucingController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Member\PengajuanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LaporanController;

Route::get('/', [MemberController::class, 'index'])
    ->name('member.index')->middleware('isMember');
Route::get('detail-kucing/{kucing}', [MemberController::class, 'detailKucing'])
    ->name('member.detailKucing')->middleware('isMember');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::post('/register-member', [AuthController::class, 'registerMember'])->name('registerMember');
    Route::post('/login-member', [AuthController::class, 'loginMember'])->name('loginMember');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'isMember'])->group(function () {
    Route::prefix('member')->name('member.')->group(function () {
        Route::get('/profil', [MemberController::class, 'tampilProfil'])->name('profil');
        Route::put('/profil', [MemberController::class, 'updateProfil'])->name('profil.update');

        Route::get('/ganti-password', [MemberController::class, 'tampilGantiPassword'])->name('ganti-password');
        Route::put('/ganti-password', [MemberController::class, 'updateGantiPassword'])->name('ganti-password.update');

        Route::get('/ajukan/{kucing}', [PengajuanController::class, 'create'])->name('pengajuan.create');
        Route::post('/ajukan', [PengajuanController::class, 'store'])->name('pengajuan.store');
        Route::get('/adopsi-saya', [PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/adopsi-saya/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
        Route::put('/adopsi-saya/{pengajuan}/batal', [PengajuanController::class, 'batal'])->name('pengajuan.batal');
        Route::get('/adopsi-saya/{pengajuan}/bukti', [PengajuanController::class, 'bukti'])->name('pengajuan.bukti');
        Route::put('/adopsi-saya/{pengajuan}/minta-batal', [PengajuanController::class, 'mintaBatal'])->name('pengajuan.mintaBatal');

        Route::post('/adopsi-saya/{pengajuan}/kabar', [MemberKabarController::class, 'store'])->name('kabar.store');

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::get('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
        Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.bacaSemua');
    });
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [DashboardController::class, 'tampilProfil'])->name('profil');
        Route::put('/profil', [DashboardController::class, 'updateProfil'])->name('profil.update');

        Route::get('/ganti-password', [DashboardController::class, 'tampilGantiPassword'])->name('ganti-password');
        Route::put('/ganti-password', [DashboardController::class, 'updateGantiPassword'])->name('ganti-password.update');

        Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
        Route::put('/pengajuan/{pengajuan}/proses', [AdminPengajuanController::class, 'proses'])->name('pengajuan.proses');
        Route::get('/pengajuan/{pengajuan}/bukti', [AdminPengajuanController::class, 'bukti'])->name('pengajuan.bukti');
        Route::put('/pengajuan/{pengajuan}/batal-adopsi', [AdminPengajuanController::class, 'batalAdopsi'])->name('pengajuan.batalAdopsi');
        Route::put('/pengajuan/{pengajuan}/tolak-batal', [AdminPengajuanController::class, 'tolakBatal'])->name('pengajuan.tolakBatal');

        Route::get('/kabar', [AdminKabarController::class, 'index'])->name('kabar.index');
        Route::get('/kabar/{kabar}', [AdminKabarController::class, 'show'])->name('kabar.show');
        Route::put('/kabar/{kabar}/balas', [AdminKabarController::class, 'balas'])->name('kabar.balas');

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::get('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
        Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.bacaSemua');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');

        Route::get('/export-kucing', [LaporanController::class, 'kucingExcel'])->name('export.kucing');
    });

    Route::prefix('admin/master')->name('admin.master.')->group(function () {
        Route::resource('kucing', KucingController::class);

        Route::put('user/reset-password/{user}', [UserController::class, 'resetPassword'])->name('user.resetPassword');
        Route::resource('user', UserController::class);
    });
});