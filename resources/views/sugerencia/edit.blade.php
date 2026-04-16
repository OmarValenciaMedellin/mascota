@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Editar Sugerencia</h1>
</div>
@include('partials.alerts')
<div class="card">
    <div class="card-body">
        <form action="{{ route('sugerencia.update', $sugerencia) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                <input type="text" id="titulo" name="titulo" class="form-control @error('titulo') is-invalid @enderror" 
                       value="{{ old('titulo', $sugerencia->titulo) }}" required>
                @error('titulo')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción <span class="text-danger">*</span></label>
                <textarea id="descripcion" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" 
                          rows="6" required>{{ old('descripcion', $sugerencia->descripcion) }}</textarea>
                @error('descripcion')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            
            @if(auth()->user()->is_admin)
                <div class="mb-3">
                    <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                    <select id="estado" name="estado" class="form-control @error('estado') is-invalid @enderror" required>
                        <option value="pendiente" {{ old('estado', $sugerencia->estado) === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="revisado" {{ old('estado', $sugerencia->estado) === 'revisado' ? 'selected' : '' }}>Revisado</option>
                        <option value="completado" {{ old('estado', $sugerencia->estado) === 'completado' ? 'selected' : '' }}>Completado</option>
                    </select>
                    @error('estado')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            @endif
            
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Actualizar
                </button>
                <a href="{{ route('sugerencia.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
