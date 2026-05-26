<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\NilaiController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/ranking', [NilaiController::class, 'ranking']);

Route::resource('siswa', SiswaController::class);
Route::resource('nilai', NilaiController::class);