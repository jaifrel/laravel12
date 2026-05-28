<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Local;
use App\Models\CategoriaProducto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('local', 'categorias')->get();
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $locales    = Local::all();
        $categorias = CategoriaProducto::all();
        return view('productos.create', compact('locales', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'local_id'    => 'required|exists:locales,id',
            'nombre'      => 'required|string|max:255',
            'precio'      => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'imagen'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'estatus'     => 'boolean',
            'categorias'  => 'nullable|array',
            'categorias.*'=> 'exists:categorias_productos,id',
        ]);

        $data = $request->except('categorias');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto = Producto::create($data);

        if ($request->has('categorias')) {
            $producto->categorias()->sync($request->categorias);
        }

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function show(Producto $producto)
    {
        $producto->load('local', 'categorias');
        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $locales    = Local::all();
        $categorias = CategoriaProducto::all();
        $producto->load('categorias');
        return view('productos.edit', compact('producto', 'locales', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'local_id'    => 'required|exists:locales,id',
            'nombre'      => 'required|string|max:255',
            'precio'      => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'imagen'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'estatus'     => 'boolean',
            'categorias'  => 'nullable|array',
            'categorias.*'=> 'exists:categorias_productos,id',
        ]);

        $data = $request->except('categorias');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        $producto->categorias()->sync($request->categorias ?? []);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
