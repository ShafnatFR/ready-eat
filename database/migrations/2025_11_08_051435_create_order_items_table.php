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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Foreign key untuk menyambung ke tabel orders
            $table->foreignId('order_id')
                  ->constrained('orders') // Merujuk ke tabel 'orders'
                  ->onDelete('cascade'); // Jika order dihapus, itemnya ikut terhapus

            // Foreign key untuk menyambung ke tabel menu_items
            $table->foreignId('menu_item_id')
                  ->constrained('menu_items') // Merujuk ke tabel 'menu_items'
                  ->onDelete('cascade'); // Jika menu dihapus, item ini ikut terhapus

            $table->integer('quantity'); // Jumlah item yang dibeli, mis: 2

            // Menyimpan harga saat pembelian,
            // untuk arsip jika harga di tabel menu_items berubah
            $table->integer('price_at_purchase'); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};