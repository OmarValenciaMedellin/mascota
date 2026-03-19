<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificaUsuario
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
                //Verificar si la sesion del usuario esta actica
        if(!Auth::check()) {
            return redirect()->route('registro')
            ->with('error', 'Se debe de iniciar sesion o registrarse');
        }
        return $next($request);
    }
}
