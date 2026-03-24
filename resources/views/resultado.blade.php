<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Verificación</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="contenedor-formulario animacion-entrada" style="text-align: center;">
        <div class="cabecera-form">
            <h1>Verificación Completada</h1>
        </div>
        <p class="resultado-texto" style="font-size: 20px; margin-bottom: 30px;">
            >_ {{ $mensaje }}
        </p>
        <a href="/" class="btn-volver">Volver al inicio</a>
    </div>
</body>
</html>