@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="text-center mb-5">
        <i class="fa-solid fa-circle-check text-success" style="font-size: 5rem;"></i>
        <h1 class="mt-4 text-success">¡Compra Exitosa!</h1>
        <p class="text-muted fs-5">Tu compra se completó correctamente.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-success mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Detalles de tu Compra</h5>
                </div>
                <div class="card-body">
                    <p><strong>Producto:</strong> {{ $producto->nombre }}</p>
                    <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
                    <p><strong>Precio:</strong> <span class="badge bg-success">${{ number_format($producto->precio, 2) }} MXN</span></p>
                    <p class="mb-0"><strong>Estado:</strong> <span class="badge bg-success">Pagado</span></p>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="fa-solid fa-envelope"></i> Recibirás un correo de confirmación con los detalles de tu compra.
            </div>

            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('tienda.index') }}" class="btn btn-primary">
                    <i class="fa-solid fa-store"></i> Volver a la Tienda
                </a>
                <a href="{{ route('perfil.edit') }}" class="btn btn-info">
                    <i class="fa-solid fa-user"></i> Mi Perfil
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
