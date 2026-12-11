<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Datos de demostración (ver App\Support\DatosDemo).
*/
Artisan::command('demo:cargar', function (App\Support\DatosDemo $demo) {
    $resultado = $demo->cargar(fn ($paso) => $this->line("  · {$paso}"));

    $this->newLine();
    $this->info('Datos de demostración cargados:');
    foreach ($resultado as $tipo => $cantidad) {
        $this->line("  {$tipo}: {$cantidad}");
    }
    $this->line('Para quitarlos: php artisan demo:quitar');
})->purpose('Llena la app con datos de demostración (clientas, citas, viajes, ventas, bitácora)');

Artisan::command('demo:quitar', function (App\Support\DatosDemo $demo) {
    if (! $this->confirm('¿Borrar todos los datos de demostración? Los datos reales no se tocan.', true)) {
        return;
    }

    $resultado = $demo->quitar(fn ($paso) => $this->line("  · {$paso}"));

    $this->newLine();
    $this->info('Datos de demostración eliminados:');
    foreach ($resultado as $tipo => $cantidad) {
        $this->line("  {$tipo}: {$cantidad}");
    }
})->purpose('Quita los datos de demostración sin tocar los datos reales');
