<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Bitácora: anota cualquier cambio que no se haya registrado a mano
        $middleware->appendToGroup('web', \App\Http\Middleware\RegistrarActividad::class);

        // Secciones protegidas con el PIN de seguridad
        $middleware->alias(['pin' => \App\Http\Middleware\PedirPin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
