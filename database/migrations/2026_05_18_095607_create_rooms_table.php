<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('name');          // Contoh: Executive Suite
        $table->string('type');          // Contoh: suite, conference, lounge
        $table->text('description');     // Deskripsi kamar
        $table->integer('price');        // Harga per malam (299, 499)
        $table->integer('capacity');     // Kapasitas orang (2, 12)
        $table->string('image_url');     // Link foto Unsplash
        $table->boolean('is_available')->default(true); // Status ketersediaan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};

