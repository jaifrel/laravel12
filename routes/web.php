<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RestaurantesController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CategoriaProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\LocalController;
use App\Http\Controllers\OpcionProductoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\RidersController;
use App\Http\Controllers\TipoLocalController;
use App\Http\Controllers\PedidoController;

/* Pgina Principal*/
Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard/delete/{id}', [DashboardController::class, 'delete'])->name('dashboard.delete');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('dashboard/store', [DashboardController::class, 'store'])->name('dashboard.store');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard/update/{id}', [DashboardController::class, 'update'])->name('dashboard.update');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard/show/{id}', [DashboardController::class, 'show'])->name('dashboard.show');
});

/*Pagina Restaurante*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('restaurantes', [RestaurantesController::class, 'index'])->name('restaurantes');
});

/*Pagina Categorias*/

Route::resource('categorias', CategoriaController::class);

/*Pagina Riders*/

Route::resource('riders', RidersController::class)->parameters([
    'riders' => 'rider'
]);

/*Pagina Tipos de Locales*/

Route::resource('tipos-locales', TipoLocalController::class)->parameters([
    'tipos-locales' => 'tipoLocal'
]);

/*Pagina Locales/Restaurantes*/

Route::resource('locales', LocalController::class)->parameters([
    'locales' => 'local'
]);

/*Pagina Clientes*/

Route::resource('clientes', ClienteController::class)->parameters([
    'clientes' => 'cliente'
]);

/*Pagina Categorias de los productos*/

Route::resource('categorias-productos', CategoriaProductoController::class)->parameters([
    'categorias-productos' => 'categoriaProducto'
]);

/*Paginas de los productos*/

Route::resource('productos',ProductoController::class)->parameters([
    'productos' => 'producto'
]);

/*Paginas de opciones de productos */

Route::resource('opciones-productos',OpcionProductoController::class)->parameters([
    'opciones-productos' => 'opcionProducto'
]);

/*Paginas de opciones de pedidos */

Route::resource('pedidos', PedidoController::class)->parameters([
    'pedidos' => 'pedido'
]);

require __DIR__.'/settings.php';

