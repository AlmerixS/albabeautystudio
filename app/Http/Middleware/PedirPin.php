<?php

namespace App\Http\Middleware;

use App\Support\PinSeguridad;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/*
| Pide el PIN de seguridad antes de abrir una sección protegida.
| Mientras esté abierta, cada visita renueva el tiempo.
*/
class PedirPin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (PinSeguridad::desbloqueado()) {
            PinSeguridad::desbloquear();

            return $next($request);
        }

        $seccion = PinSeguridad::seccion($request->route()?->getName()) ?? 'esta sección';

        if ($request->expectsJson()) {
            return response()->json(['message' => "{$seccion} está protegida con PIN."], 423);
        }

        // Al poner el PIN vuelve a donde quería ir (solo si era una página normal)
        $destino = $request->isMethod('GET') ? $request->fullUrl() : url()->previous();

        session([
            'pin_seguridad.destino' => $destino,
            'pin_seguridad.seccion' => $seccion,
        ]);

        return redirect()->route('seguridad.pin');
    }
}
