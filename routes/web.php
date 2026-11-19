<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\Warga\LaporanController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Warga\ProfileController;


Route::view('/', 'welcome')->name('home');

Auth::routes();

Route::middleware(['auth', 'isAdmin'])->prefix('/admin') ->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});

Route::middleware(['auth', 'isWarga'])->prefix('/warga') -> group(function () {
    Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('warga.dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/buat', [LaporanController::class, 'create'])->name('laporan.create');
});
