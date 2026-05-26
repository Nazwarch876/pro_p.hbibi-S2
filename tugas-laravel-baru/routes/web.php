<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockRequestController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN PAGE
|--------------------------------------------------------------------------
*/
Route::get('/admin', function () {
    return view('admin');
})->middleware(['auth', 'role:admin']);

/*
|--------------------------------------------------------------------------
| REDIRECT SETELAH LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/redirect', function () {
    if (auth()->user()->role === 'admin') {
        return redirect('/admin');
    }

    return redirect('/dashboard');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| AUTH + PROFILE + CRUD
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD
    Route::resource('categories', CategoryController::class);
    Route::resource('units', UnitController::class);
    Route::resource('branches', BranchController::class);
    Route::resource('items', ItemController::class);
    Route::resource('stock-requests', StockRequestController::class);
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Laravel Breeze / UI)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';