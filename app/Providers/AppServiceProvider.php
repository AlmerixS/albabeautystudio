<?php

namespace App\Providers;

use App\Models\InicioSesion;
use App\Services\Bitacora;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // La app usa Bootstrap, no Tailwind: paginación con estilos de Bootstrap.
        Paginator::useBootstrapFive();

        // Usuarios autorizados: guardar fecha, hora, IP y navegador de cada ingreso.
        Event::listen(Login::class, function (Login $evento) {
            $usuario = $evento->user;

            InicioSesion::create([
                'user_id' => $usuario->getAuthIdentifier(),
                'ip' => request()->ip(),
                'navegador' => mb_substr((string) request()->userAgent(), 0, 255),
            ]);

            $usuario->forceFill(['ultimo_ingreso_at' => now()])->saveQuietly();

            Bitacora::registrar('sesion', 'Sesión', 'Inició sesión', null, [], $usuario);
        });

        // Bitácora: cierre de sesión e intentos fallidos
        Event::listen(Logout::class, function (Logout $evento) {
            if ($evento->user) {
                Bitacora::registrar('sesion', 'Sesión', 'Cerró sesión', null, [], $evento->user);
            }
        });

        Event::listen(Failed::class, function (Failed $evento) {
            $intento = (string) ($evento->credentials['email'] ?? $evento->credentials['username'] ?? '');

            Bitacora::registrar(
                'seguridad',
                'Sesión',
                'Intento fallido de inicio de sesión' . ($intento !== '' ? " con «{$intento}»" : ''),
            );
        });

        Event::listen(Lockout::class, function () {
            Bitacora::registrar(
                'seguridad',
                'Sesión',
                'Se bloqueó el inicio de sesión por demasiados intentos (' . request()->input('email') . ')'
            );
        });
    }
}
