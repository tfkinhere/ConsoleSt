<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationController extends Controller
{
    // Menampilkan halaman checkout dengan data kamar spesifik
    public function create($room_id)
    {
        // Mencari kamar, jika tidak ada langsung memunculkan error 404
        $room = Room::findOrFail($room_id);
        
        return view('checkout', compact('room'));
    }

    // Menyimpan data pesanan ke database
    public function store(Request $request, $room_id)
    {
        $room = Room::findOrFail($room_id);

        // Validasi input
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'guests' => 'required|integer|min:1',
        ]);

        // Hitung total harga berdasarkan jumlah hari menginap
        $checkIn = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $room->price * $nights;

        // Simpan ke database (Relasi tabel reservations ke rooms)
        Reservation::create([
            'room_id' => $room->id,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'guests' => $request->guests,
            'special_requests' => $request->special_requests,
            'total_price' => $totalPrice,
        ]);

        // Setelah sukses, arahkan kembali ke katalog dengan notifikasi
        return redirect()->route('rooms.index')->with('success', 'Reservation successfully created!');
    }
}