<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Reservation;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return view('rooms', compact('rooms'));
    }

    public function show($id)
    {
        $room = Room::findOrFail($id);
        return view('room-details', compact('room'));
    }

    public function checkout($room_id)
    {
        $room = Room::findOrFail($room_id);
        return view('checkout', compact('room'));
    }

    /**
     * TAMBAHAN FUNGSI 1: Memproses pembayaran & mengubah status kamar jadi Full
     */
    public function processPayment(Request $request, $room_id)
    {
        $room = Room::findOrFail($room_id);
        
        // 1. Simpan data pesanan ke database (tabel reservations)
        Reservation::create([
            'room_id' => $room->id,
            'customer_name' => $request->customer_name ?? 'Pelanggan Umum',
            'start_time' => $request->start_time ?? now(),
            'duration' => $request->duration ?? 1,
            // Hitung total harga otomatis (Harga Ruangan x Durasi)
            'total_price' => $room->price * ($request->duration ?? 1), 
            'status' => 'pending'
        ]);

        // 2. Ubah status ruangan menjadi FULL (opsional, tergantung alur bisnismu)
        $room->update(['is_available' => false]);

        // 3. Arahkan ke halaman sukses
        return redirect()->route('booking.success', $room->id)
                         ->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * TAMBAHAN FUNGSI 2: Menampilkan halaman Terima Kasih
     */
    public function success($room_id)
    {
        $room = Room::findOrFail($room_id);
        return view('booking-success', compact('room'));
    }
}