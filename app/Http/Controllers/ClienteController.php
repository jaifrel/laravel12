<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'        => 'required|string|max:255',
            'correo'        => 'required|email|unique:clientes,correo',
            'telefono'      => 'required|string|max:20',
            'observaciones' => 'nullable|string',
            'direcciones'   => 'nullable|array',
            'direcciones.*' => 'required|string|max:255',
        ]);

        $cliente = Cliente::create($request->except('direcciones'));

        if ($request->has('direcciones')) {
            foreach ($request->direcciones as $direccion) {
                if (!empty($direccion)) {
                    $cliente->direcciones()->create(['direccion' => $direccion]);
                }
            }
        }

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        $cliente->load('direcciones');
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        $cliente->load('direcciones');
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre'        => 'required|string|max:255',
            'correo'        => 'required|email|unique:clientes,correo,' . $cliente->id,
            'telefono'      => 'required|string|max:20',
            'observaciones' => 'nullable|string',
            'direcciones'   => 'nullable|array',
            'direcciones.*' => 'required|string|max:255',
        ]);

        $cliente->update($request->except('direcciones'));

        // Eliminar direcciones anteriores y crear las nuevas
        $cliente->direcciones()->delete();

        if ($request->has('direcciones')) {
            foreach ($request->direcciones as $direccion) {
                if (!empty($direccion)) {
                    $cliente->direcciones()->create(['direccion' => $direccion]);
                }
            }
        }

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}
