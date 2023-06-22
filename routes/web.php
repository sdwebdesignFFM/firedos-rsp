<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\StickyNoteController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Boards
    Route::get('/boards/{board}', BoardController::class)->name('boards.show');

    // Sticky Notes
    Route::get('/boards/{board}/sticky-notes', [StickyNoteController::class, 'index'])->name('sticky-notes.index');
    Route::post('/boards/{board}/sticky-notes', [StickyNoteController::class, 'store'])->name('sticky-notes.store');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
