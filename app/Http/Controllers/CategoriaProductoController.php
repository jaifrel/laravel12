<?php

namespace App\Http\Controllers;

use App\Models\CategoriaProducto;
use Illuminate\Http\Request;

class CategoriaProductoController extends Controller
{
    public function index()
    {
        $categorias = CategoriaProducto::all();
        return view('categorias-productos.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias-productos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        CategoriaProducto::create($request->all());

        return redirect()->route('categorias-productos.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    public function show(CategoriaProducto $categoriaProducto)
    {
        return view('categorias-productos.show', compact('categoriaProducto'));
    }

    public function edit(CategoriaProducto $categoriaProducto)
    {
        return view('categorias-productos.edit', compact('categoriaProducto'));
    }

    public function update(Request $request, CategoriaProducto $categoriaProducto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $categoriaProducto->update($request->all());

        return redirect()->route('categorias-productos.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(CategoriaProducto $categoriaProducto)
    {
        $categoriaProducto->delete();

        return redirect()->route('categorias-productos.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}
