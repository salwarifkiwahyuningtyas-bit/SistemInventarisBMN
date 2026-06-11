<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InventarisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('inventaris', InventarisController::class);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () { 
    Route::get('/inventaris', [InventarisController::class, 'index']); 
});

Route::middleware(['auth', 'admin']) -> group(function () {
    Route::get('/inventaris/create', [InventarisController::class, 'create']);
    Route::post('/inventaris', [InventarisController::class, 'store']);
    Route::get('/inventaris/{id}/edit', [InventarisController::class, 'edit']);
    Route::put('/inventaris/{id}', [InventarisController::class, 'update']);
    Route::delete('/inventaris/{id}', [InventarisController::class, 'destroy']);
});


require __DIR__.'/auth.php';