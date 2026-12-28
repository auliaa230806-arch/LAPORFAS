<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\ResponseController;
use App\Http\Controllers\Api\ComplaintStatusController;

// AUTENTIKASI PUBLIK

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:6,1');

// AUTENTIKASI WAJIB

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // KATEGORI

    Route::get('/categories', [CategoryController::class, 'index']);

    Route::get('/categories/{category}', [CategoryController::class, 'show']);

    Route::post('/categories', [CategoryController::class, 'store']);

    Route::put('/categories/{category}', [CategoryController::class, 'update']);

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    // LAPORAN

    Route::get('/complaints', [ComplaintController::class, 'index']);

    Route::get('/complaints/{complaint}', [ComplaintController::class, 'show']);

    Route::post('/complaints', [ComplaintController::class, 'store']);

    Route::put('/complaints/{complaint}', [ComplaintController::class, 'update']);

    Route::delete('/complaints/{complaint}', [ComplaintController::class, 'destroy']);

    // TANGGAPAN

    Route::get('/complaints/{complaint}/responses', [
        ResponseController::class,
        'index'
    ]);

    Route::post('/complaints/{complaint}/responses', [
        ResponseController::class,
        'store'
    ]);

    // PERUBAHAN STATUS

    Route::patch('/complaints/{complaint}/status', [
        ComplaintStatusController::class,
        'update'
    ]);

});
