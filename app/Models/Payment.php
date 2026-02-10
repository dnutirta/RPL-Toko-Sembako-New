<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
  
    protected $fillable = [
        'order_id',
        'method',
        'status',
        'amount',
    ];


    /* ========== RELASI ========== */

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /* ========== METHOD UML ========== */

    public function validasiPembayaran()
    {
        $this->status = 'lunas';
        $this->save();
    }
}
