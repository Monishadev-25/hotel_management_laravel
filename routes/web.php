<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AdminLoginController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\RoomTypeController;
use App\Http\Controllers\Frontend\UserAuthController;
use App\Http\Controllers\Frontend\BookingController;


// Public site
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [HomeController::class, 'rooms']);
Route::get('/room-details/{id}', [HomeController::class, 'roomDetails']);
Route::view('/contact', 'web.contact');


Route::get('register', [UserAuthController::class, 'showRegister'])->name('register');
Route::post('register', [UserAuthController::class, 'register']);

//User Auth
Route::get('login', [UserAuthController::class, 'showLogin'])->name('login');
Route::post('login', [UserAuthController::class, 'login']);

Route::post('logout', [UserAuthController::class, 'logout'])->name('logout');

// Protected route
Route::middleware('auth')->get('/account', function () {
    return view('web.account');
});

Route::middleware('auth')->group(function () {
    Route::get('/account', [BookingController::class, 'account']);
    Route::get('/book/{room}', [BookingController::class, 'create'])->name('booking.form');
    Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
});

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

