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

    $table->string('kode_pesanan')->unique();

    $table->decimal('total_harga', 12, 2);

    $table->string('alamat_pengiriman');

    $table->enum('metode_pembayaran', [
        'Transfer',
        'E-Wallet',
        'COD'
    ]);

    $table->enum('status', [
        'Menunggu Pembayaran',
        'Dikemas',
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
