<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Entradas y Salidas de Inventario') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Formulario Dinámico -->
                <form wire:submit="save" class="mb-8 bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-4">
                        
                        <!-- Tipo de Movimiento (Usa .live para actualizar la UI al instante) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Operación *</label>
                            <select wire:model.live="type" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold {{ $type === 'entry' ? 'text-green-600' : 'text-red-600' }}">
                                <option value="entry">Entrada (Compra/Producción)</option>
                                <option value="exit">Salida (Venta)</option>
                            </select>
                        </div>

                        <!-- Selección de Producto -->
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Producto *</label>
                            <select wire:model="product_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Seleccione un producto...</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock }})</option>
                                @endforeach
                            </select>
                            @error('product_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Cantidad -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad *</label>
                            <input type="number" wire:model="quantity" min="1" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('quantity') <span class="text-red-600 font-bold bg-red-100 p-2 rounded block mt-2">{{ $message }}</span> @enderror
                        </div>

                        <!-- Campos Condicionales para ENTRADA -->
                        @if($type === 'entry')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Costo Unitario (S/.) *</label>
                                <input type="number" step="0.01" wire:model="unit_cost" placeholder="Ej: 15.50" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                                @error('unit_cost') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Proveedor (Opcional)</label>
                                <input type="text" wire:model="provider" placeholder="Nombre del artesano externo o taller" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                            </div>
                        @endif

                        <!-- Campos Condicionales para SALIDA -->
                        @if($type === 'exit')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Precio de Venta Unitario (S/.) *</label>
                                <input type="number" step="0.01" wire:model="unit_price" placeholder="Ej: 45.00" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                                @error('unit_price') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <!-- Comentarios -->
                        <div class="col-span-1 md:col-span-{{ $type === 'entry' ? '1' : '3' }}">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Comentarios / Notas</label>
                            <input type="text" wire:model="comments" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="flex justify-end mt-4">
                        <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition">
                            Registrar Movimiento
                        </button>
                    </div>
                </form>

                <!-- Alerta -->
                @if (session()->has('message'))
                    <div class="p-4 mb-6 text-sm text-green-700 bg-green-100 rounded-lg">
                        {{ session('message') }}
                    </div>
                @endif

                <!-- Historial de Movimientos -->
                <h3 class="text-lg font-medium text-gray-800 mb-4">Últimos Movimientos</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-3 text-gray-600 font-semibold">Fecha</th>
                                <th class="p-3 text-gray-600 font-semibold">Tipo</th>
                                <th class="p-3 text-gray-600 font-semibold">Producto</th>
                                <th class="p-3 text-gray-600 font-semibold text-center">Cant.</th>
                                <th class="p-3 text-gray-600 font-semibold text-right">Monto Unit.</th>
                                <th class="p-3 text-gray-600 font-semibold">Registrado por</th>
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
                                <td class="p-3 text-right">
                                    S/. {{ number_format($movement->type === 'entry' ? $movement->unit_cost : $movement->unit_price, 2) }}
                                </td>
                                <td class="p-3 text-gray-500">{{ $movement->registrar->name }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">No hay movimientos registrados.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
