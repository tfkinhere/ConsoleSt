<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminRoomController;
use App\Http\Controllers\AdminBookingController;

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

// Route untuk halaman login (hanya bisa diakses tamu/belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Route untuk dashboard dan logout (hanya bisa diakses jika sudah login)
Route::middleware(['auth'])->group(function () {
// Biarkan berdiri sendiri tanpa middleware('auth') dulu
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // Menampilkan halaman form login
Route::get('/login', [AuthController::class, 'index'])->name('login');

// Memproses data login saat tombol "Masuk" dipencet (POST)
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Halaman Dashboard Admin tujuan setelah login sukses
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

// Rute Daftar Booking (Riwayat Pesanan)
    Route::get('/admin/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
    Route::patch('/admin/bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])->name('admin.bookings.status');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');

// Rute untuk Manajemen Ruangan Admin
Route::get('/admin/rooms', [AdminRoomController::class, 'index'])->name('admin.rooms.index');

// Menampilkan halaman (sudah ada)
Route::get('/admin/rooms', [AdminRoomController::class, 'index'])->name('admin.rooms.index');

// Rute BARU untuk memproses tambah ruangan ke database (POST)
Route::post('/admin/rooms', [AdminRoomController::class, 'store'])->name('admin.rooms.store');
    
    // RUTE BARU UNTUK AKSI REAL
    Route::put('/admin/rooms/{id}', [AdminRoomController::class, 'update'])->name('admin.rooms.update'); // Untuk Edit
    Route::delete('/admin/rooms/{id}', [AdminRoomController::class, 'destroy'])->name('admin.rooms.destroy'); // Untuk Hapus
    Route::patch('/admin/rooms/{id}/toggle-status', [AdminRoomController::class, 'toggleStatus'])->name('admin.rooms.toggle_status'); // Untuk Ubah Status On/Off