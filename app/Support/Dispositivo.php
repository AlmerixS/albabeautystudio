<?php

namespace App\Support;

/*
| Nombre corto del navegador y del sistema a partir del "user agent".
| Ejemplos: "Chrome · Windows", "Safari · iPhone/iPad".
*/
class Dispositivo
{
    public static function describir(?string $userAgent): string
    {
        $ua = (string) $userAgent;

        if ($ua === '') {
            return 'Desconocido';
        }

        $navegador = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') => 'Opera',
            str_contains($ua, 'SamsungBrowser/') => 'Samsung Internet',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Safari/') => 'Safari',
            default => 'Navegador',
        };

        $sistema = match (true) {
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iPhone/iPad',
            str_contains($ua, 'Mac OS') => 'Mac',
            str_contains($ua, 'Linux') => 'Linux',
            default => '',
        };

        return trim("{$navegador} · {$sistema}", ' ·');
    }

    /*
     * Ícono de Font Awesome según el tipo de equipo.
     */
    public static function icono(?string $userAgent): string
    {
        $ua = (string) $userAgent;

        return match (true) {
            str_contains($ua, 'iPad') || str_contains($ua, 'Tablet') => 'fa-tablet-screen-button',
            str_contains($ua, 'Mobile') || str_contains($ua, 'Android') || str_contains($ua, 'iPhone') => 'fa-mobile-screen',
            default => 'fa-desktop',
        };
    }
}
