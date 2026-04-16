<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Usuario</title>
</head>
<body>

    @extends('layouts.app')

    @section('content')

    <h1>Registrar Usuario</h1>

     @include('partials.alerts')

     

    <form action="{{ route('registro.store') }}" method="POST">

        @csrf  

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-user"></i></i></span>
            <input type="text" name="nombre" placeholder="Nombre" class="form-control">
        </div>
         <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-user"></i></span>
            <input type="text" name="apellido" placeholder="Apellido" class="form-control">
        </div>
         <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-at"></i></span>
            <input type="text" name="correo" placeholder="Correo" class="form-control">
        </div>
         <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-phone"></i></span>
            <input type="text" name="telefono" placeholder="Telefono" class="form-control">
        </div>
         <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-key"></i></span>
            <input type="text" name="contrasena" placeholder="Contrasena" class="form-control">
        </div>

        <button type="submit" class="btn btn-info"><i class="fa-solid fa-floppy-disk"></i>Registrar</button>

    </form>

    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('registro.index') }}">
            <button class="btn btn-danger"><i class="fa-solid fa-arrow-left"></i>Volver</button>
        </a>
    </div>


    @endsection
</body>
</html>