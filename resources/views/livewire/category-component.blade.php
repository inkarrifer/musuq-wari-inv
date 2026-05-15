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
                
                <!-- Formulario de Ingreso -->
                <form wire:submit="save" class="mb-8 flex gap-4 items-start">
                    <div class="flex-1">
                        <input type="text" wire:model="name" placeholder="Ej: Textiles, Cerámica, Platería..." 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('name') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition">
                        Guardar
                    </button>
                </form>

                <!-- Alerta de Éxito -->
                @if (session()->has('message'))
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
                        {{ session('message') }}
                    </div>
                @endif

                <!-- Tabla de Registros -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-4 text-gray-600 font-semibold">ID</th>
                                <th class="p-4 text-gray-600 font-semibold">Categoría</th>
                                <th class="p-4 text-gray-600 font-semibold">Slug interno</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="p-4 text-gray-500">{{ $category->id }}</td>
                                <td class="p-4 font-medium text-gray-800">{{ $category->name }}</td>
                                <td class="p-4 text-gray-400 text-sm">{{ $category->slug }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
