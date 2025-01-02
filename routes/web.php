<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KetersediaanController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProxyController;

Route::get('/', fn() => view('pages.main'));
Route::get('/pengajuan/cara', fn() => view('pages.dashboard.pengajuan.cara'));

Route::get('/auth/signin', [AuthController::class, 'showSignIn'])->name('auth.signin');
Route::post('/auth/signin', [AuthController::class, 'signin']);

Route::get('/auth/signup', [AuthController::class, 'showSignUp'])->name('auth.signup');
Route::post('/auth/signup', [AuthController::class, 'signup']);

Route::post('/auth/signout', [AuthController::class, 'signout'])->name('auth.signout');

Route::middleware(['auth', 'role:admin,nasabah'])->prefix('dashboard')->group(function () {
    Route::get('/pengajuan', [PengajuanController::class, 'getMyPengajuan'])->name('dashboard.pengajuan');

    Route::get('/pengajuan/manajemen', [PengajuanController::class, 'getMyVerifikasi'])->name('dashboard.pengajuan.manajemen');

    Route::get('/pengajuan/preview/{id}', [PengajuanController::class, 'getMyPreview'])->name('dashboard.pengajuan.preview');
    Route::get('/pengajuan/edit/{id}', [PengajuanController::class, 'getMyEdit'])->name('dashboard.pengajuan.edit');

    Route::get('/pengajuan/ketersediaan', [KetersediaanController::class, 'getAll'])->name('dashboard.pengajuan.ketersediaan.main');

    Route::get('/pengajuan/ketersediaan/{id}', [KetersediaanController::class, 'show'])->name('ketersediaan.preview');
    Route::post('/pengajuan/ketersediaan', [KetersediaanController::class, 'store'])->name('ketersediaan.store');
    Route::put('/pengajuan/ketersediaan/{id}', [KetersediaanController::class, 'update'])->name('ketersediaan.update');
    Route::delete('/pengajuan/ketersediaan/{id}', [KetersediaanController::class, 'destroy'])->name('ketersediaan.destroy');

    Route::post('/pengajuan/submit', [PengajuanController::class, 'submit'])->name('pengajuan.submit');
    Route::put('/pengajuan/edit/{id}', [PengajuanController::class, 'update'])->name('pengajuan.edit');
    Route::delete('/pengajuan/delete/{id}', [PengajuanController::class, 'destroy'])->name('pengajuan.delete');
});

Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::get('/', [PengajuanController::class, 'dashboardStats'])->name('dashboard.main');

    Route::get('/pengajuan/verifikasi', [PengajuanController::class, 'getListPengajuan'])->name('dashboard.pengajuan.verifikasi');
    Route::put('/pengajuan/preview/update/{id}', [PengajuanController::class, 'updateAdminPreview'])->name('pengajuan.update');
});
