<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;


// Halaman Utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Halaman List Semua Kamar
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');

// Halaman Detail Kamar (WAJIB ADA /{id} DI SINI)
Route::get('/room-details/{id}', [RoomController::class, 'show'])->name('room.details');

// Rute Katalog Utama Rooms (Halaman yang tadinya error)
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');

// Rute Detail Kamar
Route::get('/room-details/{id}', [RoomController::class, 'show'])->name('room.details');

// Rute Checkout / Payment
Route::get('/checkout/{room_id}', [RoomController::class, 'checkout'])->name('room.checkout');

// 1. Rute untuk memproses tombol bayar (POST)
Route::post('/checkout/{room_id}', [RoomController::class, 'processPayment'])->name('room.checkout.process');

// 2. Rute untuk halaman Terimakasih / Sukses
Route::get('/booking-success/{room_id}', [RoomController::class, 'success'])->name('booking.success');