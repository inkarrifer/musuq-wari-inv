<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reporte Financiero y de Movimientos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- 2. MOVIMOS LOS BOTONES AQUÍ (Dentro de la jurisdicción de Livewire) -->
            <div class="flex justify-end gap-2 mb-6">
                <!-- Botón Excel -->
                <button type="button" wire:click="exportExcel" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 shadow flex items-center gap-2 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Exportar Excel
                </button>
                <!-- Botón PDF -->
                <button type="button" wire:click="exportPdf" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 shadow flex items-center gap-2 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Exportar PDF
                </button>
            </div>
            <!-- KPIs (Indicadores Clave) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500 font-semibold uppercase">Total Invertido (Compras)</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">S/. {{ number_format($inversion_total, 2) }}</h3>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                    <p class="text-sm text-gray-500 font-semibold uppercase">Total Ingresos (Ventas)</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">S/. {{ number_format($ventas_totales, 2) }}</h3>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Barra de Filtros -->
                <div class="bg-gray-50 p-4 rounded-lg mb-6 flex flex-wrap gap-4 items-end border border-gray-200">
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
                        <button wire:click="$set('owner_id', ''); $set('start_date', ''); $set('end_date', '');" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-sm font-bold transition">
                            Limpiar
                        </button>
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

            </div>
        </div>
    </div>
</div>
