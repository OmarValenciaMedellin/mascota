<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registro;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash; 
class RegistroController extends Controller
{
    /**
     * Consultar 
     */
    public function index()
    {
        // Obtener datos desde la tabla den la BD
        $registro = Registro::all();

        // Enviar los datos a la vista "Index"
        return view('registro.index', compact('registro'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('registro.create');
    }

    /**
     * Guardar en la base de datos
     */
    public function store(Request $request)
    {
        registro::create([

            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
            'contrasena' => $request->contrasena


        ]);

        return redirect()->route('registro.create');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * VISTA DE LA ACTUALIZACION
     */
    public function edit(Registro $registro)
    {
        // MANDAR LA LISTA JUNTO A LA INFORMACION DEL REGISTRO
        return view('Registro.edit', compact('registro'));
    }

    /**
     * ACTUALIZAR REGISTRO
     */
    public function update(Request $request, Registro $registro)
    {
        // VALIDACION SIMPLE PARA OBLIGAR A LLENAR EL FORMULARIO
        $request -> validate([

        'nombre' => 'required',
        'apellido' => 'required',
        'correo' => 'required',
        'telefono' => 'required',
        'contrasena' => 'required',
        ]);

        // Enviar todos los datos para actualizar
        $registro->update($request->all());

        //RIDERRECIONAR AL USUARIO A LOS REGISTROS
        return redirect()->route('registro.index')
        ->with('succes', 'Registro Actualizado');

    }

    /**
     * Eliminar
     */
    public function destroy(Registro $registro)
    {
        //FUNCION PARA ELIMINAR EL REGISTRO
        $registro -> delete();

        return redirect()->route('registro.index')
        ->with('success', 'registro eliminado correctamente');

    }

    // Obtener registros mediante API
    public function home(){
        //Manejar la respueste del API
        $response = Htpp::get('',[
            'q' => 'subject:fiction',
            'maxResults' => 12,
            'key' => config('services.google_books.key')
        ]);

        // Usar operadores ternarios para verificar si el regsitro tiene informacion 
        $mascota = $response->json()['items'] ?? [];

        return view('registro.home', compact($registro));
    }
}
