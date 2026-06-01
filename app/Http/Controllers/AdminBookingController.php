<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation; // Memanggil model yang baru saja kita buat

class AdminBookingController extends Controller
{
    public function index()
    {
        // Mengambil data asli dari database, diurutkan dari yang terbaru
        $bookings = Reservation::with('room')->orderBy('created_at', 'desc')->get();
        
        return view('admin.bookings', compact('bookings'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Reservation::findOrFail($id);
        $booking->status = $request->status; 
        $booking->save();

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}