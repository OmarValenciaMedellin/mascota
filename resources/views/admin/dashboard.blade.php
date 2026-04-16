@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-5">
    <h1>Panel de Administración</h1>
    <form action="{{ route('cerrar') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-danger">
            <i class="fa-solid fa-sign-out-alt"></i> Cerrar Sesión
        </button>
    </form>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fa-solid fa-users fs-1 text-primary mb-3"></i>
                    <h5 class="card-title">Gestionar Usuarios</h5>
                    <p class="card-text text-muted">Ver, crear, editar y eliminar usuarios del sistema</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('registro.index') }}" class="text-decoration-none">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fa-solid fa-list fs-1 text-success mb-3"></i>
                    <h5 class="card-title">Ver Registros</h5>
                    <p class="card-text text-muted">Administrar los registros del sistema</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('home') }}" class="text-decoration-none">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fa-solid fa-home fs-1 text-info mb-3"></i>
                    <h5 class="card-title">Catálogo</h5>
                    <p class="card-text text-muted">Ver catálogo de registros disponibles</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('entrega.index') }}" class="text-decoration-none">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fa-solid fa-truck fs-1 text-warning mb-3"></i>
                    <h5 class="card-title">Datos de Entrega</h5>
                    <p class="card-text text-muted">Gestionar todos los datos de entrega</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('sugerencia.index') }}" class="text-decoration-none">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fa-solid fa-lightbulb fs-1 text-danger mb-3"></i>
                    <h5 class="card-title">Sugerencias</h5>
                    <p class="card-text text-muted">Revisar sugerencias de usuarios</p>
                </div>
            </div>
        </a>
    </div>
</div>

@endsection
