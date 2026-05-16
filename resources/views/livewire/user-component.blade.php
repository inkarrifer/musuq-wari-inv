<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Usuarios (Artesanos)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form wire:submit="save" class="mb-8 bg-gray-50 p-6 rounded-lg border border-gray-200 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo *</label>
                        <input type="text" wire:model="name" class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico *</label>
                        <input type="email" wire:model="email" class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña (Mín. 8) *</label>
                        <input type="password" wire:model="password" class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-3 flex justify-end mt-2">
                        <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-700">
                            Registrar Usuario
                        </button>
                    </div>
                </form>

                @if (session()->has('message'))
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
                        {{ session('message') }}
                    </div>
                @endif

                <h3 class="text-lg font-medium text-gray-800 mb-4">Usuarios Registrados</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-3 text-gray-600 font-semibold">Nombre</th>
                                <th class="p-3 text-gray-600 font-semibold">Correo</th>
                                <th class="p-3 text-gray-600 font-semibold">Rol</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-medium text-gray-800">{{ $user->name }}</td>
                                <td class="p-3 text-gray-500">{{ $user->email }}</td>
                                <td class="p-3">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">
                                        {{ $user->getRoleNames()->first() }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="p-4 text-center text-gray-500">No hay otros usuarios.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>