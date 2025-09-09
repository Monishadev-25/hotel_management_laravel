<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AdminLoginController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\RoomTypeController;

// Public site
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [HomeController::class, 'rooms']);

// Admin auth
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminLoginController::class, 'showLoginForm']);
    Route::post('/login', [AdminLoginController::class, 'login']);
    Route::post('/logout', [AdminLoginController::class, 'logout']);

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);

        
        Route::get('room-types/create', [RoomTypeController::class, 'create']);
        Route::post('room-types/store', [RoomTypeController::class, 'store']);  
        Route::get('room-types/list', [RoomTypeController::class, 'index']);  
        Route::get('room-types/edit/{id}', [RoomTypeController::class, 'edit']);
        Route::put('room-types/update/{id}', [RoomTypeController::class, 'update']);
        Route::delete('room-types/delete/{id}', [RoomTypeController::class, 'delete']); 
    });
});

