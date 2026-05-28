<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\PedidoProducto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{

    public function index(Request $request)
    {
        $pedidos = Pedido::with(['local', 'direccion', 'productos.producto'])
            ->where('cliente_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($pedidos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'local_id'                       => 'required|exists:locales,id',
            'direccion_id'                   => 'required|exists:direcciones,id',
            'notas'                          => 'nullable|string',
            'productos'                      => 'required|array|min:1',
            'productos.*.producto_id'        => 'required|exists:productos,id',
            'productos.*.cantidad'           => 'required|integer|min:1',
            'productos.*.precio_unitario'    => 'required|numeric|min:0',
            'productos.*.subtotal'           => 'required|numeric|min:0',
            'metodo_pago'                    => 'required|in:efectivo,online,post',
        ]);

        DB::beginTransaction();

        try {
            $total = collect($request->productos)->sum('subtotal');

            $pedido = Pedido::create([
                'cliente_id'   => $request->user()->id,
                'local_id'     => $request->local_id,
                'direccion_id' => $request->direccion_id,
                'notas'        => $request->notas,
                'total'        => $total,
                'estado'       => 'pendiente',
            ]);

            foreach ($request->productos as $producto) {
                PedidoProducto::create([
                    'pedido_id'       => $pedido->id,
                    'producto_id'     => $producto['producto_id'],
                    'cantidad'        => $producto['cantidad'],
                    'precio_unitario' => $producto['precio_unitario'],
                    'subtotal'        => $producto['subtotal'],
                ]);
            }

            DB::commit();

            return response()->json($pedido, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al crear el pedido'], 500);
        }
    }
}
