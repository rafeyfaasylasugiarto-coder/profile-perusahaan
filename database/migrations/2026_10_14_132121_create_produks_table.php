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
    Schema::create('produks', function (Blueprint $table) {
        $table->id();
        $table->string('nama');        // Kolom 1
        $table->text('deskripsi');    // Kolom 2
        $table->integer('harga');      // Kolom 3
        $table->string('kategori');   // Kolom 4
        $table->integer('stok');       // Kolom 5
        $table->string('gambar');     // Kolom 6
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
