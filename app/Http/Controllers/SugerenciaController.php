<?php

namespace App\Http\Controllers;

use App\Models\Sugerencia;
use Illuminate\Http\Request;

class SugerenciaController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->is_admin) {
            $sugerencias = Sugerencia::all();
        } else {
            $sugerencias = Sugerencia::where('user_id', $user->id)->get();
        }
        
        return view('sugerencia.index', compact('sugerencias'));
    }

    public function create()
    {
        return view('sugerencia.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|min:10',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['estado'] = 'pendiente';

        Sugerencia::create($validated);

        return redirect()->route('sugerencia.index')
            ->with('success', 'Sugerencia enviada correctamente');
    }

    public function edit(Sugerencia $sugerencia)
    {
        $this->authorize('update', $sugerencia);
        return view('sugerencia.edit', compact('sugerencia'));
    }

    public function update(Request $request, Sugerencia $sugerencia)
    {
        $this->authorize('update', $sugerencia);

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|min:10',
        ]);

        if (auth()->user()->is_admin) {
            $validated['estado'] = $request->input('estado', $sugerencia->estado);
        }

        $sugerencia->update($validated);

        return redirect()->route('sugerencia.index')
            ->with('success', 'Sugerencia actualizada correctamente');
    }

    public function destroy(Sugerencia $sugerencia)
    {
        $this->authorize('delete', $sugerencia);
        $sugerencia->delete();

        return redirect()->route('sugerencia.index')
            ->with('success', 'Sugerencia eliminada correctamente');
    }
}
