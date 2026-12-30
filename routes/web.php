<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KeretaController;
use App\Http\Controllers\RuteKeretaController;
use App\Http\Controllers\StasiunController;
// Route::get('/', function () {
//     return view('welcome');
// });


// Route untuk halaman utama
Route::get('/', [KeretaController::class, 'index'])->name('home');

// Route untuk KeretaController
Route::get('/kereta', [KeretaController::class, 'index'])->name('kereta.index');
Route::get('/kereta/create', [KeretaController::class, 'create'])->name('kereta.create');
Route::post('/kereta/store', [KeretaController::class, 'store'])->name('kereta.store');
Route::get('/kereta/{kereta}/edit', [KeretaController::class, 'edit'])->name('kereta.edit');
Route::put('/kereta/{kereta}/update', [KeretaController::class, 'update'])->name('kereta.update');
Route::delete('/kereta/{kereta}/delete', [KeretaController::class, 'destroy'])->name('kereta.destroy');

// Route untuk RuteKeretaController
Route::resource('rute_kereta', RuteKeretaController::class);
Route::get('/rute_kereta/create', [RuteKeretaController::class, 'create'])->name('rute_kereta.create');
Route::post('/rute_kereta/store', [RuteKeretaController::class, 'store'])->name('rute_kereta.store');
Route::get('/rute_kereta/{rute_kereta}/edit', [RuteKeretaController::class, 'edit'])->name('rute_kereta.edit');
Route::put('/rute_kereta/{rute_kereta}/update', [RuteKeretaController::class, 'update'])->name('rute_kereta.update');
Route::delete('/rute_kereta/{rute_kereta}/delete', [RuteKeretaController::class, 'destroy'])->name('rute_kereta.destroy');

// Route untuk StasiunController
Route::get('/stasiun', [StasiunController::class, 'index'])->name('stasiun.index');
Route::get('/stasiun/create', [StasiunController::class, 'create'])->name('stasiun.create');
Route::post('/stasiun/store', [StasiunController::class, 'store'])->name('stasiun.store');
Route::get('/stasiun/{stasiun}/edit', [StasiunController::class, 'edit'])->name('stasiun.edit');
Route::put('/stasiun/{stasiun}/update', [StasiunController::class, 'update'])->name('stasiun.update');
Route::delete('/stasiun/{stasiun}/delete', [StasiunController::class, 'destroy'])->name('stasiun.destroy');
