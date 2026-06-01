<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Mengambil jumlah total ruangan yang terdaftar di database
        $totalRooms = Room::count();

        // Mengambil jumlah ruangan yang tersedia (is_available = true)
        $ruanganTersedia = Room::where('is_available', true)->count();

        // Mengambil jumlah ruangan yang sedang terpakai (is_available = false)
        $ruanganTerpakai = Room::where('is_available', false)->count();

        // Mengirimkan variabel ke file blade view
        return view('admin.dashboard', compact('totalRooms', 'ruanganTersedia', 'ruanganTerpakai'));
    }
}