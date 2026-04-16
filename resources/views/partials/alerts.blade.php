@if(session('success'))
    <div id="alert-success" class="alert alert-success alert-dismissible fade show d-flex align-items-center">
        <i class="fa-solid fa-circle-check me-2"></i>
        <strong>¡Éxito!</strong>&nbsp;{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        setTimeout(function(){
            const alerta = document.getElementById('alert-success');
            if(alerta){
                alerta.classList.remove('show');
                setTimeout(() => alerta.remove(), 500);
            }
        }, 3000);
    </script>
@endif

@if(session('error'))
    <div id="alert-error" class="alert alert-danger alert-dismissible fade show d-flex align-items-center">
        <i class="fa-solid fa-circle-xmark me-2"></i>
        <strong>¡Error!</strong>&nbsp;{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        setTimeout(function(){
            const alerta = document.getElementById('alert-error');
            if(alerta){
                alerta.classList.remove('show');
                setTimeout(() => alerta.remove(), 500);
            }
        }, 3000);
    </script>
@endif

@if(session('warning'))
    <div id="alert-warning" class="alert alert-warning alert-dismissible fade show d-flex align-items-center">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>
        <strong>¡Advertencia!</strong>&nbsp;{{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        setTimeout(function(){
            const alerta = document.getElementById('alert-warning');
            if(alerta){
                alerta.classList.remove('show');
                setTimeout(() => alerta.remove(), 500);
            }
        }, 3000);
    </script>
@endif
