<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintAttachmentController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\ComplaintStatusController;
use App\Models\Complaint;

Route::view('/', 'pages.welcome-laporfas')->name('home');

Route::get('/dashboard', function () {
    $query = Complaint::query();

    // Masyarakat hanya melihat statistik laporan miliknya.
    // Admin melihat seluruh laporan.
    if (auth()->user()->role === 'masyarakat') {
        $query->where('user_id', auth()->id());
    }

    $totalLaporan = (clone $query)->count();

    $totalPending = (clone $query)
        ->where('status', 'pending')
        ->count();

    $totalProcessing = (clone $query)
        ->whereIn('status', ['verified', 'processing'])
        ->count();

    $totalCompleted = (clone $query)
        ->where('status', 'completed')
        ->count();

    $totalRejected = (clone $query)
        ->where('status', 'rejected')
        ->count();

    $recentComplaints = (clone $query)
        ->with('category')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalLaporan',
        'totalPending',
        'totalProcessing',
        'totalCompleted',
        'totalRejected',
        'recentComplaints'
    ));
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
