<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel mengizinkan penyimpanan data
    protected $fillable = [
        'name',
        'type',
        'description',
        'price',
        'capacity',
        'image_url',
        'is_available',
    ];
}