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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            
            // Foreign key untuk menyambung ke tabel categories
            $table->foreignId('category_id')
                  ->constrained('categories') // Merujuk ke tabel 'categories'
                  ->onDelete('cascade'); // Jika kategori dihapus, menu item ikut terhapus

            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('price'); // Pakai integer untuk harga (mis: 10000)
            $table->string('image_url')->nullable(); // Path atau URL ke gambar menu
            $table->boolean('is_available')->default(true); // Status ketersediaan (true=Tersedia, false=Habis)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};