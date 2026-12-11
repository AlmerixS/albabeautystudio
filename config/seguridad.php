<?php

/*
|--------------------------------------------------------------------------
| PIN de seguridad
|--------------------------------------------------------------------------
| Algunas secciones piden un PIN de 8 números antes de abrirse, aunque la
| persona ya haya iniciado sesión.
|
| El PIN NO está escrito aquí: vive en el archivo .env (que no se sube a
| GitHub), en la línea:
|
|     ALBA_PIN=12345678
|
| Después de cambiarlo, corre:  php artisan config:clear
*/

return [

    // El PIN, tal como está en .env (solo números, 8 dígitos)
    'pin' => (string) env('ALBA_PIN', ''),

    // Cuántos minutos queda abierta una sección después de poner el PIN.
    // El tiempo se renueva cada vez que se usa una sección protegida.
    'minutos_desbloqueo' => (int) env('ALBA_PIN_MINUTOS', 30),

    // Intentos fallidos permitidos antes de esperar unos minutos
    'intentos' => 5,
    'minutos_espera' => 5,

    // Secciones protegidas: prefijo del nombre de ruta => nombre que se muestra.
    // Para proteger otra sección agrégala aquí y mete sus rutas en el grupo
    // Route::middleware('pin') de routes/web.php.
    'secciones' => [
        'reportes' => 'Reportes',
        'bitacora' => 'Bitácora',
        'usuarios' => 'Usuarios autorizados',
    ],

];
