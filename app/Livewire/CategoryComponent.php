<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class CategoryComponent extends Component
{
    public $category_id, $name;

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3|unique:categories,name,' . $this->category_id,
        ]);

        Category::updateOrCreate(
            ['id' => $this->category_id], // Si existe este ID, actualiza. Si no, crea.
            [
                'name' => $this->name,
                'slug' => Str::slug($this->name),
            ]
        );

        $this->reset(['category_id', 'name']);
        session()->flash('message', 'Operación realizada con éxito.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->category_id = $category->id;
        $this->name = $category->name;
    }

    public function cancelEdit()
    {
        $this->reset(['category_id', 'name']);
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        if ($category->products()->count() > 0) {
            session()->flash('error', 'No se puede eliminar: Hay productos usando esta categoría.');
            return;
        }
        $category->delete();
        session()->flash('message', 'Categoría eliminada correctamente.');
    }

    public function render()
    {
        return view('livewire.category-component', [
            'categories' => Category::latest()->get()
        ]);
    }
}
