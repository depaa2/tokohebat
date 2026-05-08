<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::prefix('fix')->group(function () {
    // Auth routes (public)
    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');
    
    // ========== ADMIN ONLY ==========
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        
        // Test endpoint untuk admin
        Route::get('/admin/test', function () {
            return response()->json([
                'status' => true,
                'message' => 'Anda adalah ADMIN!'
            ]);
        });
        
        // Lihat semua user (hanya admin)
        Route::get('/admin/users', function () {
            $users = User::all();
            return response()->json([
                'status' => true,
                'users' => $users
            ]);
        });
    });
});