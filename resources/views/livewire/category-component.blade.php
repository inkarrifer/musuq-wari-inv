<div>
    <!-- Franja superior de título estilo Breeze -->
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Categorías') }}
        </h2>
    </x-slot>

    <!-- Tu contenedor principal modificado para separar del borde superior -->
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Formulario -->
                <form wire:submit="save" class="mb-8 flex gap-4 items-start">
                    <div class="flex-1">
                        <input type="text" wire:model="name" placeholder="Ej: Textiles, Cerámica..." 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                        @error('name') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <button type="submit" class="{{ $category_id ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-gray-800 hover:bg-gray-700' }} text-white px-6 py-2 rounded-md transition font-bold">
                        {{ $category_id ? 'Actualizar' : 'Guardar' }}
                    </button>

                    @if($category_id)
                        <button type="button" wire:click="cancelEdit" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition font-bold">
                            Cancelar
                        </button>
                    @endif
                </form>

                <!-- Alertas -->
                @if (session()->has('message'))
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">{{ session('message') }}</div>
                @endif
                @if (session()->has('error'))
                    <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg">{{ session('error') }}</div>
                @endif

                <!-- Tabla (Fragmento del encabezado y cuerpo) -->
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="p-4 text-gray-600 font-semibold">Categoría</th>
                            <th class="p-4 text-gray-600 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4 font-medium text-gray-800">{{ $category->name }}</td>
                            <td class="p-4 text-right space-x-2">
                                <button wire:click="edit({{ $category->id }})" class="text-indigo-600 hover:text-indigo-900 font-bold text-sm">Editar</button>
                                <button wire:click="delete({{ $category->id }})" wire:confirm="¿Estás seguro de eliminar esta categoría?" class="text-red-600 hover:text-red-900 font-bold text-sm">Eliminar</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
