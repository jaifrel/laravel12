<?php

namespace App\Http\Controllers;

use App\Models\OpcionProducto;
use App\Models\VarianteOpcion;
use Illuminate\Http\Request;

class OpcionProductoController extends Controller
{
    public function index()
    {
        $opciones = OpcionProducto::with('variantes')->get();
        return view('opciones-productos.index', compact('opciones'));
    }

    public function create()
    {
        return view('opciones-productos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'          => 'required|string|max:255',
            'obligatorio'     => 'boolean',
            'multiple'        => 'boolean',
            'variantes'       => 'nullable|array',
            'variantes.*.nombre'            => 'required|string|max:255',
            'variantes.*.precio_adicional'  => 'required|numeric|min:0',
        ]);

        $opcion = OpcionProducto::create([
            'nombre'      => $request->nombre,
            'obligatorio' => $request->boolean('obligatorio'),
            'multiple'    => $request->boolean('multiple'),
        ]);

        if ($request->has('variantes')) {
            foreach ($request->variantes as $variante) {
                if (!empty($variante['nombre'])) {
                    $opcion->variantes()->create($variante);
                }
            }
        }

        return redirect()->route('opciones-productos.index')
            ->with('success', 'Opción creada correctamente.');
    }

    public function show(OpcionProducto $opcionProducto)
    {
        $opcionProducto->load('variantes');
        return view('opciones-productos.show', compact('opcionProducto'));
    }

    public function edit(OpcionProducto $opcionProducto)
    {
        $opcionProducto->load('variantes');
        return view('opciones-productos.edit', compact('opcionProducto'));
    }

    public function update(Request $request, OpcionProducto $opcionProducto)
    {
        $request->validate([
            'nombre'          => 'required|string|max:255',
            'obligatorio'     => 'boolean',
            'multiple'        => 'boolean',
            'variantes'       => 'nullable|array',
            'variantes.*.nombre'            => 'required|string|max:255',
            'variantes.*.precio_adicional'  => 'required|numeric|min:0',
        ]);

        $opcionProducto->update([
            'nombre'      => $request->nombre,
            'obligatorio' => $request->boolean('obligatorio'),
            'multiple'    => $request->boolean('multiple'),
        ]);

        // Eliminar variantes anteriores y crear las nuevas
        $opcionProducto->variantes()->delete();

        if ($request->has('variantes')) {
            foreach ($request->variantes as $variante) {
                if (!empty($variante['nombre'])) {
                    $opcionProducto->variantes()->create($variante);
                }
            }
        }

        return redirect()->route('opciones-productos.index')
            ->with('success', 'Opción actualizada correctamente.');
    }

    public function destroy(OpcionProducto $opcionProducto)
    {
        $opcionProducto->delete();

        return redirect()->route('opciones-productos.index')
            ->with('success', 'Opción eliminada correctamente.');
    }
}
