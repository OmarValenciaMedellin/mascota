<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesion</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

    <h1><center><i class="fa-solid fa-dog"></i></center></h1>
    <br>
    <h1>Inicio de Sesion</h1>
    <br>

      @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    
    <form action="{{ route('acceso.store') }}" method="POST">
        @csrf 

       <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-at"></i></span>
            <input type="email" name="email" placeholder="Correo" class="form-control" required>
        </div>
        <br>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-key"></i></span>
            <input type="password" name="password" placeholder="Contraseña" class="form-control" required>
        </div>
        <br>

        <button type="submit" class="btn btn-primary">Enviar</button>

    </form>

    @endsection
</body>
</html>

