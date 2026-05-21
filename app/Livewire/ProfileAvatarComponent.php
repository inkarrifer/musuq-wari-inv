<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class ProfileAvatarComponent extends Component
{
    use WithFileUploads;

    public $photo;

    public function save()
    {
        $this->validate([
            'photo' => 'image|max:2048', // Solo imágenes, máximo 2MB
        ]);

        $user = auth()->user();

        // Si ya tenía foto, borramos la antigua para no llenar el servidor
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Guardamos la nueva foto en la carpeta "avatars" y actualizamos la BD
        $path = $this->photo->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        session()->flash('message', 'Foto de perfil actualizada con éxito.');
    }

    public function render()
    {
        return view('livewire.profile-avatar-component');
    }
}
