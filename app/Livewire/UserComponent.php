<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class UserComponent extends Component
{
    public $name, $email, $password;

    public function mount()
    {
        // Seguridad: Solo el Admin puede entrar a esta pantalla
        if (!auth()->user()->hasRole('Admin')) {
            abort(403, 'Acceso denegado.');
        }
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        // Le asignamos el rol que creamos en el Seeder
        $user->assignRole('Artesano');

        $this->reset(['name', 'email', 'password']);
        session()->flash('message', 'Usuario artesano creado con éxito.');
    }

    public function render()
    {
        // Traemos todos los usuarios excepto el Admin actual para la tabla
        return view('livewire.user-component', [
            'users' => User::where('id', '!=', auth()->id())->latest()->get()
        ]);
    }
}
