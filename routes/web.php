<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalAcaraController;
use App\Http\Controllers\PaketLayananController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\RencanaPromosiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    return redirect()->route('dashboard');
})->name('login.post');

Route::resource('paket-layanan', PaketLayananController::class)
    ->parameters(['paket-layanan' => 'paketLayanan']);

Route::resource('pemesanan', PemesananController::class);

Route::resource('jadwal-acara', JadwalAcaraController::class)
    ->parameters(['jadwal-acara' => 'jadwalAcara']);

Route::resource('rencana-promosi', RencanaPromosiController::class)
    ->parameters(['rencana-promosi' => 'rencanaPromosi']);
