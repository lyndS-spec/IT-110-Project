<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::middleware(['auth', 'owner'])->group(function () {
    Route::get('manage-projects', [ProjectController::class, 'index']);
    Route::post('manage-projects', [ProjectController::class, 'store']);
    Route::put('manage-projects/{project}', [ProjectController::class, 'update']);
    Route::delete('manage-projects/{project}', [ProjectController::class, 'destroy']);
});

require __DIR__.'/settings.php';
