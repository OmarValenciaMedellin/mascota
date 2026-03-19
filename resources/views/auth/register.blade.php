<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inicio</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

    <h1>Registrar Administradores <i class="fa-solid fa-users"></i></h1>


    <form action="{{ route('register.store') }}" method="POST">
        @csrf 
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-user"></i></i></span>
            <input type="text" name="name" placeholder="Nombre" class="form-control">
        </div>
         <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-at"></i></span>
            <input type="text" name="email" placeholder="Correo" class="form-control">
        </div>
         <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-phone"></i></span>
            <input type="text" name="phone" placeholder="Telefono" class="form-control">
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-key"></i></span>
            <input type="password" name="password" placeholder="Contrasena" class="form-control">
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-key"></i></span>
            <input type="password" name="password_confirmation" placeholder="Contraseña"  vplaceholder="Confirmar contraseña" class="form-control">
        </div>
        <br>

        <div class="form-check">
             @if(Auth::check() && Auth::user()->is_admin)
                <input type="checkbox" name="is_admin" value="1">
                <label for="is_admin"> Es administrador</label>
            @endif
        </div>
        <br>

        <button type="submit" class="btn btn-primary ">Guardar</button>
    </form>

  
</body>
</html>

