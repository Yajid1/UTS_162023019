<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk tabel produk
return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');          // Nama produk
            $table->text('description');      // Deskripsi produk
            $table->decimal('price', 12, 2); // Harga produk
            $table->integer('stock');         // Stok produk
            $table->string('image')->nullable(); // Gambar produk (opsional)
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
