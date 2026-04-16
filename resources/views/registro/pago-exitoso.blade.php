@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <!-- Titulo con icono -->
    <div class="text-center mb-5">
        <i class="fa-solid fa-circle-check text-success" style="font-size: 5rem;"></i>
        <h1 class="mt-4 text-success">¡Pago Exitoso!</h1>
        <p class="text-muted fs-5">Tu transacción se completó correctamente.</p>
    </div>

    <!-- Mensaje -->
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h5 class="card-title mb-3">Transacción Completada</h5>
                    <p class="card-text">
                        Tu pago ha sido procesado exitosamente. Recibirás una confirmación 
                        en tu correo electrónico en los próximos minutos.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="d-flex justify-content-center gap-3 mt-5">
        <a href="{{ route('registro.index') }}" class="btn btn-primary">
            <i class="fa-solid fa-home"></i> Volver al Home
        </a>
        <a href="{{ route('pagar') }}" class="btn btn-secondary">
            <i class="fa-solid fa-credit-card"></i> Realizar Otro Pago
        </a>
    </div>

    <!-- Información adicional -->
    <div class="row justify-content-center mt-5">
        <div class="col-lg-6">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fa-solid fa-receipt text-success"></i> Detalles del Pago
                    </h6>
                    <p class="card-text small mb-0">
                        Monto: <strong>$50.00 MXN</strong><br>
                        Concepto: <strong>Pago de prueba mascota</strong><br>
                        Revisa tu correo para más detalles de la transacción.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
