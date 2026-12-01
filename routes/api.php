<?php

use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminProjectController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::prefix('portfolio')->group(function () {
    Route::get('/profile', [PortfolioController::class, 'profile']);
    Route::get('/skills', [PortfolioController::class, 'skills']);
    Route::get('/projects', [PortfolioController::class, 'projects']);
    Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail']);
    Route::get('/experiences', [PortfolioController::class, 'experiences']);
    Route::get('/certificates', [PortfolioController::class, 'certificates']);
});

// Endpoint yang digunakan halaman Latihan 6 melalui Fetch API.
Route::get('/skills', [PortfolioController::class, 'skillsForFrontend']);
Route::get('/projects', [PortfolioController::class, 'projectsForFrontend']);
Route::get('/certificates', [PortfolioController::class, 'certificatesForFrontend']);
Route::post('/portfolio/messages', [ContactController::class, 'sendApi'])
    ->middleware('throttle:5,1');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/admin/projects', [AdminProjectController::class, 'index']);
    Route::post('/admin/projects', [AdminProjectController::class, 'store']);
    Route::get('/admin/projects/{id}', [AdminProjectController::class, 'show']);
    Route::put('/admin/projects/{id}', [AdminProjectController::class, 'update']);
    Route::patch('/admin/projects/{id}', [AdminProjectController::class, 'update']);
    Route::delete('/admin/projects/{id}', [AdminProjectController::class, 'destroy']);
});
