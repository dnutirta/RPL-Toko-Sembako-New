<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
    'nama_produk',
    'harga',
    'stok',
    'kategori',
    'deskripsi',
    'gambar',
];


    /* ========== RELASI ========== */

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /* ========== METHOD UML ========== */

    public function updateStok(int $jumlah)
    {
        $this->stok -= $jumlah;
        $this->save();
    }
}
