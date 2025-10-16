<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UsersController;

use App\Http\Controllers\Api\AuthController;

Route::prefix('v1')->group(function () {
    // === AUTH ROUTES ===
    Route::post('/register', [AuthController::class, 'register'])->name('api.auth.register');
    Route::post('/login',    [AuthController::class, 'login'])->name('api.auth.login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me',      [AuthController::class, 'me'])->name('api.auth.me');
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');

        // Users CRUD
        Route::get('/users',          [UsersController::class, 'index'])->name('api.users.index');
        Route::post('/users',         [UsersController::class, 'store'])->name('api.users.store');
        Route::get('/users/{id}',     [UsersController::class, 'show'])->name('api.users.show');
        Route::post('/users/{id}',    [UsersController::class, 'update'])->name('api.users.update');
        Route::delete('/users/{id}',  [UsersController::class, 'destroy'])->name('api.users.destroy');
    });
});

