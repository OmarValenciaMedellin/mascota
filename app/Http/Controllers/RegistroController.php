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
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'correo' => 'required|email|unique:registros',
            'telefono' => 'required|string|max:20',
            'contrasena' => 'required|string|min:6',
        ]);

        Registro::create($request->all());

        return redirect()->route('registro.index')
            ->with('success', 'Registro creado correctamente');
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

    public function home()
    {
        $registros = Registro::all();
        return view('registro.home', compact('registros'));
    }

    /**
     * Mostrar vista de pago cancelado
     */
    public function pagoCancelado()
    {
        return view('registro.pago-cancelado');
    }

    /**
     * Mostrar vista de pago exitoso
     */
    public function pagoExitoso()
    {
        return view('registro.pago-exitoso');
    }
}
