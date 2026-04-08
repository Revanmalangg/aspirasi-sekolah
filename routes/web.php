<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PelaporanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AspirasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [PelaporanController::class, 'index'])->name('dashboard');

    Route::resource('pelaporan', PelaporanController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('aspirasi', AspirasiController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';