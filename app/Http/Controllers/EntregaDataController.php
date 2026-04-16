<?php

namespace App\Http\Controllers;

use App\Models\EntregaData;
use Illuminate\Http\Request;

class EntregaDataController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->is_admin) {
            $entregas = EntregaData::all();
        } else {
            $entregas = EntregaData::where('user_id', $user->id)->get();
        }
        
        return view('entrega.index', compact('entregas'));
    }

    public function create()
    {
        return view('entrega.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email',
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
            'codigo_postal' => 'required|string|max:10',
            'pais' => 'required|string|max:255',
        ]);

        $validated['user_id'] = auth()->id();

        EntregaData::create($validated);

        return redirect()->route('entrega.index')
            ->with('success', 'Información de entrega registrada correctamente');
    }

    public function edit(EntregaData $entrega)
    {
        $this->authorize('update', $entrega);
        return view('entrega.edit', compact('entrega'));
    }

    public function update(Request $request, EntregaData $entrega)
    {
        $this->authorize('update', $entrega);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email',
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
            'codigo_postal' => 'required|string|max:10',
            'pais' => 'required|string|max:255',
        ]);

        $entrega->update($validated);

        return redirect()->route('entrega.index')
            ->with('success', 'Información de entrega actualizada correctamente');
    }

    public function destroy(EntregaData $entrega)
    {
        $this->authorize('delete', $entrega);
        $entrega->delete();

        return redirect()->route('entrega.index')
            ->with('success', 'Información de entrega eliminada correctamente');
    }
}
