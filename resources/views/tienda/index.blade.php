@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-5">
    <h1><i class="fa-solid fa-store"></i> Tienda de Mascotas</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('perfil.edit') }}" class="btn btn-info">
            <i class="fa-solid fa-user"></i> Mi Perfil
        </a>
        <a href="{{ route('entrega.index') }}" class="btn btn-warning">
            <i class="fa-solid fa-truck"></i> Mis Entregas
        </a>
        <a href="{{ route('sugerencia.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-lightbulb"></i> Sugerencias
        </a>
        <form action="{{ route('cerrar') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-sign-out-alt"></i> Cerrar Sesión
            </button>
        </form>
    </div>
</div>

@include('partials.alerts')

<div class="row g-4">
    @forelse($productos as $producto)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $producto->nombre }}</h5>
                    <p class="card-text text-muted">{{ $producto->descripcion }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <span class="badge bg-success">${{ number_format($producto->precio, 2) }} MXN</span>
                            <br>
                            <small class="text-muted">Stock: {{ $producto->stock }} disponibles</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <form action="{{ route('tienda.comprar', $producto) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa-solid fa-credit-card"></i> Comprar con Stripe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fa-solid fa-info-circle"></i> No hay productos disponibles en este momento
            </div>
        </div>
    @endforelse
</div>

@endsection
