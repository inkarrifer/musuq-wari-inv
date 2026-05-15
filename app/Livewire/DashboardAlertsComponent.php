<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class DashboardAlertsComponent extends Component
{
    public function render()
    {
        $user = auth()->user();
        
        // 1. Consulta base con Eager Loading para optimizar
        $query = Product::with(['category', 'owner', 'movements']);
        
        // 2. Aplicar aislamiento de seguridad por rol
        if (!$user->hasRole('Admin')) {
            $query->where('user_id', $user->id);
        }

        $products = $query->get();

        // 3. Filtrar en memoria los productos que están por debajo o igual a su stock mínimo
        $lowStockProducts = $products->filter(function($product) {
            return $product->stock <= $product->min_stock;
        });

        return view('livewire.dashboard-alerts-component', [
            'lowStockProducts' => $lowStockProducts,
            'totalProducts' => $products->count(),
            'totalStockBajo' => $lowStockProducts->count(),
        ]);
    }
}
