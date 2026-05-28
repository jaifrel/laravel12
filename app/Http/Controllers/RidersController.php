<?php

namespace App\Http\Controllers;

use App\Models\Riders;

use Illuminate\Http\Request;
use App\Http\Requests\StoreRiderRequest;
use App\Http\Requests\UpdateRiderRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RidersController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Riders::query();

        // Búsqueda general
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('primer_nombre', 'like', "%$search%")
                    ->orWhere('segundo_nombre', 'like', "%$search%")
                    ->orWhere('primer_apellido', 'like', "%$search%")
                    ->orWhere('segundo_apellido', 'like', "%$search%")
                    ->orWhere('documento_identidad', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('id', 'like', "%$search%");
            });
        }

        // Filtro estado
        if ($request->filled('estado')) {
            $query->where('activo', $request->estado);
        }

        // Filtro tipo vehículo
        if ($request->filled('tipo_vehiculo')) {
            $query->where('tipo_vehiculo', $request->tipo_vehiculo);
        }

        $riders = $query->latest()->paginate()->withQueryString();
        $count_riders = $riders->total();

        return view('riders.riders', [
            'count_riders' => $count_riders,
            'riders' => $riders,
        ]);
    }
    /*
    public function store(Request $request)
    {
        Riders::create($request->validate());
        return redirect()->route('riders')->with('success', 'Conductor registrado correctamente.');

    }*/

    public function store(StoreRiderRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('conductores', 'public');
        }

        Riders::create($data);

        return redirect()
            ->route('riders')
            ->with('success', 'Conductor registrado correctamente.');
    }

    public function create()
    {
        /*
        $categoria = Riders::create([
            'primer_nombre' => $request->name,

        ]);*/
        return view('riders.createRider');
    }

    public function show(Riders $rider): View
    {
        return view('riders.show', compact('rider'));
    }

    public function edit(Riders $rider): View
    {
        return view('riders.edit', compact('rider'));
    }

    public function update(UpdateRiderRequest $request, Riders $rider): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($rider->foto) {
                Storage::disk('public')->delete($rider->foto);
            }
            $data['foto'] = $request->file('foto')->store('riders', 'public');
        }

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $rider->update($data);

        return redirect()
            ->route('riders.index')
            ->with('success', 'Conductor actualizado correctamente.');
    }

    public function destroy(Riders $rider): RedirectResponse
    {
        if ($rider->foto) {
            Storage::disk('public')->delete($rider->foto);
        }

        $rider->delete();

        return redirect()
            ->route('riders.index')
            ->with('success', 'Rider eliminado correctamente.');
    }
}
