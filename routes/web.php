<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintAttachmentController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\ComplaintStatusController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class);
    });

    Route::middleware('role:masyarakat')->group(function () {
        Route::get('/complaints/create', [
            ComplaintController::class,
            'create'
        ])->name('complaints.create');

        Route::post('/complaints', [
            ComplaintController::class,
            'store'
        ])->name('complaints.store');
    });

    Route::resource('complaints', ComplaintController::class)
        ->only(['index', 'show', 'edit', 'update', 'destroy']);

    Route::post(
        '/complaints/{complaint}/attachments',
        [ComplaintAttachmentController::class, 'store']
    )->name('complaints.attachments.store');

    Route::delete(
        '/attachments/{attachment}',
        [ComplaintAttachmentController::class, 'destroy']
    )->name('attachments.destroy');

    Route::post(
        '/complaints/{complaint}/responses',
        [ResponseController::class, 'store']
    )->middleware('role:admin')
     ->name('complaints.responses.store');

    Route::patch(
        '/complaints/{complaint}/status',
        [ComplaintStatusController::class, 'update']
    )->middleware('role:admin')
     ->name('complaints.status.update');
});

require __DIR__.'/auth.php';
