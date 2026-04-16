@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Datos de Entrega</h1>
    <a href="{{ route('entrega.create') }}" class="btn btn-success">
        <i class="fa-solid fa-plus"></i> Nuevo Envío
    </a>
</div>
@include('partials.alerts')
<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Ciudad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($entregas as $entrega)
            <tr>
                <td><i class="fa-solid fa-id-badge"></i> {{ $entrega->id }}</td>
                <td>{{ $entrega->nombre }} {{ $entrega->apellido }}</td>
                <td>{{ $entrega->email }}</td>
                <td>{{ $entrega->telefono }}</td>
                <td>{{ $entrega->direccion }}</td>
                <td>{{ $entrega->ciudad }}</td>
                <td>
                    @if(auth()->user()->is_admin || auth()->user()->id === $entrega->user_id)
                        <a href="{{ route('entrega.edit', $entrega) }}" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('entrega.destroy', $entrega) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar envío?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted">No hay datos de entrega registrados</td>
            </tr>
        @endforelse
    </tbody>
</table>

<a href="{{ auth()->user()->is_admin ? route('admin-dashboard') : route('tienda.index') }}" class="btn btn-secondary mt-3">
    <i class="fa-solid fa-arrow-left"></i> Volver
</a>

@endsection
