<?php

use App\Http\Controllers\DokterController;
use Illuminate\Support\Facades\Route;

Route::get('/dokter', [DokterController::class, 'apiIndex']);
Route::get('/dokter/{id}', [DokterController::class, 'apiShow']);