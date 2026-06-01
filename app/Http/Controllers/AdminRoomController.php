<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class AdminRoomController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return view('admin.rooms', compact('rooms'));
    }

    // Fungsi BARU: Menyimpan data dari pop-up ke database
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer',
            'capacity' => 'required|integer',
            'image_url' => 'required|string', // Berupa link URL gambar
        ]);

        // 2. Simpan ke Database
        Room::create([
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'price' => $request->price,
            'capacity' => $request->capacity,
            'image_url' => $request->image_url,
            'is_available' => true, // Default langsung tersedia
        ]);

        // 3. Kembali ke halaman manajemen dengan notifikasi sukses
        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan konsol berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'price' => 'required|integer',
            'capacity' => 'required|integer',
            // image_url & description bisa disesuaikan validasinya
        ]);

        $room->update($request->all());
        return back()->with('success', 'Data ruangan berhasil diperbarui!');
    }

    // FUNGSI HAPUS RUANGAN
    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        
        return back()->with('success', 'Ruangan berhasil dihapus dari database!');
    }

    // FUNGSI UBAH STATUS (TOGGLE ON/OFF)
    public function toggleStatus($id)
    {
        $room = Room::findOrFail($id);
        // Membalikkan nilai (jika true jadi false, jika false jadi true)
        $room->is_available = !$room->is_available;
        $room->save();
        
        return back()->with('success', 'Status ketersediaan ruangan berhasil diubah!');
    }
}

