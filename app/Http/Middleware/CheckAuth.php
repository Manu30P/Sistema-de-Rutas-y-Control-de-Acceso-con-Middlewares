<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    /**
     * Gestiona una petición entrante comprobando la autenticación.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Comprobamos si el usuario ha iniciado sesión en el sistema
        if (! Auth::check()) {
            // Si no está logueado, lo redirigimos a la pantalla de inicio de sesión
            return redirect()->route('login');
        }

        return $next($request);
    }
}
