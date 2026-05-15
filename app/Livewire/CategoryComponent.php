<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout; // 1. Importamos el atributo Layout

#[Layout('layouts.app')] // 2. Le indicamos que use el layout de Breeze
class CategoryComponent extends Component
{
    public $name;

    public function save()
    {
        // Validación básica
        $this->validate([
            'name' => 'required|min:3|unique:categories,name',
        ]);

        // Creación en la base de datos
        Category::create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
        ]);

        // Limpiar el campo y mostrar mensaje
        $this->reset('name');
        session()->flash('message', 'Categoría registrada con éxito.');
    }

    public function render()
    {
        // Enviamos las categorías a la vista, ordenadas por la más reciente
        return view('livewire.category-component', [
            'categories' => Category::latest()->get()
        ]);
    }
}
