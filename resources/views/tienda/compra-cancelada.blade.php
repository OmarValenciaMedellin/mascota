@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="text-center mb-5">
        <i class="fa-solid fa-circle-xmark text-danger" style="font-size: 5rem;"></i>
        <h1 class="mt-4 text-danger">Compra Cancelada</h1>
        <p class="text-muted fs-5">Tu transacción fue cancelada. No se realizó ningún cargo.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-danger mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Producto Cancelado</h5>
                </div>
                <div class="card-body">
                    <p><strong>Producto:</strong> {{ $producto->nombre }}</p>
                    <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
                    <p><strong>Precio:</strong> <span class="badge bg-danger">${{ number_format($producto->precio, 2) }} MXN</span></p>
                    <p class="mb-0"><strong>Estado:</strong> <span class="badge bg-warning">Cancelado</span></p>
                </div>
            </div>

            <div class="alert alert-warning">
                <i class="fa-solid fa-triangle-exclamation"></i> Si cancelaste accidentalmente, puedes reintentar la compra.
            </div>

            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('tienda.index') }}" class="btn btn-primary">
                    <i class="fa-solid fa-store"></i> Volver a la Tienda
                </a>
                <form action="{{ route('tienda.comprar', $producto) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fa-solid fa-credit-card"></i> Reintentar Compra
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
