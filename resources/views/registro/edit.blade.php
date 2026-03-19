<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

    <h1>Editar Usuario: {{ $registro->nombre }}<i class="fa-duotone fa-solid fa-user"></i></h1>

    <form action="{{route('registro.update', $registro)}}" method="POST">

        <!-- Indicar el uso del metodo de actualizacion (PUT) -->
        @csrf
        @method('PUT')

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-user"></i></i></span>
            <input type="text" name="nombre" value="{{ $registro->nombre}}" placeholder="" class="form-control">
        </div>
        <br>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-user"></i></span>
            <input type="text" name="apellido" value="{{ $registro->apellido}}" placeholder="" class="form-control">
        </div>
        <br>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-at"></i></span>
            <input type="text" name="correo" value="{{ $registro->correo}}" placeholder="" class="form-control">
        </div>
        <br>
        <div class="input-group mb-3">
             <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-phone"></i></span>
            <input type="text" name="telefono" value="{{ $registro->telefono}}" placeholder="" class="form-control">
        </div>
        <br>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-key"></i></span>
            <input type="text" name="contrasena" value="{{ $registro->contrasena}}" placeholder="" class="form-control">
        </div>
        <br>
        

        <button type="submit" class="btn btn-success"><i class="fa-solid fa-pen-to-square"></i>Guardar</button>
        

    </form>

    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('registro.index') }}">
            <button class="btn btn-danger"><i class="fa-solid fa-xmark"></i>Volver</button>
        </a>
    </div>

    
    @endsection

</body>
</html>