<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class SystemSettingsComponent extends Component
{
    use WithFileUploads;

    public $company_name;
    public $logo;
    public $current_logo;

    public function mount()
    {
        // Seguridad: Solo el Admin
        if (!auth()->user()->hasRole('Admin')) {
            abort(403, 'Acceso denegado.');
        }

        // Cargamos los datos actuales si existen, o ponemos un valor por defecto
        $this->company_name = Setting::where('key', 'company_name')->value('value') ?? 'Musuq Wari';
        $this->current_logo = Setting::where('key', 'company_logo')->value('value');
    }

    public function save()
    {
        $this->validate([
            'company_name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048', // Solo imágenes, máx 2MB
        ]);

        // Guardar o actualizar el nombre
        Setting::updateOrCreate(
            ['key' => 'company_name'],
            ['value' => $this->company_name]
        );

        // Si se subió un logo nuevo
        if ($this->logo) {
            if ($this->current_logo) {
                Storage::disk('public')->delete($this->current_logo); // Borramos el logo anterior
            }
            $path = $this->logo->store('logos', 'public');
            Setting::updateOrCreate(
                ['key' => 'company_logo'],
                ['value' => $path]
            );
            $this->current_logo = $path; // Actualizamos la vista
            $this->logo = null; // Limpiamos el input file
        }

        session()->flash('message', 'Configuración del sistema actualizada correctamente. Refresca la página para ver el cambio en el menú.');
    }

    public function render()
    {
        return view('livewire.system-settings-component');
    }
}
