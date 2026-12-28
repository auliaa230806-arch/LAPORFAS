
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\ResponseController;
use App\Http\Controllers\Api\ComplaintStatusController;

Route::middleware('auth:sanctum')->group(function () {

    // Kategori
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    // Laporan
    Route::get('/complaints', [ComplaintController::class, 'index']);
    Route::get('/complaints/{complaint}', [ComplaintController::class, 'show']);
    Route::post('/complaints', [ComplaintController::class, 'store']);
    Route::put('/complaints/{complaint}', [ComplaintController::class, 'update']);
    Route::delete('/complaints/{complaint}', [ComplaintController::class, 'destroy']);

    // Tanggapan
    Route::get('/complaints/{complaint}/responses', [ResponseController::class, 'index']);
    Route::post('/complaints/{complaint}/responses', [ResponseController::class, 'store']);

    // Status
    Route::patch('/complaints/{complaint}/status', [ComplaintStatusController::class, 'update']);
});
