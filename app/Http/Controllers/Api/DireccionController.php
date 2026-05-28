<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Direccion;
use Illuminate\Http\Request;

class DireccionController extends Controller
{
    public function index(Request $request)
    {
        $direcciones = Direccion::where('cliente_id', $request->user()->id)->get();
        return response()->json($direcciones);
    }

    public function store(Request $request)
    {
        $request->validate([
            'direccion' => 'required|string|max:255',
        ]);

        $direccion = Direccion::create([
            'cliente_id' => $request->user()->id,
            'direccion'  => $request->direccion,
        ]);

        return response()->json($direccion, 201);
    }
}
