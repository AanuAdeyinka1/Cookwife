<?php

use App\Modules\Auth\AuthController;

Route::get('/test', function () {
    return response()->json(['message' => 'Hello World']);
});

Route::post('/register', [AuthController::class, 'register'])->name('register');
