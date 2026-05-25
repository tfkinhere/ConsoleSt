<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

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
        
        // Mengubah status kamar menjadi full di database setelah klik bayar
        $room->status = 'full'; 
        $room->save();

        // Alihkan halaman ke halaman sukses dengan membawa ID kamar
        return redirect()->route('booking.success', $room->id);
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