<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComputerController;
use App\Http\Controllers\UsageController;
use App\Http\Controllers\DashboardController;

require __DIR__ . '/auth.php';

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('computers', ComputerController::class);
    Route::resource('usages', UsageController::class);
});
