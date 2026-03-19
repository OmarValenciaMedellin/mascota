<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //Verifica si la sesion esta activa 
        if(!Auth::check()){
            return redirect()->route('registro')
            ->with('error', 'Se debe registrar e iniciar sesión.');
        }

        //Verificar si el usuario es administrador 
        if(!Auth::user()->is_admin){
            return redirect()->route('acceso.index')//<-----
            ->with('error', 'No tienes permisos de adiministracion.');
        }


        return $next($request);
    }
}
