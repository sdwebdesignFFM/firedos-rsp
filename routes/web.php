<?php

use App\Http\Controllers\StickyNoteController;
use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['auth']], function () {

    Route::redirect('/', '/dashboard');
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Pinboard
    Route::get('/pinboard', [StickyNoteController::class, 'index'])->name('pinboard');
});

require __DIR__ . '/auth.php';
