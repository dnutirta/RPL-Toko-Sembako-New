<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buyer extends Model
{
   protected $fillable = [
    'name',
    'phone',
    'address',
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function orders()
    // {
    //     return $this->hasMany(Order::class);
    // }

    // 🔑 dipakai Filament
    public function getNameAttribute()
    {
        return $this->user->name ?? '-';
    }
}
