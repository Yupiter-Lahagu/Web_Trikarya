<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// =========================
// USERS CRUD
// =========================
Route::resource('users', UserController::class);

// =========================
// LOAD AUTH ROUTES (PENTING)
// =========================
require __DIR__.'/auth.php';