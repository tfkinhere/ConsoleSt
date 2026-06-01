<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminRoomController;
use App\Http\Controllers\AdminBookingController;

/*
|--------------------------------------------------------------------------
| 1. JALUR PELANGGAN / CUSTOMER (FRONTEND KIOSK)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/room-details/{id}', [RoomController::class, 'show'])->name('room.details');
Route::get('/checkout/{room_id}', [RoomController::class, 'checkout'])->name('room.checkout');
Route::post('/checkout/{room_id}', [RoomController::class, 'processPayment'])->name('room.checkout.process');
Route::get('/booking-success/{room_id}', [RoomController::class, 'success'])->name('booking.success');


/*
|--------------------------------------------------------------------------
| 2. JALUR GUEST / TAMU (BELUM LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {
    // Menampilkan halaman login
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    // Memproses data form login (POST)
    Route::post('/proses-login', [AuthController::class, 'login'])->name('login.process');
});


/*
|--------------------------------------------------------------------------
| 3. JALUR ADMIN (WAJIB LOGIN / AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Halaman Utama Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Manajemen Ruangan Admin
    Route::get('/admin/rooms', [AdminRoomController::class, 'index'])->name('admin.rooms.index');
    Route::post('/admin/rooms', [AdminRoomController::class, 'store'])->name('admin.rooms.store');
    Route::put('/admin/rooms/{id}', [AdminRoomController::class, 'update'])->name('admin.rooms.update');
    Route::delete('/admin/rooms/{id}', [AdminRoomController::class, 'destroy'])->name('admin.rooms.destroy');
    Route::patch('/admin/rooms/{id}/toggle-status', [AdminRoomController::class, 'toggleStatus'])->name('admin.rooms.toggle_status');

    // Daftar Booking / Riwayat Pesanan Admin
    Route::get('/admin/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
    Route::patch('/admin/bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])->name('admin.bookings.status');

    // Proses Keluar Sistem / Logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});