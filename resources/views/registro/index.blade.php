<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta</title>
</head>
<body>

    @extends('layouts.app')

    @section('content')
    
    <h1>Usuarios Registrados</h1>

    <div class="d-flex justify-content-end mb-2">

        <a href=" {{ route('register.store')}} ">
            <button class="btn btn-success me-3">Nuevo Tipo de Usuario<i class="fa-solid fa-plus"></i></button>
        </a>

        <a href=" {{ route('registro.create')}} ">
            <button class="btn btn-success me-3">Nuevo Usuario<i class="fa-solid fa-plus"></i></button>
        </a>
        <a href="{{ route('pagar') }}">
            <button class="btn btn-primary me-3"><i class="fa-solid fa-credit-card"></i> Pagar con Stripe</button>
        </a>
        <form action="{{ route('cerrar') }}" method="POST">
            @csrf 
            <button class="btn btn-danger me-3"> <i class="fa-solid fa-xmark"></i> Cerrar Sesion </button>
        </form>
        @if(auth()->user()->is_admin)
            <a href="{{ route('admin-dashboard') }}" class="btn btn-secondary mb-3">
                Admin
            </a>
        @endif
    </div>

    @include('partials.alerts')

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <br><br>
               <th>ID</th>
               <th>Nombre</th>
               <th>Apellido</th>
               <th>Correo</th>
               <th>telefono</th>
               <th>Contraseña</th>
               <th>Acciones</th> 
            </tr>
        </thead>
        <tbody>
            <!-- Usar blade para recorrer los registros -->
            @foreach ($registro as $registro)

                <tr>
                     <!-- variable->campoBD -->
                    <td> <i class="fa-solid fa-id-badge"></i> {{ $registro->id }} </td>
                    <td> {{ $registro->nombre }}</td>
                    <td> {{ $registro->apellido}}</td>
                    <td> {{ $registro->correo}}</td>
                    <td> {{ $registro->telefono}}</td>
                    <td> {{ $registro->contrasena}}</td>
                    <td>

                         <a href="{{ route('registro.edit', $registro)}}">
                            <button class="btn btn-warning">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            </a>

                        <form action="{{ route('registro.destroy', $registro) }}" method="POST" class="d-inline">

                            
                            @csrf
                            @method('DELETE')

                            <button 
                            class="btn btn-danger"
                            onclick="return confirm('¿Eliminar el registro?')">
                            <i class="fa-sharp fa-solid fa-trash"></i>
                            </button>

                        </form>
                    </td>
                </tr>

            @endforeach
        </tbody>

    </table>

    @endsection

</body>
</html>