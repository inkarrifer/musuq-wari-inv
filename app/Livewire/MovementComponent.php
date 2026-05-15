<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Movement;
use App\Models\Product;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class MovementComponent extends Component
{
    // Usamos 'entry' (entrada) por defecto
    public $product_id, $type = 'entry', $quantity, $unit_cost, $unit_price, $provider, $comments;

    public function save()
    {
        // Validaciones base comunes
        $rules = [
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:entry,exit',
            'quantity' => 'required|integer|min:1',
            'comments' => 'nullable|string',
        ];

        // Lógica condicional: Si es compra (entrada) pedimos costo. Si es venta (salida) pedimos precio.
        if ($this->type === 'entry') {
            $rules['unit_cost'] = 'required|numeric|min:0';
            $rules['provider'] = 'nullable|string';
            $this->unit_price = 0; 
        } else {
            $rules['unit_price'] = 'required|numeric|min:0';
            $this->unit_cost = 0; 
            $this->provider = null;
            
            // Validación estricta de inventario para salidas
            $product = Product::find($this->product_id);
            if ($product->stock < $this->quantity) {
                $this->addError('quantity', 'Stock insuficiente. Solo tienes ' . $product->stock . ' unidades disponibles.');
                return;
            }
        }

        $this->validate($rules);

        // Registro en la base de datos
        Movement::create([
            'product_id' => $this->product_id,
            'user_id' => auth()->id(), // Registra quién hizo la operación en el sistema
            'type' => $this->type,
            'quantity' => $this->quantity,
            'unit_cost' => $this->unit_cost ?: 0,
            'unit_price' => $this->unit_price ?: 0,
            'provider' => $this->provider,
            'comments' => $this->comments,
        ]);

        // Limpiar formulario y notificar
        $this->reset(['product_id', 'quantity', 'unit_cost', 'unit_price', 'provider', 'comments']);
        session()->flash('message', 'Movimiento de inventario registrado con éxito.');
    }

    public function render()
    {
        $user = auth()->user();

        // 1. En el selector de productos, solo mostrar los suyos
        $productsQuery = Product::orderBy('name');
        if (!$user->hasRole('Admin')) {
            $productsQuery->where('user_id', $user->id);
        }

        // 2. En la tabla inferior, solo mostrar los movimientos de sus productos
        $movementsQuery = Movement::with(['product', 'registrar'])->latest()->take(20);
        if (!$user->hasRole('Admin')) {
            $movementsQuery->whereHas('product', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        return view('livewire.movement-component', [
            'products' => $productsQuery->get(),
            'movements' => $movementsQuery->get(),
        ]);
    }
}
