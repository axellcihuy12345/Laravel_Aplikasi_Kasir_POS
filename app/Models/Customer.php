<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'phone',
    ];

    // Relasi: satu pelanggan bisa punya banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function orders()
    {   
        return $this->hasMany(Order::class);
    }
}
