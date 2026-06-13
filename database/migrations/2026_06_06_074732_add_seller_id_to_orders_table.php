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
        Schema::table('orders', function (Blueprint $table) {
            // Menambahkan kolom seller_id setelah user_id
            $table->unsignedBigInteger('seller_id')->nullable()->after('user_id');
            
            // Opsional: Jika ingin membuat relasi ke tabel users
            $table->foreign('seller_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Menghapus relasi terlebih dahulu sebelum kolomnya
            $table->dropForeign(['seller_id']);
            $table->dropColumn('seller_id');
        });
    }
};