<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Gestiona una petición entrante comprobando si el usuario es administrador.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Comprobamos si el usuario autenticado tiene el campo is_admin a true
        if (! $request->user()?->is_admin) {
            // Si un usuario normal intenta entrar, devolvemos un error 403
            abort(403, 'Acceso denegado: Esta zona es exclusiva para administradores.');
        }

        return $next($request);
    }
}
