<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KnygaController;

Route::get('/', function () {
    return redirect('/knygos');
});

Route::get('/knygos', [KnygaController::class, 'index']);