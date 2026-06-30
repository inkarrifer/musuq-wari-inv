<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Caja - Control de Pagos a Artesanos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-end gap-2 mb-4">
                <button type="button" wire:click="exportExcel" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 shadow flex items-center gap-2 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Exportar Excel
                </button>
                <button type="button" wire:click="exportPDF" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 shadow flex items-center gap-2 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Exportar PDF
                </button>
            </div>

            @if (session()->has('message'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('message') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">
                        {{ $isEditMode ? 'Editar Pago' : 'Registrar Nuevo Pago' }}
                    </h3>

                    <form wire:submit.prevent="save">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Destinatario (Artesano)</label>
                                <select wire:model="artesano_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full text-sm" required>
                                    <option value="">-- Seleccionar --</option>
                                    @foreach($artesanos as $artesano)
                                        <option value="{{ $artesano->id }}">{{ $artesano->name }}</option>
                                    @endforeach
                                </select>
                                @error('artesano_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Monto (S/)</label>
                                <input type="number" step="0.10" wire:model="amount" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full text-sm" required>
                                @error('amount') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="lg:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Motivo / Glosa</label>
                                <input type="text" wire:model="reason" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full text-sm">
                                @error('reason') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 mt-4">
                            @if($isEditMode)
                                <button type="button" wire:click="cancelEdit" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400 font-bold transition">
                                    Cancelar
                                </button>
                            @endif
                            <button type="submit" class="{{ $isEditMode ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-gray-800 hover:bg-gray-700' }} text-white px-6 py-2 rounded-md transition font-bold">
                                {{ $isEditMode ? 'Actualizar Pago' : 'Registrar Pago' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <div class="mb-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Desde Fecha</label>
                                <input type="date" wire:model.live="filter_date_from" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Hasta Fecha</label>
                                <input type="date" wire:model.live="filter_date_to" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Filtrar por Artesano</label>
                                <select wire:model.live="filter_artesano" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full text-sm">
                                    <option value="">Todos los artesanos</option>
                                    @foreach($artesanos as $artesano)
                                        <option value="{{ $artesano->id }}">{{ $artesano->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-800 text-white">
                                    <th class="p-3 text-sm font-semibold rounded-tl-lg">Fecha</th>
                                    <th class="p-3 text-sm font-semibold">Pagado A</th>
                                    <th class="p-3 text-sm font-semibold">Detalle/Motivo</th>
                                    <th class="p-3 text-sm font-semibold">Registrado Por</th>
                                    <th class="p-3 text-sm font-semibold text-right">Monto</th>
                                    <th class="p-3 text-sm font-semibold text-right rounded-tr-lg">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($expenses as $expense)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="p-3 text-sm text-gray-500">{{ $expense->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="p-3 text-sm font-medium text-gray-800">{{ $expense->artesano->name ?? 'N/A' }}</td>
                                    <td class="p-3 text-sm text-gray-600">{{ ucfirst($expense->reason) }}</td>
                                    <td class="p-3 text-sm text-gray-600">{{ $expense->user->name }}</td>
                                    <td class="p-3 text-sm text-right font-bold text-red-600">- S/ {{ number_format($expense->amount, 2) }}</td>
                                    
                                    <td class="p-3 text-right space-x-2">
                                        <button wire:click="edit({{ $expense->id }})" class="text-indigo-600 hover:text-indigo-900 font-bold text-xs underline">Editar</button>
                                        <button wire:click="delete({{ $expense->id }})" wire:confirm="¿Seguro que deseas eliminar este registro?" class="text-red-600 hover:text-red-900 font-bold text-xs underline">Eliminar</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-gray-500">
                                        No hay registros de salidas que coincidan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-100 border-t-2 border-gray-200">
                                <tr>
                                    <td colspan="4" class="p-3 text-right text-sm font-bold text-gray-800 uppercase tracking-wider">
                                        Total Filtrado:
                                    </td>
                                    <td class="p-3 text-right text-sm font-bold text-red-700">
                                        - S/ {{ number_format($totalExpenses, 2) }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $expenses->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>