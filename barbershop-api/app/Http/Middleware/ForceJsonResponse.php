<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Añade automáticamente el header "Accept: application/json" a todas las
 * peticiones a la API para que Laravel siempre responda en JSON.
 * Sin esto, ciertas excepciones devuelven HTML incluso en rutas API.
 */
class ForceJsonResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');
        return $next($request);
    }
}
