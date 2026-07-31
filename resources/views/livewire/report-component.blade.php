<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reporte Financiero y de Movimientos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-end gap-2 mb-6">
                <!-- Botón Excel -->
                <button type="button" wire:click="exportExcel" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 shadow flex items-center gap-2 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Exportar Excel
                </button>
                <!-- Botón PDF -->
                <a href="{{ route('reportes.pdf', ['owner_id' => $owner_id, 'product_id' => $product_id, 'start_date' => $start_date, 'end_date' => $end_date]) }}" 
                   target="_blank" 
                   class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 shadow flex items-center gap-2 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Exportar PDF
                </a>
            </div>

            <!-- KPIs (Indicadores Clave) - Ahora son 3 columnas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500 font-semibold uppercase">Total Invertido (Compras)</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">S/. {{ number_format($inversion_total, 2) }}</h3>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                    <p class="text-sm text-gray-500 font-semibold uppercase">Total Ingresos (Ventas)</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">S/. {{ number_format($ventas_totales, 2) }}</h3>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 {{ $ganancia_neta >= 0 ? 'border-indigo-600' : 'border-red-600' }}">
                    <p class="text-sm text-gray-500 font-semibold uppercase">Ganancia Neta (Ventas - Compras)</p>
                    <h3 class="text-3xl font-bold mt-2 {{ $ganancia_neta >= 0 ? 'text-indigo-700' : 'text-red-600' }}">
                        S/. {{ number_format($ganancia_neta, 2) }}
                    </h3>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Barra de Filtros -->
                <div class="bg-gray-50 p-4 rounded-lg mb-6 flex flex-col gap-4 border border-gray-200">
                    
                    <!-- Fila Superior de Filtros (Dueño, Fechas, Limpiar) -->
                    <div class="flex flex-wrap gap-4 items-end">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Filtrar por Dueño del Capital</label>
                            <select wire:model.live="owner_id" class="w-full border-gray-300 rounded-md text-sm">
                                <option value="">Todos los dueños</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Desde</label>
                            <input type="date" wire:model.live="start_date" class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Hasta</label>
                            <input type="date" wire:model.live="end_date" class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                        <div>
                            <button wire:click="$set('owner_id', ''); $set('start_date', ''); $set('end_date', ''); resetProduct();" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-sm font-bold transition">
                                Limpiar Filtros
                            </button>
                        </div>
                    </div>

                    <!-- Fila Inferior: Buscador de Productos -->
                    <div class="w-full relative mt-2 pt-4 border-t border-gray-200 flex flex-wrap gap-4 items-start">
                        
                        <div class="flex-1 relative w-full">
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Filtrar por Producto Específico</label>
                            
                            @if(!$product_id)
                                <div class="relative">
                                    <input type="text" wire:model.live.debounce.300ms="search_product" 
                                           wire:click="$set('showDropdown', true)"
                                           placeholder="Buscar un producto (Deja en blanco para mostrar todos)..." 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 text-sm pr-10">
                                    
                                    <button type="button" wire:click="$toggle('showDropdown')" class="absolute inset-y-0 right-0 px-3 flex items-center bg-gray-100 border-l border-gray-300 rounded-r-md text-gray-600 hover:bg-gray-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </button>
                                </div>
                                
                                @if($showDropdown)
                                    <div class="absolute z-50 w-full bg-white border border-gray-300 rounded-md shadow-2xl mt-1 max-h-60 overflow-y-auto">
                                        <div class="p-2 bg-gray-100 border-b flex justify-between items-center sticky top-0">
                                            <span class="text-xs text-gray-500 font-semibold uppercase">Sugerencias</span>
                                            <button type="button" wire:click="$set('showDropdown', false)" class="text-red-600 font-bold p-1">X</button>
                                        </div>
                                        @forelse($productsList as $prod)
                                            <div wire:click="selectProduct({{ $prod->id }}, '{{ $prod->name }}')" 
                                                 class="p-3 hover:bg-indigo-50 cursor-pointer border-b border-gray-100 text-gray-800 text-sm font-medium">
                                                {{ $prod->name }}
                                            </div>
                                        @empty
                                            <div class="p-3 text-gray-500 text-sm text-center italic">Escribe para buscar...</div>
                                        @endforelse
                                    </div>
                                @endif
                            @else
                                <div class="w-full bg-indigo-50 border border-indigo-200 text-indigo-800 rounded-md p-2 flex justify-between items-center shadow-sm">
                                    <span class="font-bold text-sm flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        {{ $selected_product_name }}
                                    </span>
                                    <button type="button" wire:click="resetProduct" class="text-red-500 hover:text-red-700 font-bold text-xs underline px-2">Quitar filtro de producto</button>
                                </div>
                            @endif
                        </div>

                        <div class="w-full sm:w-auto min-w-[150px]">
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Mostrar</label>
                            <select wire:model.live="perPage" class="w-full border-gray-300 rounded-md text-sm shadow-sm focus:ring-indigo-500">
                                <option value="10">10 por pág.</option>
                                <option value="20">20 por pág.</option>
                                <option value="50">50 por pág.</option>
                                <option value="100">100 por pág.</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Resultados -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-800 text-white">
                                <th class="p-3 font-semibold rounded-tl-lg">Fecha</th>
                                <th class="p-3 font-semibold">Tipo</th>
                                <th class="p-3 font-semibold">Producto</th>
                                <th class="p-3 font-semibold">Dueño</th>
                                <th class="p-3 font-semibold text-center">Cant.</th>
                                <th class="p-3 font-semibold text-right rounded-tr-lg">Total Operación</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $movement)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 text-gray-500">{{ $movement->created_at->format('d/m/Y') }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs font-bold {{ $movement->type === 'entry' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $movement->type === 'entry' ? 'COMPRA' : 'VENTA' }}
                                    </span>
                                </td>
                                <td class="p-3 font-medium text-gray-800">{{ $movement->product->name }}</td>
                                <td class="p-3 text-gray-600 font-semibold">{{ $movement->product->owner->name }}</td>
                                <td class="p-3 text-center font-bold">{{ $movement->quantity }}</td>
                                <td class="p-3 text-right font-bold text-gray-700">
                                    S/. {{ number_format($movement->quantity * ($movement->type === 'entry' ? $movement->unit_cost : $movement->unit_price), 2) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">No hay datos para los filtros seleccionados.</td>
                            </tr>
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