<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bienvenido a Musuq Wari') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Aquí "llamamos" a nuestro componente Livewire -->
            <livewire:dashboard-alerts-component />

        </div>
    </div>
</x-app-layout>
