@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Editar Dato de Entrega</h1>
</div>
@include('partials.alerts')
<div class="card">
    <div class="card-body">
        <form action="{{ route('entrega.update', $entrega) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                           value="{{ old('nombre', $entrega->nombre) }}" required>
                    @error('nombre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                    <input type="text" id="apellido" name="apellido" class="form-control @error('apellido') is-invalid @enderror" 
                           value="{{ old('apellido', $entrega->apellido) }}" required>
                    @error('apellido')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', $entrega->email) }}" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="telefono" class="form-label">Teléfono <span class="text-danger">*</span></label>
                    <input type="tel" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" 
                           value="{{ old('telefono', $entrega->telefono) }}" required>
                    @error('telefono')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="direccion" class="form-label">Dirección <span class="text-danger">*</span></label>
                <input type="text" id="direccion" name="direccion" class="form-control @error('direccion') is-invalid @enderror" 
                       value="{{ old('direccion', $entrega->direccion) }}" required>
                @error('direccion')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="ciudad" class="form-label">Ciudad <span class="text-danger">*</span></label>
                    <input type="text" id="ciudad" name="ciudad" class="form-control @error('ciudad') is-invalid @enderror" 
                           value="{{ old('ciudad', $entrega->ciudad) }}" required>
                    @error('ciudad')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label for="codigo_postal" class="form-label">Código Postal <span class="text-danger">*</span></label>
                    <input type="text" id="codigo_postal" name="codigo_postal" class="form-control @error('codigo_postal') is-invalid @enderror" 
                           value="{{ old('codigo_postal', $entrega->codigo_postal) }}" required>
                    @error('codigo_postal')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label for="pais" class="form-label">País <span class="text-danger">*</span></label>
                    <input type="text" id="pais" name="pais" class="form-control @error('pais') is-invalid @enderror" 
                           value="{{ old('pais', $entrega->pais) }}" required>
                    @error('pais')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Actualizar
                </button>
                <a href="{{ route('entrega.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
