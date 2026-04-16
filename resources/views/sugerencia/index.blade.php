@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Sugerencias</h1>
    <a href="{{ route('sugerencia.create') }}" class="btn btn-success">
        <i class="fa-solid fa-plus"></i> Nueva Sugerencia
    </a>
</div>
@include('partials.alerts')
<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Usuario</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($sugerencias as $sugerencia)
            <tr>
                <td><i class="fa-solid fa-id-badge"></i> {{ $sugerencia->id }}</td>
                <td>{{ $sugerencia->titulo }}</td>
                <td>{{ $sugerencia->user->name }}</td>
                <td>
                    @if($sugerencia->estado === 'pendiente')
                        <span class="badge bg-warning">Pendiente</span>
                    @elseif($sugerencia->estado === 'revisado')
                        <span class="badge bg-info">Revisado</span>
                    @elseif($sugerencia->estado === 'completado')
                        <span class="badge bg-success">Completado</span>
                    @else
                        <span class="badge bg-secondary">{{ $sugerencia->estado }}</span>
                    @endif
                </td>
                <td>{{ $sugerencia->created_at->format('d/m/Y') }}</td>
                <td>
                    @if(auth()->user()->is_admin || auth()->user()->id === $sugerencia->user_id)
                        <a href="{{ route('sugerencia.edit', $sugerencia) }}" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('sugerencia.destroy', $sugerencia) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar sugerencia?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No hay sugerencias registradas</td>
            </tr>
        @endforelse
    </tbody>
</table>

<a href="{{ auth()->user()->is_admin ? route('admin-dashboard') : route('tienda.index') }}" class="btn btn-secondary mt-3">
    <i class="fa-solid fa-arrow-left"></i> Volver
</a>

@endsection
