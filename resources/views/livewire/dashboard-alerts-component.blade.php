<div>
    <!-- Tarjetas de Resumen -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-indigo-500">
            <p class="text-sm text-gray-500 font-semibold uppercase">Total de Productos en Catálogo</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalProducts }}</h3>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6 border-l-4 {{ $totalStockBajo > 0 ? 'border-red-500' : 'border-green-500' }}">
            <p class="text-sm text-gray-500 font-semibold uppercase">Alertas de Stock Bajo</p>
            <h3 class="text-3xl font-bold mt-2 {{ $totalStockBajo > 0 ? 'text-red-600' : 'text-green-600' }}">
                {{ $totalStockBajo }}
            </h3>
        </div>
    </div>

    <!-- Sección de Alerta o Mensaje de Éxito -->
    @if($totalStockBajo > 0)
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-red-200">
        <div class="bg-red-50 px-6 py-4 border-b border-red-200">
            <h3 class="text-lg font-bold text-red-800 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Atención: Necesitas reabastecer estos productos
            </h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b">
                            <th class="p-3 font-semibold text-gray-600">SKU</th>
                            <th class="p-3 font-semibold text-gray-600">Producto</th>
                            <th class="p-3 font-semibold text-gray-600">Categoría</th>
                            <th class="p-3 font-semibold text-gray-600 text-center">Stock Actual</th>
                            <th class="p-3 font-semibold text-gray-600 text-center">Mínimo Configurado</th>
                            <th class="p-3 font-semibold text-gray-600 text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockProducts as $product)
                        <tr class="border-b hover:bg-red-50 transition">
                            <td class="p-3 text-gray-500">{{ $product->sku ?? 'N/A' }}</td>
                            <td class="p-3 font-medium text-gray-800">{{ $product->name }}</td>
                            <td class="p-3 text-gray-600">{{ $product->category->name }}</td>
                            <td class="p-3 text-center font-bold text-red-600">{{ $product->stock }}</td>
                            <td class="p-3 text-center text-gray-500">{{ $product->min_stock }}</td>
                            <td class="p-3 text-center">
                                <a href="{{ route('movimientos') }}" wire:navigate class="text-indigo-600 hover:text-indigo-900 font-semibold text-xs bg-indigo-50 px-3 py-1 rounded border border-indigo-200">
                                    Registrar Entrada
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="bg-green-50 rounded-lg p-8 text-center border border-green-200 mt-6 shadow-sm">
        <svg class="w-16 h-16 text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <h3 class="text-xl font-bold text-green-800">¡Inventario Saludable!</h3>
        <p class="text-green-700 mt-2">Todos tus productos cuentan con stock suficiente según tus parámetros mínimos.</p>
    </div>
    @endif
</div>
