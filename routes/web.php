<?php

use App\Http\Controllers\CupboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/cupboard', action: [CupboardController::class, 'index'])->name('cupboard.index');

