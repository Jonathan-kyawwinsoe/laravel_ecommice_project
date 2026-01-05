<?php

use App\Http\Middleware\Adminmiddleware;
use App\Http\Middleware\AuthenicationMiddleware;
use App\Http\Middleware\superAdminmiddleware;
use App\Http\Middleware\Usermiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->alias([
            'adminmiddleware'      => Adminmiddleware::class,
            'usermiddleware'       => Usermiddleware::class,
            'superAdminmiddleware' => superAdminmiddleware::class,
            'authMiddleware'       => AuthenicationMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
