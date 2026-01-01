<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\KelasController;
use App\Http\Controllers\Api\PodcastController;

// --- Authentication Routes ---
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// --- Protected Routes (Memerlukan Token Sanctum) ---
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']);

    // Home
    Route::get('home', [HomeController::class, 'index']);

    // Kelas Management
    Route::get('kelas', [KelasController::class, 'index']);
    Route::get('kelas/{id}', [KelasController::class, 'detailKelas']);
    Route::get('mapel/{id}', [KelasController::class, 'detailMapel']);
    Route::post('kelas/ajukan', [KelasController::class, 'ajukanKelas']);

    // Ujian
    Route::get('ujian/{ujian_id}/kerjakan', [KelasController::class, 'kerjakanUjian']);
    Route::post('ujian/{ujianId}/submit', [KelasController::class, 'submitJawaban']);
    
    // Podcast
    Route::get('podcast', [PodcastController::class, 'index']);
});
