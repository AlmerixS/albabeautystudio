<?php

namespace App\Support;

/*
|--------------------------------------------------------------------------
| PIN de seguridad
|--------------------------------------------------------------------------
| Lleva la cuenta de si las secciones protegidas están abiertas en esta
| sesión. El PIN se configura en .env (ALBA_PIN) y config/seguridad.php.
*/
class PinSeguridad
{
    private const CLAVE = 'pin_seguridad.hasta';

    /*
     * Un PIN válido son exactamente 8 números.
     */
    public static function configurado(): bool
    {
        return (bool) preg_match('/^\d{8}$/', self::pin());
    }

    public static function verificar(string $intento): bool
    {
        return self::configurado() && hash_equals(self::pin(), $intento);
    }

    public static function desbloqueado(): bool
    {
        return (int) session(self::CLAVE, 0) > now()->getTimestamp();
    }

    /*
     * Abre (o mantiene abiertas) las secciones protegidas por unos minutos más.
     */
    public static function desbloquear(): void
    {
        session([self::CLAVE => now()->addMinutes(self::minutos())->getTimestamp()]);
    }

    public static function bloquear(): void
    {
        session()->forget(self::CLAVE);
    }

    public static function minutos(): int
    {
        return max(1, (int) config('seguridad.minutos_desbloqueo', 30));
    }

    /*
     * Nombre legible de la sección a la que pertenece una ruta.
     */
    public static function seccion(?string $ruta): ?string
    {
        $prefijo = strtok((string) $ruta, '.');

        return config('seguridad.secciones')[$prefijo] ?? null;
    }

    public static function protegida(string $prefijo): bool
    {
        return array_key_exists($prefijo, config('seguridad.secciones', []));
    }

    private static function pin(): string
    {
        return trim((string) config('seguridad.pin', ''));
    }
}
