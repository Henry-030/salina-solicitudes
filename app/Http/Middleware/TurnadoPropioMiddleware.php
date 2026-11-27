<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TurnadoPropioMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $turnado = $request->route('turnado');

        if ($user && $user->rol === 'area' && $turnado
            && (int) $turnado->dependencia_id !== (int) $user->dependencia_id) {
            abort(403, 'Este turnado no pertenece a tu área.');
        }

        return $next($request);
    }
}