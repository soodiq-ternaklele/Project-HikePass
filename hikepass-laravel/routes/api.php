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

    Route::apiResource('jalur', JalurApiController::class);

    Route::apiResource('programs', ProgramApiController::class);
});
