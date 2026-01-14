<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\AntrianController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\AntrianAdminController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'login_proses'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [AntrianController::class, 'index'])->name('dashboard');

        Route::post('/antrian', [AntrianController::class, 'store'])->name('antrian.store');

        Route::patch('/antrian/{antrian}/cancel', [AntrianController::class, 'cancel'])->name('antrian.cancel');
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    });

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard Admin (opsional)
        Route::get('/dashboard', function () {
            return view('admin.dashboard.dashboard');
        })->name('dashboard');

        // POLI
        Route::get('/polis', [PoliController::class, 'index'])->name('polis.index');
        Route::post('/polis', [PoliController::class, 'store'])->name('polis.store');
        Route::patch('/polis/{poli}', [PoliController::class, 'update'])->name('polis.update');
        Route::delete('/polis/{poli}', [PoliController::class, 'destroy'])->name('polis.destroy');

        // DOKTER
        Route::get('/dokters', [DokterController::class, 'index'])->name('dokters.index');
        Route::post('/dokters', [DokterController::class, 'store'])->name('dokters.store');
        Route::patch('/dokters/{dokter}', [DokterController::class, 'update'])->name('dokters.update');
        Route::delete('/dokters/{dokter}', [DokterController::class, 'destroy'])->name('dokters.destroy');

        // ANTRIAN
        Route::get('/antrian', [AntrianAdminController::class, 'index'])->name('antrian.index');
        Route::post('/antrian/call-next', [AntrianAdminController::class, 'callNext'])->name('antrian.callNext');
        Route::patch('/antrian/{antrian}/status', [AntrianAdminController::class, 'updateStatus'])->name('antrian.updateStatus');
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    });
