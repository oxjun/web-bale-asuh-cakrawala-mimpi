<?php

use App\Http\Controllers\Admin\AnakAsuhController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonasiAdminController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\KebutuhanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/tentang-kami', [PublicController::class, 'tentangKami'])->name('tentang');
Route::get('/kegiatan', [PublicController::class, 'kegiatan'])->name('kegiatan');

Route::get('/donasi', [DonasiController::class, 'form'])->name('donasi.form');
Route::post('/donasi', [DonasiController::class, 'store'])->name('donasi.store');
Route::get('/donasi/pembayaran/{order_id}', [DonasiController::class, 'pembayaran'])->name('donasi.pembayaran');
Route::post('/donasi/simulasi/{order_id}', [DonasiController::class, 'simulasi'])->name('donasi.simulasi');
Route::get('/donasi/status/{order_id}', [DonasiController::class, 'status'])->name('donasi.status');
Route::get('/donasi/status/{order_id}/cek', [DonasiController::class, 'cekStatus'])->name('donasi.cek-status');

Route::post('/midtrans/callback', [DonasiController::class, 'callback'])->name('midtrans.callback');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('anak-asuh', AnakAsuhController::class)
            ->parameters(['anak-asuh' => 'anakAsuh'])
            ->except(['show']);

        Route::resource('donasi', DonasiAdminController::class)
            ->parameters(['donasi' => 'donasi'])
            ->except(['show']);

        Route::resource('kebutuhan', KebutuhanController::class)
            ->parameters(['kebutuhan' => 'kebutuhan'])
            ->except(['show']);
        Route::patch('kebutuhan/{kebutuhan}/status', [KebutuhanController::class, 'toggleStatus'])
            ->name('kebutuhan.toggle-status');

        Route::resource('jadwal', JadwalController::class)
            ->parameters(['jadwal' => 'jadwal'])
            ->except(['show']);
    });