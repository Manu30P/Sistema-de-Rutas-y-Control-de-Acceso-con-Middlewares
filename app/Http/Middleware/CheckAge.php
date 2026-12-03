<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    /**
     * Gestiona una petición entrante comprobando la mayoría de edad.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Comprobamos si el usuario autenticado tiene 18 años o más
        if (($request->user()?->age ?? 0) < 18) {
            // Si es menor de edad, redirigimos a su panel de usuario con el mensaje de error
            return redirect()->route('panel')
                ->with('error', 'Acceso denegado: Debes ser mayor de edad');
        }

        return $next($request);
    }
}
