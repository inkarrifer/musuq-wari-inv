<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Movement;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ProductComponent extends Component
{
    public $product_id, $sku, $name = '', $description, $category_id, $user_id, $min_stock = 5;
    
    // Nuevas variables
    public $initial_stock = 0;
    public $initial_unit_cost = 0; // <-- NUEVA VARIABLE
    public $similarProducts = [];
    public $nameExists = false;

    // Se ejecuta cada vez que escribes en el nombre o cambias de dueño
    public function updatedName() { $this->checkName(); }
    public function updatedUserId() { $this->checkName(); }

    public function checkName()
    {
        if (strlen($this->name) < 2 || !$this->user_id) {
            $this->similarProducts = [];
            $this->nameExists = false;
            return;
        }

        // 1. Buscar sugerencias de nombres similares de este dueño
        $this->similarProducts = Product::where('user_id', $this->user_id)
            ->where('name', 'like', '%' . $this->name . '%')
            ->take(5)
            ->get();

        // 2. Verificar si el nombre exacto (sin importar mayúsculas o tildes) ya existe
        $existsQuery = Product::where('user_id', $this->user_id)->where('name', $this->name);
        if ($this->product_id) {
            $existsQuery->where('id', '!=', $this->product_id); // Ignorar el producto actual si estamos editando
        }
        
        $this->nameExists = $existsQuery->exists();
    }

    public function selectSuggestion($name)
    {
        $this->name = $name;
        $this->similarProducts = [];
        $this->checkName();
    }

    public function save()
    {
        $rules = [
            'sku' => 'nullable|unique:products,sku,' . $this->product_id,
            'name' => [
                'required',
                'min:3',
                Rule::unique('products')->where(function ($query) {
                    return $query->where('user_id', $this->user_id);
                })->ignore($this->product_id)
            ],
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'min_stock' => 'required|integer|min:1',
            'initial_stock' => 'nullable|integer|min:0',
        ];

        // Validar que obligatoriamente se ponga el costo si se ingresó stock físico
        if ($this->initial_stock > 0) {
            $rules['initial_unit_cost'] = 'required|numeric|min:0.01';
        } else {
            $rules['initial_unit_cost'] = 'nullable|numeric|min:0';
        }

        $this->validate($rules, [
            'name.unique' => 'Este dueño ya tiene un producto registrado con este nombre.',
            'initial_unit_cost.required' => 'Debes indicar el costo unitario si estás ingresando stock inicial.'
        ]);

        $product = Product::updateOrCreate(
            ['id' => $this->product_id],
            [
                'sku' => $this->sku ?: null,
                'name' => $this->name,
                'description' => $this->description,
                'category_id' => $this->category_id,
                'user_id' => $this->user_id,
                'min_stock' => $this->min_stock,
            ]
        );

        if (!$this->product_id && $this->initial_stock > 0) {
            Movement::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'entry',
                'quantity' => $this->initial_stock,
                'unit_cost' => $this->initial_unit_cost ?: 0, // <-- AQUÍ PASAMOS EL COSTO
                'unit_price' => 0,
                'comments' => 'Stock inicial configurado al crear el producto.',
            ]);
        }

        $this->cancelEdit();
        session()->flash('message', 'Producto guardado con éxito.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->product_id = $product->id;
        $this->sku = $product->sku;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->category_id = $product->category_id;
        $this->user_id = $product->user_id;
        $this->min_stock = $product->min_stock;
        
        $this->similarProducts = [];
        $this->nameExists = false;
    }

    public function cancelEdit()
    {
        $this->reset(['product_id', 'sku', 'name', 'description', 'category_id', 'user_id', 'similarProducts', 'nameExists']);
        $this->min_stock = 5;
        $this->initial_stock = 0;
        $this->initial_unit_cost = 0;
        
        if (!auth()->user()->hasRole('Admin')) {
            $this->user_id = auth()->id();
        }
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        if ($product->movements()->count() > 0) {
            session()->flash('error', 'No se puede eliminar: Este producto ya tiene movimientos de inventario. Elimine los movimientos primero.');
            return;
        }
        $product->delete();
        session()->flash('message', 'Producto eliminado.');
    }

    public function render()
    {
        $user = auth()->user();
        
        $productsQuery = Product::with(['category', 'owner'])->latest();
        if (!$user->hasRole('Admin')) {
            $productsQuery->where('user_id', $user->id);
        }

        $usersQuery = User::orderBy('name');
        if (!$user->hasRole('Admin')) {
            $usersQuery->where('id', $user->id);
            if (!$this->product_id && !$this->user_id) { 
                $this->user_id = $user->id; 
            }
        }

        return view('livewire.product-component', [
            'products' => $productsQuery->get(),
            'categories' => Category::orderBy('name')->get(),
            'users' => $usersQuery->get(),
        ]);
    }
}
