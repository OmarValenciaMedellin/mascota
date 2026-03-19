@if(session('success'))

    <div id="alert" class="alert alert-success alert-dismissible d-flex align-center fade show">
        <i class="fa-solid fa-circle-check"></i>
        <strong class="mx-2"> !Exito¡ </strong> {{ session('success' )}}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

    </div>

    <script>
        setTimeout(function(){
            // DECLARAR PARA TENER EL ELEMENTO DE PRUEBA
            let alerta = document.getElementById('alert');

            //VALIDAR SI LA ALERTA EXISTE
            if(alerta){
                //Quitar la clase show del listado de clases del elemento
                alerta.classList.remove('show');
                //Agregar animasion
                alerta.classList.add('fade');
                // Eliminar el elemento del documento (DOM)
                setTimeout(() => alerta.remove(), 500);
            }
        }, 3000) 
    </script>

@endif 

@if(session('succes'))

    <div id="alert" class="alert alert-success alert-dismissible d-flex align-center fade show">
        <i class="fa-solid fa-circle-check"></i>
        <strong class="mx-2"> ¡Acutalizacion Exitoso¡ </strong> {{ session('success' )}}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

    </div>

    <script>
        setTimeout(function(){
            // DECLARAR PARA TENER EL ELEMENTO DE PRUEBA
            let alerta = document.getElementById('alert');

            //VALIDAR SI LA ALERTA EXISTE
            if(alerta){
                //Quitar la clase show del listado de clases del elemento
                alerta.classList.remove('show');
                //Agregar animasion
                alerta.classList.add('fade');
                // Eliminar el elemento del documento (DOM)
                setTimeout(() => alerta.remove(), 500);
            }
        }, 3000) 
    </script>

@endif 