<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Local;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function porLocal(Local $local)
    {
        $productos = $local->productos()
            ->with('categorias', 'opciones.variantes')
            ->where('estatus', true)
            ->get();

        return response()->json($productos);
    }

    public function show(Producto $producto)
    {
        $producto->load('categorias', 'opciones.variantes');

        return response()->json($producto);
    }
}
