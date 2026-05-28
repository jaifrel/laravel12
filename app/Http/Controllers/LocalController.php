<?php

namespace App\Http\Controllers;

use App\Models\Local;
use App\Models\TipoLocal;
use App\Models\Categoria;
use Illuminate\Http\Request;

class LocalController extends Controller
{
    public function index()
    {
        $locales = Local::with('tipoLocal', 'categorias')->get();
        return view('locales.index', compact('locales'));
    }

    public function create()
    {
        $tiposLocales = TipoLocal::all();
        $categorias   = Categoria::all();
        return view('locales.create', compact('tiposLocales', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo_local_id'  => 'required|exists:tipos_locales,id',
            'nombre'         => 'required|string|max:255',
            'direccion'      => 'required|string|max:255',
            'telefono'       => 'required|string|max:20',
            'logo'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'estatus'        => 'boolean',
            'ruc'            => 'required|string|unique:locales,ruc',
            'banco'          => 'required|string|max:255',
            'cuenta_bancaria'=> 'required|string|max:255',
            'tipo_cuenta'    => 'required|in:ahorro,corriente',
            'categorias'     => 'nullable|array',
            'categorias.*'   => 'exists:categorias,id',
        ]);

        $data = $request->except('categorias');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('locales', 'public');
        }

        $local = Local::create($data);

        if ($request->has('categorias')) {
            $local->categorias()->sync($request->categorias);
        }

        return redirect()->route('locales.index')
            ->with('success', 'Local creado correctamente.');
    }

    public function show(Local $local)
    {
        $local->load('tipoLocal', 'categorias');
        return view('locales.show', compact('local'));
    }

    public function edit(Local $local)
    {
        $tiposLocales = TipoLocal::all();
        $categorias   = Categoria::all();
        $local->load('categorias');
        return view('locales.edit', compact('local', 'tiposLocales', 'categorias'));
    }

    public function update(Request $request, Local $local)
    {
        $request->validate([
            'tipo_local_id'  => 'required|exists:tipos_locales,id',
            'nombre'         => 'required|string|max:255',
            'direccion'      => 'required|string|max:255',
            'telefono'       => 'required|string|max:20',
            'logo'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'estatus'        => 'boolean',
            'ruc'            => 'required|string|unique:locales,ruc,' . $local->id,
            'banco'          => 'required|string|max:255',
            'cuenta_bancaria'=> 'required|string|max:255',
            'tipo_cuenta'    => 'required|in:ahorro,corriente',
            'categorias'     => 'nullable|array',
            'categorias.*'   => 'exists:categorias,id',
        ]);

        $data = $request->except('categorias');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('locales', 'public');
        }

        $local->update($data);

        $local->categorias()->sync($request->categorias ?? []);

        return redirect()->route('locales.index')
            ->with('success', 'Local actualizado correctamente.');
    }

    public function destroy(Local $local)
    {
        $local->delete();

        return redirect()->route('locales.index')
            ->with('success', 'Local eliminado correctamente.');
    }
}
