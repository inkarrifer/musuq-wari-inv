<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ProductComponent extends Component
{
    public $sku, $name, $description, $category_id, $user_id, $min_stock = 5;

    public function save()
    {
        // Validación de datos
        $this->validate([
            'sku' => 'nullable|unique:products,sku',
            'name' => 'required|min:3',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'min_stock' => 'required|integer|min:1',
        ]);

        // Creación del producto
        Product::create([
            'sku' => $this->sku ?: null, // Si está vacío, guarda null
            'name' => $this->name,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'user_id' => $this->user_id,
            'min_stock' => $this->min_stock,
        ]);

        // Resetear el formulario
        $this->reset(['sku', 'name', 'description', 'category_id', 'user_id']);
        $this->min_stock = 5;
        
        session()->flash('message', 'Producto registrado en el catálogo con éxito.');
    }

    public function render()
    {
        $user = auth()->user();
        
        // 1. Filtrar Productos
        $productsQuery = Product::with(['category', 'owner'])->latest();
        if (!$user->hasRole('Admin')) {
            $productsQuery->where('user_id', $user->id);
        }

        // 2. Filtrar el selector de "Dueño" al crear
        $usersQuery = User::orderBy('name');
        if (!$user->hasRole('Admin')) {
            $usersQuery->where('id', $user->id);
            $this->user_id = $user->id; // Forzamos su ID para que no tenga ni que elegirlo
        }

        return view('livewire.product-component', [
            'products' => $productsQuery->get(),
            'categories' => Category::orderBy('name')->get(),
            'users' => $usersQuery->get(),
        ]);
    }
}
