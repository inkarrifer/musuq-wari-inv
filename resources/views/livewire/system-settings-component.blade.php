<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Configuración General del Sistema') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form wire:submit="save" class="space-y-6">
                    <!-- Nombre de la Empresa -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre de la Empresa o Taller *</label>
                        <input type="text" wire:model="company_name" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                        @error('company_name') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Logotipo -->
                    <div class="border-t border-gray-200 pt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-4">Logotipo del Sistema (Aparecerá en la barra superior)</label>
                        
                        <div class="flex items-center gap-8">
                            <div class="shrink-0 bg-gray-50 border border-gray-200 rounded-lg p-2 flex items-center justify-center h-24 w-48">
                                @if ($logo)
                                    <img class="max-h-full max-w-full object-contain" src="{{ $logo->temporaryUrl() }}" alt="Previsualización Logo">
                                @elseif ($current_logo)
                                    <img class="max-h-full max-w-full object-contain" src="{{ asset('storage/' . $current_logo) }}" alt="Logo Actual">
                                @else
                                    <span class="text-sm text-gray-400 font-medium">Sin logotipo</span>
                                @endif
                            </div>

                            <div>
                                <input type="file" wire:model="logo" id="logo-upload" class="hidden" accept="image/*">
                                <label for="logo-upload" class="cursor-pointer inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition">
                                    Subir Nuevo Logotipo
                                </label>
                                <div wire:loading wire:target="logo" class="text-sm text-indigo-600 font-bold mt-2 block">Cargando...</div>
                                <p class="text-xs text-gray-500 mt-2">Recomendado: Formato PNG transparente.</p>
                                @error('logo') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6 flex items-center gap-4">
                        <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-700 font-bold transition">
                            Guardar Configuración
                        </button>
                        @if (session()->has('message'))
                            <span class="text-sm text-green-700 bg-green-100 px-3 py-1 rounded font-bold">{{ session('message') }}</span>
                        @endif
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
