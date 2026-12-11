<?php

namespace App\Http\Middleware;

use App\Services\Bitacora;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/*
| Red de seguridad de la bitácora: si un usuario hace algo que modifica
| datos (POST, PUT, PATCH o DELETE) y esa acción no se registró a mano
| en el controlador, aquí se anota de forma genérica. Así ninguna acción
| queda sin rastro aunque se agreguen pantallas nuevas en el futuro.
*/
class RegistrarActividad
{
    private const MODULOS = [
        'citas' => 'Citas',
        'clientes' => 'Clientes',
        'ventas' => 'Ventas',
        'compras' => 'Viajes de compra',
        'configuracion' => 'Parámetros de compra',
        'usuarios' => 'Usuarios',
        'reportes' => 'Reportes',
        'profile' => 'Perfil',
        'password' => 'Perfil',
        'bitacora' => 'Bitácora',
        'seguridad' => 'Seguridad',
    ];

    private const ACCIONES = [
        'POST' => 'crear',
        'PUT' => 'editar',
        'PATCH' => 'editar',
        'DELETE' => 'eliminar',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $respuesta = $next($request);

        if (! $this->debeRegistrar($request, $respuesta)) {
            return $respuesta;
        }

        $nombreRuta = (string) optional($request->route())->getName();
        $prefijo = strtok($nombreRuta, '.') ?: '';
        $modulo = self::MODULOS[$prefijo] ?? 'General';
        $accion = self::ACCIONES[$request->method()] ?? 'otro';

        Bitacora::registrar(
            $accion,
            $modulo,
            'Realizó un cambio en ' . $modulo . ($nombreRuta ? " ({$nombreRuta})" : ''),
        );

        return $respuesta;
    }

    private function debeRegistrar(Request $request, Response $respuesta): bool
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return false;
        }

        if (! $request->user() || Bitacora::yaRegistrada()) {
            return false;
        }

        // Errores, o un formulario devuelto por fallar la validación: no se hizo nada
        if ($respuesta->getStatusCode() >= 400) {
            return false;
        }

        if ($request->hasSession() && ($request->session()->has('errors') || $request->session()->has('error'))) {
            return false;
        }

        // Inicio y cierre de sesión se registran con los eventos de autenticación
        return ! $request->routeIs('login', 'logout');
    }
}
