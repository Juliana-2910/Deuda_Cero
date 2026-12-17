<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;

Route::get('/', function () {return view('dashboard.index');})->name('dashboard');

Route::resource('personas', PersonaController::class);
