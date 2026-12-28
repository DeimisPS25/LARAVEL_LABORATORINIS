<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KnygaController;
use App\Http\Controllers\StudentsController;

Route::get('/', function () {
    return redirect('/students');
});
Route::get('/dashboard', function () {
    return redirect()->route('students.index');
})->middleware(['auth'])->name('dashboard');

// Route::get('/knygos', [KnygaController::class, 'index']);

// Sąrašas matomas VISIEMS (prisijungusiems ir neprisijungusiems)
Route::get('/students', [StudentsController::class, 'index'])->name('students.index');

// Visi pakeitimai ir šalinimas / atkūrimas – TIK prisijungusiems
Route::middleware('auth')->group(function () {
    Route::get('students/trashed', [StudentsController::class, 'trashed'])->name('students.trashed');
    Route::post('students/{id}/restore', [StudentsController::class, 'restore'])->name('students.restore');
    Route::delete('students/{id}/forceDelete', [StudentsController::class, 'forceDelete'])->name('students.forceDelete');
    Route::resource('students', StudentsController::class)->except(['index']);
});
require __DIR__.'/auth.php';