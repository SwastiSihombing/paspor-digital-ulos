<?php

use App\Http\Controllers\Admin\BookingKunjunganController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FotoProsesController;
use App\Http\Controllers\Admin\JenisUlosController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\PenenunController;
use App\Http\Controllers\Admin\UlosController;
use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\CekPasporController;
use App\Http\Controllers\Publik\KunjunganController;
use App\Http\Controllers\Publik\MotifController;
use App\Http\Controllers\Publik\PasporUlosController;
use App\Http\Controllers\Publik\PenenunController as PenenunPublikController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ---- Halaman publik (tanpa login) ----

Route::get('/', BerandaController::class)->name('beranda');
Route::get('cek', CekPasporController::class)->name('cek');

// Alamat ini tercetak di QR, jadi jangan diubah setelah label dicetak.
Route::get('ulos/{ulos:kode_paspor}', PasporUlosController::class)
    ->name('paspor.show')
    ->missing(fn (Request $request) => PasporUlosController::halamanTidakDitemukan((string) $request->route('ulos')));

Route::get('penenun', [PenenunPublikController::class, 'index'])->name('penenun.index');
Route::get('penenun/{penenun:slug}', [PenenunPublikController::class, 'show'])->name('penenun.show');
Route::get('penenun/{penenun:slug}/kunjungi', [KunjunganController::class, 'create'])->name('kunjungan.create');
Route::post('penenun/{penenun:slug}/kunjungi', [KunjunganController::class, 'store'])
    ->middleware('throttle:booking')
    ->name('kunjungan.store');
Route::get('kunjungi/terima-kasih/{booking}', [KunjunganController::class, 'terimaKasih'])
    ->middleware('signed')
    ->name('kunjungan.terima-kasih');

Route::get('motif', [MotifController::class, 'index'])->name('motif.index');
Route::get('motif/{jenisUlos}', [MotifController::class, 'show'])->name('motif.show');

// ---- Halaman admin ----

Route::middleware(['auth', 'role:admin,verifikator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('password', [PasswordController::class, 'update'])->name('password.update');

        // Menghapus data hanya boleh dilakukan admin.
        Route::resource('penenun', PenenunController::class)
            ->parameters(['penenun' => 'penenun'])
            ->middlewareFor('destroy', 'role:admin');
        Route::patch('penenun/{penenun}/verifikasi', [PenenunController::class, 'verifikasi'])
            ->name('penenun.verifikasi');
        Route::patch('penenun/{penenun}/tolak', [PenenunController::class, 'tolak'])
            ->name('penenun.tolak');

        // Parameter ditulis eksplisit karena Laravel mengira "ulos" adalah jamak dari "ulo".
        Route::resource('jenis-ulos', JenisUlosController::class)
            ->parameters(['jenis-ulos' => 'jenisUlos'])
            ->middlewareFor('destroy', 'role:admin');

        Route::resource('ulos', UlosController::class)
            ->parameters(['ulos' => 'ulos'])
            ->middlewareFor('destroy', 'role:admin');
        // Menerbitkan dan mencabut paspor juga hanya boleh dilakukan admin.
        Route::patch('ulos/{ulos}/terbitkan', [UlosController::class, 'terbitkan'])
            ->middleware('role:admin')
            ->name('ulos.terbitkan');
        Route::patch('ulos/{ulos}/cabut', [UlosController::class, 'cabut'])
            ->middleware('role:admin')
            ->name('ulos.cabut');
        Route::get('ulos/{ulos}/qr', [UlosController::class, 'unduhQr'])
            ->name('ulos.qr');
        Route::get('ulos/{ulos}/label', [UlosController::class, 'label'])
            ->name('ulos.label');
        Route::post('ulos/{ulos}/foto-proses', [FotoProsesController::class, 'store'])
            ->name('ulos.foto-proses.store');
        Route::delete('ulos/{ulos}/foto-proses/{fotoProses}', [FotoProsesController::class, 'destroy'])
            ->name('ulos.foto-proses.destroy');

        Route::get('booking', [BookingKunjunganController::class, 'index'])
            ->name('booking.index');
        Route::patch('booking/{booking}/konfirmasi', [BookingKunjunganController::class, 'konfirmasi'])
            ->name('booking.konfirmasi');
        Route::patch('booking/{booking}/selesai', [BookingKunjunganController::class, 'selesai'])
            ->name('booking.selesai');
        Route::patch('booking/{booking}/batalkan', [BookingKunjunganController::class, 'batalkan'])
            ->name('booking.batalkan');
    });

require __DIR__.'/auth.php';
