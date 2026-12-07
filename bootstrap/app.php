<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'exploitation' => \App\Http\Middleware\EnsureExploitationExists::class,
        ]);
        
        // Appliquer le middleware de langue et d'exploitation à toutes les routes web
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\EnsureExploitationExists::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // abort(403) dans le middleware lève HttpException (code 403)
        $exceptions->render(function (HttpException $e, $request) {
            if ($e->getStatusCode() === 403 && auth()->check()) {
                \App\Services\AuditService::log(
                    'acces_refuse',
                    null,
                    null,
                    \App\Enums\ResultatAudit::Refus,
                    ['route' => $request->path(), 'methode' => $request->method()],
                    auth()->user()->exploitation_id
                );
            }
            return null;
        });

        // Les Policies lèvent AuthorizationException convertie en AccessDeniedHttpException
        $exceptions->render(function (AccessDeniedHttpException $e, $request) {
            if (auth()->check()) {
                \App\Services\AuditService::log(
                    'acces_refuse',
                    null,
                    null,
                    \App\Enums\ResultatAudit::Refus,
                    ['route' => $request->path(), 'methode' => $request->method()],
                    auth()->user()->exploitation_id
                );
            }
            return null;
        });
    })
    ->create();