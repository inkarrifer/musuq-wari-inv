<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catálogo de Productos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Formulario de Ingreso -->
                <form wire:submit="save" class="mb-8 bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
                        
                        <!-- Nombre del Producto -->
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del Producto *</label>
                            <input type="text" wire:model="name" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- SKU -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Código SKU (Opcional)</label>
                            <input type="text" wire:model="sku" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('sku') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Categoría -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                            <select wire:model="category_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Seleccione una categoría</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Dueño del Capital -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dueño / Capital *</label>
                            <select wire:model="user_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Seleccione al dueño</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('user_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Stock Mínimo -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alerta de Stock Mínimo *</label>
                            <input type="number" wire:model="min_stock" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('min_stock') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="col-span-1 md:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Descripción (Opcional)</label>
                            <textarea wire:model="description" rows="2" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                            @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition">
                            Registrar Producto
                        </button>
                    </div>
                </form>

                <!-- Alerta de Éxito -->
                @if (session()->has('message'))
                    <div class="p-4 mb-6 text-sm text-green-700 bg-green-100 rounded-lg">
                        {{ session('message') }}
                    </div>
                @endif

                <!-- Tabla de Productos -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-800 text-white">
                                <th class="p-3 text-sm font-semibold rounded-tl-lg">SKU</th>
                                <th class="p-3 text-sm font-semibold">Producto</th>
                                <th class="p-3 text-sm font-semibold">Categoría</th>
                                <th class="p-3 text-sm font-semibold">Dueño</th>
                                <th class="p-3 text-sm font-semibold text-center rounded-tr-lg">Stock Actual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="p-3 text-sm text-gray-500">{{ $product->sku ?? 'N/A' }}</td>
                                <td class="p-3 text-sm font-medium text-gray-800">{{ $product->name }}</td>
                                <td class="p-3 text-sm text-gray-600">
                                    <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-xs">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="p-3 text-sm text-gray-600">{{ $product->owner->name }}</td>
                                <td class="p-3 text-sm text-center">
                                    <span class="font-bold {{ $product->stock <= $product->min_stock ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500">
                                    No hay productos registrados en el catálogo aún.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
