<?php

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // The load balancer talks to us over plain HTTP. Believe it when it says the visitor used HTTPS
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // No database, wrong password or missing tables: say so in plain words
        $exceptions->render(function (QueryException $e) {
            return response()->view('no-database', ['emptyDatabase' => $e->getCode() === '42S02'], 503);
        });
    })->create();
