<?php

namespace App\Http\Controllers\Api;

use App\Models\Registro;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RegistroApiController extends Controller
{
    public function index()
    {
        return response()->json(Registro::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'correo' => 'required|email|unique:registros',
            'telefono' => 'required|string|max:20',
            'contrasena' => 'required|string|min:6',
        ]);

        $registro = Registro::create($validated);
        return response()->json($registro, 201);
    }

    public function show(Registro $registro)
    {
        return response()->json($registro, 200);
    }

    public function update(Request $request, Registro $registro)
    {
        $validated = $request->validate([
            'nombre' => 'string|max:255',
            'apellido' => 'string|max:255',
            'correo' => 'email|unique:registros,correo,' . $registro->id,
            'telefono' => 'string|max:20',
            'contrasena' => 'string|min:6',
        ]);

        $registro->update($validated);
        return response()->json($registro, 200);
    }

    public function destroy(Registro $registro)
    {
        $registro->delete();
        return response()->json(['message' => 'Registro eliminado'], 200);
    }
}
