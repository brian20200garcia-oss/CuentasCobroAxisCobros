<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles Los roles permitidos (ej: 'alcalde', 'contabilidad')
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Verificar si el usuario está autenticado
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();
        
        // 2. Comprobar si el usuario tiene alguno de los roles requeridos
        $allowed = false;
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                $allowed = true;
                break; // Si encuentra un rol que coincide, sale del loop
            }
        }

        // 3. Si tiene el rol, permitir el acceso
        if ($allowed) {
            return $next($request);
        }

        // 4. Si no tiene el rol, mostrar el error 403 (Acceso denegado)
        // Se pasa la lista de roles requeridos a la vista para ser mostrada.
        return response()->view('errors.403', ['role' => implode(', ', $roles)], 403);
    }
}