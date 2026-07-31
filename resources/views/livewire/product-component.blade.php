<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catálogo de Productos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Botonera de Exportación -->
            <div class="flex justify-end gap-2 mb-4">
                <button type="button" wire:click="exportExcel" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 shadow flex items-center gap-2 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Exportar Excel
                </button>
                <a href="{{ route('catalogo.pdf', ['user_id' => $filter_user_id, 'category_id' => $filter_category_id]) }}" target="_blank" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 shadow flex items-center gap-2 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Exportar PDF
                </a>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Formulario de Ingreso / Edición -->
                <form wire:submit="save" class="mb-8 bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-4">
                        
                        <!-- Dueño del Capital (Movido arriba para que el filtro funcione primero) -->
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dueño / Capital *</label>
                            <select wire:model.live="user_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                                <option value="">Seleccione al dueño primero</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('user_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Categoría -->
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Categoría *</label>
                            <select wire:model="category_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                                <option value="">Seleccione una categoría</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Nombre del Producto con Autocompletado Simple -->
                        <div class="col-span-1 md:col-span-3 relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del Producto *</label>
                            <input type="text" wire:model.live.debounce.300ms="name" autocomplete="off" placeholder="Ej: Retablo Ayacuchano Floral" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                            
                            <!-- Lista de sugerencias simple -->
                            @if(count($similarProducts) > 0 && !$nameExists)
                                <div class="absolute z-50 w-full bg-white border border-gray-200 rounded-md shadow-lg mt-1 max-h-40 overflow-y-auto">
                                    <div class="px-3 py-1 bg-gray-50 border-b text-xs text-gray-500 font-bold uppercase">Sugerencias similares:</div>
                                    @foreach($similarProducts as $prod)
                                        <div wire:click="selectSuggestion('{{ $prod->name }}')" class="p-2 hover:bg-indigo-50 cursor-pointer border-b border-gray-100 text-sm text-gray-700">
                                            {{ $prod->name }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Alerta de Nombre Duplicado -->
                            @if($nameExists)
                                <div class="mt-2 p-3 bg-orange-50 border border-orange-200 rounded-md flex items-start gap-2">
                                    <svg class="w-5 h-5 text-orange-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    <div class="text-sm text-orange-800">
                                        <strong>¡Atención!</strong> Este dueño ya tiene un producto llamado exactamente así. <br>
                                        Si quieres agregar más unidades a este producto existente, debes ir a la sección de <a href="{{ route('movimientos') }}" wire:navigate class="font-bold underline text-orange-900 hover:text-orange-600">Inventario (Movimientos)</a>.
                                    </div>
                                </div>
                            @endif

                            @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- SKU -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Código SKU</label>
                            <input type="text" wire:model="sku" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                            @error('sku') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Stock Inicial y Costo (Solo se muestra al CREAR) -->
                        @if(!$product_id)
                        <div class="col-span-1 md:col-span-2 grid grid-cols-2 gap-4 bg-green-50 p-4 rounded-md border border-green-200">
                            <div class="col-span-2">
                                <span class="text-sm font-bold text-green-800 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    Ingreso de Stock Inicial (Opcional)
                                </span>
                                <p class="text-xs text-green-700 mt-1">Se creará un movimiento de entrada automático en el inventario.</p>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Cantidad Física</label>
                                <input type="number" wire:model.live="initial_stock" min="0" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 bg-white">
                                @error('initial_stock') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Costo Unitario (S/.) {!! $initial_stock > 0 ? '<span class="text-red-500">*</span>' : '' !!}</label>
                                <input type="number" step="0.01" wire:model="initial_unit_cost" min="0" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 bg-white" {{ $initial_stock > 0 ? 'required' : '' }}>
                                @error('initial_unit_cost') <span class="text-red-500 font-bold text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @endif

                        <!-- Stock Mínimo -->
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alerta de Stock Mínimo *</label>
                            <input type="number" wire:model="min_stock" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                            @error('min_stock') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="col-span-1 md:col-span-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Descripción (Opcional)</label>
                            <textarea wire:model="description" rows="2" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500"></textarea>
                            @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Botones Dinámicos (Crear o Actualizar) -->
                    <div class="flex justify-end gap-2 mt-4">
                        @if($product_id)
                            <button type="button" wire:click="cancelEdit" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400 font-bold transition">
                                Cancelar
                            </button>
                        @endif
                        <button type="submit" class="{{ $product_id ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-gray-800 hover:bg-gray-700' }} text-white px-6 py-2 rounded-md transition font-bold">
                            {{ $product_id ? 'Actualizar Producto' : 'Registrar Producto' }}
                        </button>
                    </div>
                </form>

                <!-- Alertas de Éxito y Error -->
                @if (session()->has('message'))
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
                        {{ session('message') }}
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="p-4 mb-6 text-sm text-red-700 bg-red-100 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Filtros de la Tabla de Catálogo -->
                <div class="bg-gray-50 p-4 rounded-lg mb-4 flex flex-wrap gap-4 items-end border border-gray-200 mt-8">
                    <div class="w-full sm:w-auto">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Mostrar</label>
                        <select wire:model.live="perPage" class="border-gray-300 rounded-md text-sm shadow-sm focus:ring-indigo-500">
                            <option value="10">10 registros</option>
                            <option value="20">20 registros</option>
                            <option value="50">50 registros</option>
                            <option value="100">100 registros</option>
                        </select>
                    </div>

                    @if($isAdmin)
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Filtrar por Dueño</label>
                        <select wire:model.live="filter_user_id" class="w-full border-gray-300 rounded-md text-sm">
                            <option value="">Todos los dueños</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Filtrar por Categoría</label>
                        <select wire:model.live="filter_category_id" class="w-full border-gray-300 rounded-md text-sm">
                            <option value="">Todas las categorías</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <button wire:click="$set('filter_user_id', ''); $set('filter_category_id', '');" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-sm font-bold transition">
                            Limpiar Filtros
                        </button>
                    </div>
                </div>

                <!-- Tabla de Productos -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-800 text-white">
                                <th class="p-3 text-sm font-semibold rounded-tl-lg">SKU</th>
                                <th class="p-3 text-sm font-semibold">Producto</th>
                                <th class="p-3 text-sm font-semibold">Categoría</th>
                                <th class="p-3 text-sm font-semibold">Dueño</th>
                                <th class="p-3 text-sm font-semibold text-center">Stock Actual</th>
                                <!-- Nueva columna de Acciones -->
                                <th class="p-3 text-sm font-semibold text-right rounded-tr-lg">Acciones</th>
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
                                <!-- Botones de Editar y Eliminar -->
                                <td class="p-3 text-right space-x-2">
                                    <button wire:click="edit({{ $product->id }})" class="text-indigo-600 hover:text-indigo-900 font-bold text-xs underline">Editar</button>
                                    <button wire:click="delete({{ $product->id }})" wire:confirm="¿Seguro que deseas eliminar este producto?" class="text-red-600 hover:text-red-900 font-bold text-xs underline">Eliminar</button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">
                                    No hay productos registrados en el catálogo aún.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $products->links(data: ['scrollTo' => false]) }}
                </div>

            </div>
        </div>
    </div>
</div>