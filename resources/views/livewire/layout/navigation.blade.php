<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2" wire:navigate>
                        @php
                            $companyLogo = \App\Models\Setting::where('key', 'company_logo')->value('value');
                            $companyName = \App\Models\Setting::where('key', 'company_name')->value('value') ?? 'Musuq Wari';
                        @endphp

                        @if($companyLogo)
                            <img src="{{ asset('storage/' . $companyLogo) }}" alt="Logo" class="h-9 w-auto object-contain">
                        @else
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                        @endif
                        <span class="font-bold text-gray-800 text-lg hidden sm:block">{{ $companyName }}</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate title="Inicio">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </x-nav-link>

                    <x-nav-link :href="route('categorias')" :active="request()->routeIs('categorias')" wire:navigate>
                        {{ __('Categorías') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('productos')" :active="request()->routeIs('productos')" wire:navigate>
                        {{ __('Productos') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('movimientos')" :active="request()->routeIs('movimientos')" wire:navigate>
                        {{ __('Movimientos') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('caja')" :active="request()->routeIs('caja')" wire:navigate>
                        {{ __('Caja (Gastos)') }}
                    </x-nav-link>

                    @role('Admin')
                    <x-nav-link :href="route('reportes')" :active="request()->routeIs('reportes')" wire:navigate>
                        {{ __('Reportes') }}
                    </x-nav-link>
                    @endrole
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150 gap-2">
                            @if(auth()->user()->avatar)
                                <img class="h-8 w-8 object-cover rounded-full border border-gray-200" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar">
                            @else
                                <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-xs border border-indigo-200">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif
                            <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            {{ __('Mi Perfil') }}
                        </x-dropdown-link>

                        @role('Admin')
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            <x-dropdown-link :href="route('usuarios')" wire:navigate>
                                {{ __('Gestión de Usuarios') }}
                            </x-dropdown-link>
                            
                            <x-dropdown-link :href="route('configuracion')" wire:navigate>
                                {{ __('Configuración General') }}
                            </x-dropdown-link>
                            
                            <div class="border-t border-gray-100 my-1"></div>
                        @endrole

                        <button wire:click="logout" class="w-full text-start">
                            <x-dropdown-link>
                                {{ __('Cerrar Sesión') }}
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                {{ __('Inicio') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('categorias')" :active="request()->routeIs('categorias')" wire:navigate>
                {{ __('Categorías') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('productos')" :active="request()->routeIs('productos')" wire:navigate>
                {{ __('Productos') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('movimientos')" :active="request()->routeIs('movimientos')" wire:navigate>
                {{ __('Movimientos') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('caja')" :active="request()->routeIs('caja')" wire:navigate>
                {{ __('Caja (Gastos)') }}
            </x-responsive-nav-link>
            @role('Admin')
                <x-responsive-nav-link :href="route('reportes')" :active="request()->routeIs('reportes')" wire:navigate>
                    {{ __('Reportes') }}
                </x-responsive-nav-link>
            @endrole
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile')" wire:navigate>
                    {{ __('Mi Perfil') }}
                </x-responsive-nav-link>

                @role('Admin')
                    <x-responsive-nav-link :href="route('usuarios')" :active="request()->routeIs('usuarios')" wire:navigate>
                        {{ __('Gestión de Usuarios') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('configuracion')" :active="request()->routeIs('configuracion')" wire:navigate>
                        {{ __('Configuración General') }}
                    </x-responsive-nav-link>
                @endrole

                <button wire:click="logout" class="w-full text-start">
                    <x-responsive-nav-link>
                        {{ __('Cerrar Sesión') }}
                    </x-responsive-nav-link>
                </button>
            </div>
        </div>
    </div>
</nav>