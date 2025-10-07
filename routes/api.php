<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoboController;
use App\Http\Controllers\ContaController;
use App\Http\Controllers\ArquivoConfiguracaoController;
use App\Http\Controllers\ArquivoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin routes
    Route::middleware('admin')->group(function () {
        Route::apiResource('robos', RoboController::class);
    });

    // Cliente routes
    Route::middleware('cliente')->group(function () {
        Route::apiResource('contas', ContaController::class);
        Route::apiResource('configuracoes', ArquivoConfiguracaoController::class);
        Route::apiResource('arquivos', ArquivoController::class);
    });

    Route::get('/me', [UserController::class, 'me']);
});