<?php

use App\Exceptions\ServiceNotOfferedByBarberException;
use App\Exceptions\SlotNotAvailableException;
use App\Http\Middleware\ForceJsonResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        apiPrefix: 'api',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Forzar Accept: application/json en todas las rutas API
        $middleware->api(prepend: [
            ForceJsonResponse::class,
        ]);

        // Alias de middleware para roles (Spatie)
        $middleware->alias([
            'role'       => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Todas las excepciones en rutas /api/* devuelven JSON, nunca HTML
        $exceptions->shouldRenderJsonWhen(function (Request $request) {
            return $request->is('api/*') || $request->expectsJson();
        });

        // 401 — No autenticado
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'No autenticado.'], 401);
            }
        });

        // 404 — Recurso no encontrado
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Recurso no encontrado.'], 404);
            }
        });

        // 409 — Slot ya ocupado
        $exceptions->render(function (SlotNotAvailableException $e, Request $request) {
            return response()->json(['message' => $e->getMessage()], 409);
        });

        // 422 — Barbero no ofrece el servicio
        $exceptions->render(function (ServiceNotOfferedByBarberException $e, Request $request) {
            return response()->json(['message' => $e->getMessage()], 422);
        });
    })->create();
