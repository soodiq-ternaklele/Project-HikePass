<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JalurApiController;
use App\Http\Controllers\Api\ProgramApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - HikePass
|--------------------------------------------------------------------------
|
| Registrasi dan login mengembalikan JWT (Bearer token). Seluruh endpoint
| data jalur dilindungi middleware "jwt".
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('jwt')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);

    // Diberi prefix nama "api." agar tidak bentrok dengan route name resource web
    // (jalur.index / programs.index) yang dipakai redirect controller halaman.
    Route::apiResource('jalur', JalurApiController::class)->names('api.jalur');

    Route::apiResource('programs', ProgramApiController::class)->names('api.programs');
});
