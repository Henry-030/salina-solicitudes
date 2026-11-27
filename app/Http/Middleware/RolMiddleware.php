<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RolMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if ($user && $user->activo && !in_array($user->rol, $roles) && $user->rol === 'ciudadano') {
            return redirect()->route('mis-solicitudes');
        }

        if (!$user || !$user->activo || !in_array($user->rol, $roles)) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}