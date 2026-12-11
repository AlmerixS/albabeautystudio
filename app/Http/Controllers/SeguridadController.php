<?php

namespace App\Http\Controllers;

use App\Services\Bitacora;
use App\Support\PinSeguridad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class SeguridadController extends Controller
{
    public function mostrar()
    {
        // Si ya está abierto no tiene sentido pedirlo otra vez
        if (PinSeguridad::desbloqueado()) {
            return redirect($this->destino());
        }

        return view('seguridad.pin', [
            'seccion' => session('pin_seguridad.seccion', 'esta sección'),
            'configurado' => PinSeguridad::configurado(),
            'minutos' => PinSeguridad::minutos(),
            'espera' => RateLimiter::availableIn($this->clave(request())),
            'bloqueado' => RateLimiter::tooManyAttempts($this->clave(request()), $this->intentos()),
        ]);
    }

    public function verificar(Request $request)
    {
        $request->validate(
            ['pin' => ['required', 'digits:8']],
            [
                'pin.required' => 'Escribe el PIN.',
                'pin.digits' => 'El PIN tiene 8 números.',
            ]
        );

        $clave = $this->clave($request);
        $seccion = session('pin_seguridad.seccion', 'una sección protegida');

        if (! PinSeguridad::configurado()) {
            return redirect()->route('seguridad.pin')->withErrors(['pin' => 'Todavía no hay un PIN configurado en el sistema.']);
        }

        if (RateLimiter::tooManyAttempts($clave, $this->intentos())) {
            $minutos = max(1, (int) ceil(RateLimiter::availableIn($clave) / 60));

            return redirect()->route('seguridad.pin')->withErrors([
                'pin' => "Demasiados intentos. Espera {$minutos} " . ($minutos === 1 ? 'minuto' : 'minutos') . ' e inténtalo de nuevo.',
            ]);
        }

        if (! PinSeguridad::verificar($request->input('pin'))) {
            RateLimiter::hit($clave, (int) config('seguridad.minutos_espera', 5) * 60);
            $quedan = RateLimiter::remaining($clave, $this->intentos());

            Bitacora::registrar('seguridad', 'Seguridad', "PIN incorrecto al intentar entrar a {$seccion}");

            return redirect()->route('seguridad.pin')->withErrors([
                'pin' => $quedan > 0
                    ? "PIN incorrecto. Te " . ($quedan === 1 ? 'queda 1 intento' : "quedan {$quedan} intentos") . '.'
                    : 'PIN incorrecto. Espera unos minutos para volver a intentarlo.',
            ]);
        }

        RateLimiter::clear($clave);
        PinSeguridad::desbloquear();

        // Evita que alguien reutilice la sesión anterior al desbloqueo
        $request->session()->regenerate();

        Bitacora::registrar('seguridad', 'Seguridad', "Desbloqueó las secciones protegidas con el PIN (entró a {$seccion})");

        return redirect($this->destino());
    }

    public function bloquear(Request $request)
    {
        PinSeguridad::bloquear();

        Bitacora::registrar('seguridad', 'Seguridad', 'Bloqueó las secciones protegidas');

        return redirect()->route('dashboard');
    }

    private function destino(): string
    {
        $destino = session()->pull('pin_seguridad.destino');
        session()->forget('pin_seguridad.seccion');

        // Solo direcciones de esta misma app
        if (! $destino || ! str_starts_with($destino, url('/'))) {
            return route('dashboard');
        }

        return $destino;
    }

    private function clave(Request $request): string
    {
        return 'pin-seguridad:' . $request->user()?->getAuthIdentifier() . '|' . $request->ip();
    }

    private function intentos(): int
    {
        return max(1, (int) config('seguridad.intentos', 5));
    }
}
