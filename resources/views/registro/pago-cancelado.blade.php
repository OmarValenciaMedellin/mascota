@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <!-- Titulo con icono -->
    <div class="text-center mb-5">
        <i class="fa-solid fa-circle-xmark text-danger" style="font-size: 5rem;"></i>
        <h1 class="mt-4 text-danger">Pago Cancelado</h1>
        <p class="text-muted fs-5">Tu transacción fue cancelada. No se realizó ningún cargo.</p>
    </div>

    <!-- Mensaje -->
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-danger">
                <div class="card-body text-center">
                    <h5 class="card-title mb-3">¿Qué sucedió?</h5>
                    <p class="card-text">
                        Cancelaste el proceso de pago. Si fue un error o deseas intentar nuevamente, 
                        puedes regresar y volver a intentarlo.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="d-flex justify-content-center gap-3 mt-5">
        <a href="{{ route('registro.index') }}" class="btn btn-primary">
            <i class="fa-solid fa-arrow-left"></i> Volver a Registros
        </a>
        <a href="{{ route('pagar') }}" class="btn btn-success">
            <i class="fa-solid fa-credit-card"></i> Intentar Nuevamente
        </a>
    </div>

    <!-- Información adicional -->
    <div class="row justify-content-center mt-5">
        <div class="col-lg-6">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fa-solid fa-circle-info text-info"></i> Nota
                    </h6>
                    <p class="card-text small mb-0">
                        Si tienes problemas para completar el pago o si fue cancelado accidentalmente, 
                        puedes contactar con soporte.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
