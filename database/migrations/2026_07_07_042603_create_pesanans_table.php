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
        Schema::create('pesanans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('produk_id')
                  ->constrained('produk')
                  ->cascadeOnDelete();

            $table->integer('jumlah');

            $table->integer('total_harga');

            $table->enum('status', [
                'Menunggu Pembayaran',
                'Diproses',
                'Dikirim',
                'Selesai'
            ])->default('Menunggu Pembayaran');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};