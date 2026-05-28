<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Riders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RiderAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $rider = Riders::where('email', $request->email)->first();


        if (!$rider || !Hash::check($request->password, $rider->password)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        if (!$rider->activo) {
            return response()->json(['message' => 'Tu cuenta está inactiva'], 403);
        }

        $token = $rider->createToken('rider-token', ['rider'])->plainTextToken;

        return response()->json([
            'rider' => $rider,
            'token' => $token,
        ]);
    }

    public function pedidos(Request $request)
{
    $pedidos = \App\Models\Pedido::with(['cliente', 'local', 'direccion', 'productos.producto'])
        ->where('rider_id', $request->user()->id)
        ->whereIn('estado', ['asignado', 'aceptado', 'en_camino'])
        ->latest()
        ->get();

    return response()->json($pedidos);
}

public function aceptar(Request $request, $id)
{
    $pedido = \App\Models\Pedido::where('id', $id)
        ->where('rider_id', $request->user()->id)
        ->firstOrFail();

    $pedido->update([
        'estado' => 'aceptado',
        'rider_aceptado_at' => now(),
    ]);

    return response()->json(['message' => 'Pedido aceptado']);
}

public function rechazar(Request $request, $id)
{
    $pedido = \App\Models\Pedido::where('id', $id)
        ->where('rider_id', $request->user()->id)
        ->firstOrFail();

    $pedido->update([
        'estado'    => 'pendiente',
        'rider_id'  => null,
    ]);

    return response()->json(['message' => 'Pedido rechazado']);
}

public function enCamino(Request $request, $id)
{
    $pedido = \App\Models\Pedido::where('id', $id)
        ->where('rider_id', $request->user()->id)
        ->firstOrFail();

    $pedido->update(['estado' => 'en_camino']);

    return response()->json(['message' => 'Pedido en camino']);
}

public function entregado(Request $request, $id)
{
    $pedido = \App\Models\Pedido::where('id', $id)
        ->where('rider_id', $request->user()->id)
        ->firstOrFail();

    $pedido->update(['estado' => 'entregado']);

    return response()->json(['message' => 'Pedido entregado']);
}

}
