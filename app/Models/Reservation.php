<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    // Mengizinkan kolom-kolom ini diisi data
    protected $fillable = [
        'room_id', 'customer_name', 'start_time', 'duration', 'total_price', 'status'
    ];

    // Membuat relasi: 1 Pesanan milik 1 Ruangan
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}