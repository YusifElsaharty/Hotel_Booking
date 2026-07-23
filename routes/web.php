<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AdminController;


Route::middleware('guest')->group(function () {


    Route::view('/register', 'frontend.register')->name('register');
    Route::view('/login', 'frontend.login')->name('login');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});



Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('/rooms', [CustomerController::class, 'rooms'])->name('rooms');
Route::get('/rooms/search', [CustomerController::class, 'searchRooms'])->name('rooms.search');
Route::view('/room-details', 'frontend.room_details')->name('room.details');
Route::view('/about', 'frontend.about')->name('about');
Route::view('/contact', 'frontend.contact')->name('contact');


Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/booking', [CustomerController::class, 'showBooking'])->name('booking');
    Route::post('/book-room', [CustomerController::class, 'storeBooking'])->name('book.room');
    Route::get('/my-bookings', [CustomerController::class, 'myBookings'])->name('my.bookings');
});


Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    
    Route::get('/front-admin', [AdminController::class, 'dashboard'])->name('front.admin');
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/rooms', [AdminController::class, 'rooms'])->name('admin.rooms');
        Route::get('/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
        Route::post('/rooms/store', [AdminController::class, 'storeRoom'])->name('admin.rooms.store');
    });

    
   
});
 

