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
        if(!Auth::check()){
            return redirect()->route('acceso')
                ->with('error', 'Se debe iniciar sesión.');
        }

        if(!Auth::user()->is_admin){
            return redirect()->route('registro.index')
                ->with('error', 'No tienes permisos de administración.');
        }

        return $next($request);
    }
}
