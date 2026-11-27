<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

// Endpoint Publik (Belum punya token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// Endpoint Terproteksi (Wajib membawa Header Authorization: Bearer <token>)
Route::middleware('auth:sanctum')->group(function () {
Route::get('/profile', [AuthController::class, 'profile']);
route::put('/profile', [AuthController::class, 'updateProfile']);
route::put('/profile/password', [AuthController::class, 'updatePassword']);
route::post('/profile/photo', [AuthController::class, 'updateProfilePhoto']);
Route::post('/logout', [AuthController::class, 'logout']);
});