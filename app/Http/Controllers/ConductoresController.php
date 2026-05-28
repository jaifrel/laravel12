<?php

namespace App\Http\Controllers;

use App\Models\Conductor;
use App\Http\Requests\StoreConductorRequest;
use App\Http\Requests\UpdateConductorRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConductorController extends Controller
{
    public function index(): View
    {
        $conductores = Conductor::latest()->paginate(15);

        return view('conductores.index', compact('conductores'));
    }

    public function create(): View
    {
        return view('conductores.create');
    }

    public function store(StoreConductorRequest $request): RedirectResponse
    {
        Conductor::create($request->validated());

        return redirect()
            ->route('conductores.index')
            ->with('success', 'Conductor registrado correctamente.');
    }

    public function show(Conductor $conductor): View
    {
        return view('conductores.show', compact('conductor'));
    }

    public function edit(Conductor $conductor): View
    {
        return view('conductores.edit', compact('conductor'));
    }

    public function update(UpdateConductorRequest $request, Conductor $conductor): RedirectResponse
    {
        $conductor->update($request->validated());

        return redirect()
            ->route('conductores.index')
            ->with('success', 'Conductor actualizado correctamente.');
    }

    public function destroy(Conductor $conductor): RedirectResponse
    {
        $conductor->delete();

        return redirect()
            ->route('conductores.index')
            ->with('success', 'Conductor eliminado correctamente.');
    }
}
