<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CalculadoraController;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard/delete/{id}', [DashboardController::class, 'delete'])->name('dashboard.delete');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('dashboard/store', [DashboardController::class, 'store'])->name('dashboard.store');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard/update/{id}', [DashboardController::class, 'update'])->name('dashboard.update');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard/show/{id}', [DashboardController::class, 'show'])->name('dashboard.show');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('calculadora', [CalculadoraController::class, 'index'])->name('calculadora');
});

require __DIR__.'/settings.php';

