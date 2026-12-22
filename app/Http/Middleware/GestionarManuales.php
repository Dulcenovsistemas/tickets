<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GestionarManuales
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() ||
            !$request->user()->hasAnyRole(['admin', 'gestor_manuales'])) {

            abort(403, 'No tienes permiso para administrar manuales.');
        }

        return $next($request);
    }
}
