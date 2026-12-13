<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RekamMedisController;
use Illuminate\Support\Facades\Route;


Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/rekam-medis/{rekamMedis}', [PublicController::class, 'show'])->name('public.rekam-medis.show');


Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminLoginController::class, 'create'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminLoginController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/rekam-medis/export-pdf', [RekamMedisController::class, 'exportPdf'])->name('rekam-medis.pdf');
        Route::resource('rekam-medis', RekamMedisController::class)->parameters([
            'rekam-medis' => 'rekamMedis',
        ]);
    });
});
