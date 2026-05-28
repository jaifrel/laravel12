<?php

namespace App\Http\Controllers;

use App\Models\TipoLocal;
use Illuminate\Http\Request;

class TipoLocalController extends Controller
{
    public function index()
    {
        $tiposLocales = TipoLocal::all();
        return view('tipos-locales.index', compact('tiposLocales'));
    }

    public function create()
    {
        return view('tipos-locales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        TipoLocal::create($request->all());

        return redirect()->route('tipos-locales.index')
            ->with('success', 'Tipo de local creado correctamente.');
    }

    public function show(TipoLocal $tipoLocal)
    {
        return view('tipos-locales.show', compact('tipoLocal'));
    }

    public function edit(TipoLocal $tipoLocal)
    {
        return view('tipos-locales.edit', compact('tipoLocal'));
    }

    public function update(Request $request, TipoLocal $tipoLocal)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $tipoLocal->update($request->all());

        return redirect()->route('tipos-locales.index')
            ->with('success', 'Tipo de local actualizado correctamente.');
    }

    public function destroy(TipoLocal $tipoLocal)
    {
        $tipoLocal->delete();

        return redirect()->route('tipos-locales.index')
            ->with('success', 'Tipo de local eliminado correctamente.');
    }
}
