<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Mengizinkan semua field untuk diisi
    protected $guarded = [];

    /**
     * Definisi relasi: Satu pesanan dimiliki oleh satu user (pembeli)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Definisi relasi: Satu pesanan dimiliki oleh satu seller (penjual)
     * Menggunakan kolom seller_id yang baru saja kita migrasi
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}