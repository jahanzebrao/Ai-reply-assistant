<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailReplyController;
use App\Http\Controllers\SupportReplyController;
use App\Http\Controllers\ReviewResponderController;
use App\Http\Controllers\LinkedinWriterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

// Test route
Route::get('/test', function() {
    return 'Laravel is working!';
});

Route::get('/', fn() => view('landing'));

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/email-reply', [EmailReplyController::class, 'index'])->name('email-reply');
    Route::post('/email-reply', [EmailReplyController::class, 'generate']);

    Route::get('/support-reply', [SupportReplyController::class, 'index'])->name('support-reply');
    Route::post('/support-reply', [SupportReplyController::class, 'generate']);

    Route::get('/review-responder', [ReviewResponderController::class, 'index'])->name('review-responder');
    Route::post('/review-responder', [ReviewResponderController::class, 'generate']);

    Route::get('/linkedin-writer', [LinkedinWriterController::class, 'index'])->name('linkedin-writer');
    Route::post('/linkedin-writer', [LinkedinWriterController::class, 'generate']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';