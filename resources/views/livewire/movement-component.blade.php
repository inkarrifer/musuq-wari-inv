<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Entradas y Salidas de Inventario') }}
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
                <a href="{{ route('inventario.pdf', ['target_user_id' => $target_user_id ?? '']) }}" target="_blank" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 shadow flex items-center gap-2 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Exportar PDF
                </a>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form wire:submit="save" class="mb-8 bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-4">
                        
                        <!-- Tipo de Operación -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Operación *</label>
                            <select wire:model.live="type" class="w-full border-gray-300 rounded-md shadow-sm font-bold {{ $type === 'entry' ? 'text-green-600' : 'text-red-600' }}">
                                <option value="entry">Entrada (Compra)</option>
                                <option value="exit">Salida (Venta)</option>
                            </select>
                        </div>

                        <!-- Selector de Artesano (Solo para el Admin) -->
                        @if($isAdmin)
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-indigo-700 mb-1 font-bold">Operar a nombre de (Dueño) *</label>
                            <select wire:model.live="target_user_id" class="w-full border-indigo-300 bg-indigo-50 rounded-md shadow-sm focus:ring-indigo-500">
                                @foreach($users as $userOption)
                                    <option value="{{ $userOption->id }}">{{ $userOption->name }} {{ auth()->id() == $userOption->id ? '(Mi cuenta)' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <div class="col-span-1 md:col-span-2"></div>
                        @endif

                        <div class="col-span-1 md:col-span-4 border-t border-gray-200 my-2"></div>

                        <!-- Buscador Autocompletable de Producto -->
                        <!-- Buscador / Combo Box de Producto -->
                        <div class="col-span-1 md:col-span-3 relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Producto *</label>
                            
                            @if(!$product_id)
                                <div class="relative">
                                    <!-- Caja de Búsqueda -->
                                    <input type="text" wire:model.live.debounce.300ms="search_product" 
                                           wire:click="$set('showDropdown', true)"
                                           placeholder="Buscar por nombre o clic en la flecha para ver todos..." 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 pr-10">
                                    
                                    <!-- Botón de Flecha simulando un Select clásico -->
                                    <button type="button" wire:click="$toggle('showDropdown')" class="absolute inset-y-0 right-0 px-3 flex items-center bg-gray-100 border-l border-gray-300 rounded-r-md text-gray-600 hover:bg-gray-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </button>
                                </div>
                                
                                <!-- Lista Desplegable -->
                                @if($showDropdown)
                                    <div class="absolute z-50 w-full bg-white border border-gray-300 rounded-md shadow-2xl mt-1 max-h-60 overflow-y-auto">
                                        <!-- Barra superior para cerrar -->
                                        <div class="p-2 bg-gray-100 border-b flex justify-between items-center sticky top-0">
                                            <span class="text-xs text-gray-500 font-semibold uppercase">Selecciona un producto</span>
                                            <button type="button" wire:click="$set('showDropdown', false)" class="text-red-600 hover:text-red-800 font-bold p-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                        </div>

                                        <!-- Opciones -->
                                        @forelse($productsList as $prod)
                                            <div wire:click="selectProduct({{ $prod->id }}, '{{ $prod->name }}', {{ $prod->stock }})" 
                                                 class="p-3 hover:bg-indigo-100 cursor-pointer border-b border-gray-100 flex justify-between items-center transition">
                                                <span class="font-medium text-gray-800">{{ $prod->name }}</span>
                                                <span class="text-xs font-bold {{ $prod->stock > 0 ? 'text-green-600' : 'text-red-600' }}">Stock: {{ $prod->stock }}</span>
                                            </div>
                                        @empty
                                            <div class="p-3 text-gray-500 text-sm text-center font-medium">No se encontraron productos en tu catálogo.</div>
                                        @endforelse
                                    </div>
                                @endif
                            @else
                                <!-- Producto Seleccionado -->
                                <div class="w-full bg-green-50 border border-green-300 text-green-800 rounded-md p-2 flex justify-between items-center shadow-sm">
                                    <span class="font-bold flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        {{ $selected_product_name }}
                                    </span>
                                    <button type="button" wire:click="resetProduct" class="text-red-500 hover:text-red-700 font-bold text-sm underline px-2">
                                        Cambiar
                                    </button>
                                </div>
                            @endif
                            @error('product_id') <span class="text-red-600 font-bold bg-red-100 p-2 rounded block mt-2">{{ $message }}</span> @enderror
                        </div>

                        <!-- Cantidad -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad *</label>
                            <input type="number" wire:model="quantity" min="1" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('quantity') <span class="text-red-600 font-bold bg-red-100 p-2 rounded block mt-2">{{ $message }}</span> @enderror
                        </div>

                        <!-- Campos Condicionales para ENTRADA -->
                        @if($type === 'entry')
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Costo Unitario (S/.) *</label>
                                <input type="number" step="0.01" wire:model="unit_cost" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500">
                                @error('unit_cost') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Proveedor (Opcional)</label>
                                <input type="text" wire:model="provider" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500">
                            </div>
                        @endif

                        <!-- Campos Condicionales para SALIDA -->
                        @if($type === 'exit')
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Precio de Venta Unitario (S/.) *</label>
                                <input type="number" step="0.01" wire:model="unit_price" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500">
                                @error('unit_price') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <!-- Comentarios -->
                        <div class="col-span-1 md:col-span-{{ $type === 'entry' ? '4' : '2' }}">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Comentarios / Notas</label>
                            <input type="text" wire:model="comments" class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        @if($movement_id)
                            <button type="button" wire:click="cancelEdit" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400 font-bold transition">
                                Cancelar
                            </button>
                        @endif
                        <button type="submit" class="{{ $movement_id ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-gray-800 hover:bg-gray-700' }} text-white px-6 py-2 rounded-md transition font-bold">
                            {{ $movement_id ? 'Actualizar Movimiento' : 'Registrar Movimiento' }}
                        </button>
                    </div>
                </form>

                @if (session()->has('message'))
                    <div class="p-4 mb-6 text-sm text-green-700 bg-green-100 rounded-lg">
                        {{ session('message') }}
                    </div>
                @endif

                <!-- Historial de Movimientos -->
                <div class="flex justify-between items-end mb-4">
                    <h3 class="text-lg font-medium text-gray-800">Historial de Movimientos {{ $isAdmin ? 'de este dueño' : '' }}</h3>
                    
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-bold text-gray-700 uppercase">Mostrar:</label>
                        <select wire:model.live="perPage" class="border-gray-300 rounded-md text-sm shadow-sm focus:ring-indigo-500 py-1">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-3 text-gray-600 font-semibold">Fecha</th>
                                <th class="p-3 text-gray-600 font-semibold">Tipo</th>
                                <th class="p-3 text-gray-600 font-semibold">Producto</th>
                                <th class="p-3 text-gray-600 font-semibold text-center">Cant.</th>
                                <th class="p-3 text-gray-600 font-semibold text-right">Monto Unit.</th>
                                <th class="p-3 text-gray-600 font-semibold">Digitado por</th>
                                <th class="p-3 text-gray-600 font-semibold text-right">Acciones</th> <!-- Novedad -->
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $movement)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 text-gray-500">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs font-bold {{ $movement->type === 'entry' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $movement->type === 'entry' ? 'ENTRADA' : 'SALIDA' }}
                                    </span>
                                </td>
                                <td class="p-3 font-medium text-gray-800">{{ $movement->product->name }}</td>
                                <td class="p-3 text-center font-bold">{{ $movement->quantity }}</td>
                                <td class="p-3 text-right">S/. {{ number_format($movement->type === 'entry' ? $movement->unit_cost : $movement->unit_price, 2) }}</td>
                                <td class="p-3 text-gray-500">{{ $movement->registrar->name }}</td>
                                <!-- Novedad: Botones CRUD -->
                                <td class="p-3 text-right space-x-2">
                                    <button wire:click="edit({{ $movement->id }})" class="text-indigo-600 hover:text-indigo-900 font-bold text-xs underline">Editar</button>
                                    <button wire:click="delete({{ $movement->id }})" wire:confirm="¿Seguro que deseas eliminar este movimiento? El stock se recalculará." class="text-red-600 hover:text-red-900 font-bold text-xs underline">Eliminar</button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="p-6 text-center text-gray-500">No hay movimientos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $movements->links(data: ['scrollTo' => false]) }}
                </div>

            </div>
        </div>
    </div>
</div>