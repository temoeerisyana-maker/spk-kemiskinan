<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpkController;

Route::get('/', function () {
    return redirect()->route('spk', ['halaman' => 'dashboard']);
});

Route::get('/spk/{halaman?}', [SpkController::class, 'halaman'])
    ->where('halaman', 'dashboard|data|kriteria|perhitungan|peringkat')
    ->name('spk');

Route::post('/bobot', [SpkController::class, 'bobot'])
    ->name('bobot');

Route::post('/impor', [SpkController::class, 'impor'])
    ->name('impor');
