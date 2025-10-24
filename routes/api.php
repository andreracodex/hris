<?php

use App\Http\Controllers\Api\v1\AbsenController;
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\ContractController;
use App\Http\Controllers\Api\v1\GenerateTokenController;
use App\Http\Controllers\Api\v1\ImagesController;
use App\Http\Controllers\Api\v1\InfoController;
use App\Http\Controllers\Api\v1\JadwalController;
use App\Http\Controllers\Api\v1\UserApiController;
use App\Http\Controllers\Api\v1\WAController;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Route;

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



// Public routes

Route::post('/login', [AuthController::class, 'login']);
Route::post('/token/generator', GenerateTokenController::class);
Route::apiResource('/images', ImagesController::class);

// WA PORTAL
Route::apiResource('/info', WAController::class);
Route::apiResource('/absen', AbsenController::class);
Route::apiResource('/kontrak', ContractController::class);

Route::middleware('auth:sanctum')->group(function(){
    Route::apiResource('/employees', InfoController::class);
    Route::apiResource('/users', UserApiController::class);
    Route::apiResource('/jadwalshifts', JadwalController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
});

