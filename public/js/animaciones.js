document.addEventListener('DOMContentLoaded', function() {
    const formulario = document.getElementById('miFormulario');
    const boton = document.getElementById('btnEnviar');

    formulario.addEventListener('submit', function() {
        // Animación de estado de carga en el botón
        boton.innerHTML = 'Procesando...';
        boton.style.opacity = '0.8';
        boton.style.cursor = 'wait';
        
        // Deshabilitar el botón para evitar múltiples envíos accidentales
        boton.disabled = true;
    });

    // Pequeña animación: resaltar el contenedor al enfocar un input
    const inputs = document.querySelectorAll('input');
    const contenedor = document.querySelector('.contenedor-formulario');

    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            contenedor.style.boxShadow = '0 15px 35px rgba(0, 0, 0, 0.12)';
        });
        
        input.addEventListener('blur', () => {
            contenedor.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.08)';
        });
    });
});