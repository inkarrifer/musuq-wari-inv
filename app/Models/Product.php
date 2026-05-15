<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['sku', 'name', 'description', 'category_id', 'user_id', 'min_stock'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Aquí definimos quién es el dueño del capital (Tú, papá, hermana)
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }

    // Atributo calculado dinámicamente para el Stock
    public function getStockAttribute()
    {
        $entradas = $this->movements()->where('type', 'entry')->sum('quantity');
        $salidas = $this->movements()->where('type', 'exit')->sum('quantity');
        
        return $entradas - $salidas;
    }
}
