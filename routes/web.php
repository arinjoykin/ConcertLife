<?php

use App\Http\Controllers\ConcertController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConcertController::class, 'index'])->name('home');
Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
Route::get('/admin', [ConcertController::class, 'admin'])->name('admin');

Route::prefix('api')->group(function () {
    Route::get('/concerts', [ConcertController::class, 'apiList']);
    Route::post('/concerts', [ConcertController::class, 'apiStore']);
    Route::put('/concerts/{concert}', [ConcertController::class, 'apiUpdate']);
    Route::delete('/concerts/{concert}', [ConcertController::class, 'apiDestroy']);
    
    Route::post('/bookings', [BookingController::class, 'apiStore']);
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'apiCancel']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'apiDestroy']);
});