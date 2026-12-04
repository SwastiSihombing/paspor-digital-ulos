<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JenisUlosController;
use App\Http\Controllers\Admin\PenenunController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:admin,verifikator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('penenun', PenenunController::class)
            ->parameters(['penenun' => 'penenun']);
        Route::patch('penenun/{penenun}/verifikasi', [PenenunController::class, 'verifikasi'])
            ->name('penenun.verifikasi');
        Route::patch('penenun/{penenun}/tolak', [PenenunController::class, 'tolak'])
            ->name('penenun.tolak');

        // Parameter ditulis eksplisit karena Laravel mengira "ulos" adalah jamak dari "ulo".
        Route::resource('jenis-ulos', JenisUlosController::class)
            ->parameters(['jenis-ulos' => 'jenisUlos']);
    });

require __DIR__.'/auth.php';
