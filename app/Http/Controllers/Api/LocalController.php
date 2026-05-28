<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Local;

class LocalController extends Controller
{
    public function index()
    {
        $locales = Local::with('tipoLocal', 'categorias')
            ->where('estatus', true)
            ->get();

        return response()->json($locales);
    }

    public function show(Local $local)
    {
        $local->load('tipoLocal', 'categorias');

        return response()->json($local);
    }
}
