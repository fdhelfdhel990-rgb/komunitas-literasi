<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\JoinUsController;
use App\Http\Controllers\Api\MediaPartnerController;
use App\Http\Controllers\Api\PublicationController;
use App\Http\Controllers\Api\SettingController;
use Illuminate\Support\Facades\Route;

// === PUBLIC CONTENT (Read-Only) ===
Route::get('/home', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/settings', [SettingController::class, 'index']);

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{slug}', [BookController::class, 'show']);

// === PUBLIC AUTH ===
Route::post('/login', [AuthController::class, 'login']);

Route::get('/publications', [PublicationController::class, 'index']);
Route::get('/publications/{slug}', [PublicationController::class, 'show'])->name('api.publications.show');

Route::get('/media-partners', [MediaPartnerController::class, 'index']);

Route::get('/join-us', [JoinUsController::class, 'index']);
Route::get('/events', [JoinUsController::class, 'events']);
Route::get('/events/{slug}', [JoinUsController::class, 'showEvent']);

// === PROTECTED ROUTES ===
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
