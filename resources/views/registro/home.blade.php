<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros</title>
</head>
<body>
    <h1>CATALOGO DE REGISTRO</h1>
    <!-- Div para ajustar la forma en la que se ven los registros en toda la pantalla -->
    <div style="display:flex; flex-wrap:wrap; gap:20px;">

        @foreach($registros as $registros)
            <!-- Div para acomodar el tamaño de los registros -->
            <div style="width:200px;">
                <!-- Titulo -->
                 <h3>
                    {{$registros['volumenInfo']['title'] ?? 'Sin titulo'}}
                 </h3>
                 <!-- Nombre  -->
                <p>
                    {{ $Registros['volumenInfo']['authors'][0] ?? 'Registro desconocido'}}
                </p>

            </div>


        @endforeach

    </div>
</body>
</html>