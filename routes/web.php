<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\CategoryComponent;
use App\Livewire\ProductComponent;
use App\Livewire\MovementComponent;

Route::redirect('/', '/login');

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

// Nueva ruta para configuraciones
Route::get('/configuracion', App\Livewire\SystemSettingsComponent::class)
    ->middleware(['auth', 'verified'])
    ->name('configuracion');

// PDF del Reporte
Route::get('/reportes/pdf', function (Illuminate\Http\Request $request) {
    // 1. Capturar los filtros enviados desde la URL
    $owner_id = $request->query('owner_id');
    $product_id = $request->query('product_id');
    $start_date = $request->query('start_date');
    $end_date = $request->query('end_date');

    // 2. Construir la misma consulta filtrada
    $query = \App\Models\Movement::with(['product.owner', 'registrar']);

    if ($owner_id) {
        $query->whereHas('product', function ($q) use ($owner_id) {
            $q->where('user_id', $owner_id);
        });
    }
    if ($product_id) {
        $query->where('product_id', $product_id);
    }
    if ($start_date) {
        $query->whereDate('created_at', '>=', $start_date);
    }
    if ($end_date) {
        $query->whereDate('created_at', '<=', $end_date);
    }

    $movements = $query->latest()->get();

    // 3. Cálculos Financieros para el PDF
    $inversion_total = $movements->where('type', 'entry')->sum(fn($m) => $m->quantity * $m->unit_cost);
    $ventas_totales = $movements->where('type', 'exit')->sum(fn($m) => $m->quantity * $m->unit_price);
    $ganancia_neta = $ventas_totales - $inversion_total;

    // 4. Obtener nombres legibles de los filtros para el encabezado del PDF
    $owner_name = $owner_id ? \App\Models\User::find($owner_id)->name : 'Todos los dueños (Global)';
    $product_name = $product_id ? \App\Models\Product::find($product_id)->name : 'Todos los productos';

    // 5. Cargar la vista y usar ->stream() para abrir en nueva pestaña
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.report', [
        'movements' => $movements,
        'inversion_total' => $inversion_total,
        'ventas_totales' => $ventas_totales,
        'ganancia_neta' => $ganancia_neta,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'owner_name' => $owner_name,
        'product_name' => $product_name,
        'fecha' => now()->format('d/m/Y H:i')
    ]);

    return $pdf->stream('reporte-financiero.pdf');
})->middleware(['auth'])->name('reportes.pdf');

// PDF del Catálogo de Productos
Route::get('/catalogo/pdf', function (Illuminate\Http\Request $request) {
    $user = auth()->user();
    $filter_user_id = $request->query('user_id');
    $filter_category_id = $request->query('category_id');

    $query = \App\Models\Product::with(['category', 'owner'])->latest();
    
    // Aplicar Filtros
    if (!$user->hasRole('Admin')) {
        $query->where('user_id', $user->id);
    } elseif ($filter_user_id) {
        $query->where('user_id', $filter_user_id);
    }

    if ($filter_category_id) {
        $query->where('category_id', $filter_category_id);
    }

    // Nombres para el encabezado del PDF
    $owner_name = $filter_user_id ? \App\Models\User::find($filter_user_id)->name : 'Todos los dueños';
    $category_name = $filter_category_id ? \App\Models\Category::find($filter_category_id)->name : 'Todas las categorías';

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.products', [
        'products' => $query->get(),
        'fecha' => now()->format('d/m/Y H:i'),
        'owner_name' => $owner_name,
        'category_name' => $category_name
    ]);
    return $pdf->stream('catalogo-musuq-wari.pdf');
})->middleware(['auth'])->name('catalogo.pdf');

// PDF del Historial de Movimientos
Route::get('/inventario/pdf', function (Illuminate\Http\Request $request) {
    $user = auth()->user();
    $isAdmin = $user->hasRole('Admin');
    $target_user_id = $request->query('target_user_id');

    $query = \App\Models\Movement::with(['product.owner', 'registrar'])->latest();
    
    if (!$isAdmin) {
        $query->whereHas('product', function($q) use ($user) {
            $q->where('user_id', $user->id);
        });
    } else {
        if ($target_user_id) {
            $query->whereHas('product', function($q) use ($target_user_id) {
                $q->where('user_id', $target_user_id);
            });
        }
    }

    $dueño = $target_user_id ? \App\Models\User::find($target_user_id)->name : 'Todos (Global)';

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.movements', [
        'movements' => $query->get(), 
        'fecha' => now()->format('d/m/Y H:i'),
        'dueño' => $dueño
    ]);
    return $pdf->stream('historial-inventario.pdf');
})->middleware(['auth'])->name('inventario.pdf');

// Nueva ruta para caja
Route::get('/caja', \App\Livewire\ExpenseComponent::class)
    ->middleware(['auth', 'verified'])
    ->name('caja');

require __DIR__.'/auth.php';
