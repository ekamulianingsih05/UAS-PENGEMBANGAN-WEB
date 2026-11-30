<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GedeController;
use App\Http\Controllers\DyesthaController;
use App\Http\Controllers\EkaController;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// Route CRUD Dyestha Item
Route::get('/dyestha', [DyesthaController::class, 'index']);
Route::post('/dyestha', [DyesthaController::class, 'store']);
Route::put('/dyestha/{id}', [DyesthaController::class, 'update']);
Route::delete('/dyestha/{id}', [DyesthaController::class, 'destroy']);
Route::get('/eka', [EkaController::class, 'index']);

// Route CRUD Manajemen Keuangan Gede
Route::resource('gede', GedeController::class)->except(['create', 'show']);

// Route CRUD Skincare Eka
Route::get('/eka', [EkaController::class, 'index'])->name('eka.index');
Route::post('/eka', [EkaController::class, 'store'])->name('eka.store');
Route::put('/eka/{id}', [EkaController::class, 'update'])->name('eka.update');
Route::delete('/eka/{id}', [EkaController::class, 'destroy'])->name('eka.destroy');

require __DIR__.'/settings.php';