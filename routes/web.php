<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\CategoryComponent;
use App\Livewire\ProductComponent;
use App\Livewire\MovementComponent;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Nueva ruta para categorías
Route::get('/categorias', CategoryComponent::class)
    ->middleware(['auth', 'verified'])
    ->name('categorias');

// Nueva ruta para productos
Route::get('/productos', ProductComponent::class)
    ->middleware(['auth', 'verified'])
    ->name('productos');

// Nueva ruta para movimientos
Route::get('/movimientos', MovementComponent::class)
    ->middleware(['auth', 'verified'])
    ->name('movimientos');

// Nueva ruta para reportes
Route::get('/reportes', App\Livewire\ReportComponent::class)
    ->middleware(['auth', 'verified'])
    ->name('reportes');

// Nueva ruta para usuarios
Route::get('/usuarios', App\Livewire\UserComponent::class)
    ->middleware(['auth', 'verified'])
    ->name('usuarios');

require __DIR__.'/auth.php';
