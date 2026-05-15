<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    protected $fillable = [
        'product_id', 'user_id', 'type', 'quantity', 
        'unit_cost', 'unit_price', 'provider', 'comments'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Quien registró el movimiento en el sistema
    public function registrar()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
