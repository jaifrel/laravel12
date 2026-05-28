<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Riders;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pedido::with(['cliente', 'local', 'direccion', 'rider', 'productos.producto']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('cliente', function ($q) use ($search) {
                $q->where('nombre', 'like', "%$search%");
            });
        }

        $pedidos = $query->latest()->paginate(15)->withQueryString();
        $count_pedidos = $pedidos->total();

        return view('pedidos.index', compact('pedidos', 'count_pedidos'));
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['cliente', 'local', 'direccion', 'rider', 'productos.producto']);
        $riders = Riders::where('activo', true)->get();
        return view('pedidos.show', compact('pedido', 'riders'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'rider_id' => 'nullable|exists:riders,id',
            'estado'   => 'required|in:pendiente,asignado,aceptado,en_camino,entregado,cancelado',
        ]);

        $pedido->update([
            'rider_id' => $request->rider_id,
            'estado'   => $request->estado,
        ]);

        return redirect()->route('pedidos.show', $pedido)->with('success', 'Pedido actualizado correctamente.');
    }
}
