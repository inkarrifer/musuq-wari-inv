<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Foto de Perfil
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            Actualiza tu imagen para que sea más fácil reconocerte en el sistema.
        </p>
    </header>

    <form wire:submit="save" class="mt-6 space-y-6">
        <div class="flex items-center gap-6">
            <!-- Círculo de la foto actual o Preview de la nueva -->
            <div class="shrink-0">
                @if ($photo)
                    <img class="h-24 w-24 object-cover rounded-full shadow-md border-4 border-white" src="{{ $photo->temporaryUrl() }}" alt="Previsualización">
                @elseif (auth()->user()->avatar)
                    <img class="h-24 w-24 object-cover rounded-full shadow-md border-4 border-white" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Foto actual">
                @else
                    <div class="h-24 w-24 rounded-full bg-indigo-100 flex items-center justify-center shadow-md border-4 border-white text-indigo-500 font-bold text-2xl">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                @endif
            </div>

            <!-- Botón de subida -->
            <div>
                <input type="file" wire:model="photo" id="photo-upload" class="hidden" accept="image/*">
                <label for="photo-upload" class="cursor-pointer inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none transition ease-in-out duration-150">
                    Seleccionar Nueva Foto
                </label>
                <div wire:loading wire:target="photo" class="text-sm text-indigo-600 font-bold mt-2 block">Cargando previsualización...</div>
                @error('photo') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                Guardar Foto
            </button>

            @if (session()->has('message'))
                <span class="text-sm text-green-600 font-bold">{{ session('message') }}</span>
            @endif
        </div>
    </form>
</section>
