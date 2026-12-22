<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JalurController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - HikePass
|--------------------------------------------------------------------------
|
| Halaman login/registrasi memakai session, sedangkan data jalur dan tiket
| hanya bisa diakses setelah pengguna masuk.
|
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('jalur', JalurController::class);
    Route::resource('tiket', TicketController::class);

    Route::resource('programs', ProgramController::class)->except(['show']);
});
