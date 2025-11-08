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
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // ID Transaksi, mis: #1001

            // Foreign key untuk menyambung ke tabel users
            $table->foreignId('user_id')
                  ->constrained('users') // Merujuk ke tabel 'users'
                  ->onDelete('cascade'); // Jika user dihapus, ordernya ikut terhapus

            $table->integer('total_price'); // Total harga akhir
            $table->timestamp('pickup_time'); // Jadwal waktu pengambilan

            // Status pesanan (sesuai alur BPMN Anda)
            // $table->enum('status', [
            //     'pending_payment', // Menunggu pembayaran (setelah scan QRIS)
            //     'processing',      // Diterima Admin WA, sedang disiapkan
            //     'ready_for_pickup',// Siap diambil
            //     'completed',       // Selesai
            //     'cancelled'        // Dibatalkan
            // ])->default('pending_payment');

            $table->text('notes')->nullable(); // Catatan tambahan dari pembeli
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};