<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',      // PENTING: Harus ditambahkan agar bisa disimpan
        'kategori_id',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'foto',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    
    public function orderItems()
{
    return $this->hasMany(
        OrderItem::class
    );
}
    // Opsional: Untuk relasi ke User (Seller)
    public function user()
    {
        return $this->belongsTo(User::class);
        
    }
    
}