@extends('layouts.app')

@section('content')

<h1>Catálogo de Registros</h1>

@include('partials.alerts')

<div class="row g-4 mt-2">
    @forelse($registros as $item)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $item->nombre }} {{ $item->apellido }}</h5>
                    <p class="card-text">
                        <strong>Email:</strong> {{ $item->correo }}<br>
                        <strong>Teléfono:</strong> {{ $item->telefono }}
                    </p>
                </div>
                <div class="card-footer bg-white">
                    <small class="text-muted">ID: {{ $item->id }}</small>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fa-solid fa-info-circle"></i> No hay registros disponibles
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    <a href="{{ route('registro.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

@endsection
