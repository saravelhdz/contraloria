<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckDepartmentAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $department_code)
    {
       // Obtener el usuario autenticado
       $user = Auth::user();

       // Si el usuario pertenece a CS o UIE, permitir acceso a todo
       if ($user && in_array($user->department_code, ['CS', 'UIE'])) {
           
           return $next($request);
       }

       // Verificar si el usuario pertenece al departamento específico de la ruta
       if ($user && $user->department_code === $department_code) {
           return $next($request);
       }

       // Si no pertenece al departamento, denegar el acceso y redirigir
       return redirect()->route('dashboard')->with('error', 'No tienes permiso para acceder a esta seccion del sistema.');
   
    }
}
