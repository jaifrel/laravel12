<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LocalController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\DireccionController;
use App\Http\Controllers\Api\PedidoController;
use App\Http\Controllers\Api\RiderAuthController;



Route::post('/registro', [AuthController::class, 'registro']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/riders/login', [App\Http\Controllers\Api\RiderAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/locales', [LocalController::class, 'index']);
    Route::get('/locales/{local}', [LocalController::class, 'show']);

    Route::get('/locales/{local}/productos', [ProductoController::class, 'porLocal']);
    Route::get('/productos/{producto}', [ProductoController::class, 'show']);

    Route::get('/categorias', [CategoriaController::class, 'index']);

    Route::get('/direcciones', [DireccionController::class, 'index']);
    Route::post('/direcciones', [DireccionController::class, 'store']);

    Route::post('/pedidos', [PedidoController::class, 'store']);

    Route::get('/pedidos', [App\Http\Controllers\Api\PedidoController::class, 'index']);

    Route::get('/rider/pedidos', [RiderAuthController::class, 'pedidos']);
    Route::post('/rider/pedidos/{id}/aceptar', [RiderAuthController::class, 'aceptar']);
    Route::post('/rider/pedidos/{id}/rechazar', [RiderAuthController::class, 'rechazar']);
    Route::post('/rider/pedidos/{id}/en-camino', [RiderAuthController::class, 'enCamino']);
    Route::post('/rider/pedidos/{id}/entregado', [RiderAuthController::class, 'entregado']);
});
