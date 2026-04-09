<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Módulos StockApp-SENA
    Route::resource('categorias', \App\Http\Controllers\CategoriaController::class)->parameters(['categorias' => 'categoria']);
    Route::resource('subcategorias', \App\Http\Controllers\SubcategoriaController::class)->parameters(['subcategorias' => 'subcategoria']);
    Route::resource('productos', \App\Http\Controllers\ProductoController::class)->parameters(['productos' => 'producto']);
    Route::resource('proveedores', \App\Http\Controllers\ProveedorController::class)->parameters(['proveedores' => 'proveedor']);
    Route::resource('clientes', \App\Http\Controllers\ClienteController::class)->parameters(['clientes' => 'cliente']);
    Route::resource('entradas', \App\Http\Controllers\EntradaController::class)->parameters(['entradas' => 'entrada']);
    Route::resource('salidas', \App\Http\Controllers\SalidaController::class)->parameters(['salidas' => 'salida']);
    Route::get('movimientos', [\App\Http\Controllers\MovimientoController::class, 'index'])->name('movimientos.index');
    Route::get('movimientos/{movimiento}', [\App\Http\Controllers\MovimientoController::class, 'show'])->name('movimientos.show');
    Route::get('reportes/inventario', [\App\Http\Controllers\ReporteController::class, 'inventario'])->name('reportes.inventario');
});

require __DIR__.'/auth.php';
