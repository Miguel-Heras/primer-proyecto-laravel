<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Ingreso</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="contenedor-formulario animacion-entrada">
        <div class="cabecera-form">
            <h1>Verificación de Usuario</h1>
            <p>Por favor, ingresa tus datos para continuar.</p>
        </div>
        <form method="POST" action="/procesar" id="miFormulario">
            @csrf
            <div class="grupo-input">
                <label for="nombre">Nombre Completo</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Ej. Juan Pérez">
            </div>
            <div class="grupo-input">
                <label for="edad">Edad</label>
                <input type="number" id="edad" name="edad" required placeholder="Ej. 25">
            </div>
            <button type="submit" id="btnEnviar">Enviar Datos</button>
        </form>
    </div>
    <script src="{{ asset('js/animaciones.js') }}"></script>
</body>
</html>