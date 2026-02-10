<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'buyer_id',
        'total_harga',
    ];

    /* ========== RELASI ========== */

    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /* ========== METHOD UML ========== */

    public function hitungTotal()
    {
        $this->total_harga = $this->items()->sum('subtotal');
        $this->save();
    }
}
