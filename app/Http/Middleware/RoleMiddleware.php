<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }
        if (! empty($roles) && ! in_array($request->user()->role, $roles)) {
            abort(403, 'Anda tidak memiliki izin mengakses modul ini.');
        }

        return $next($request);
    }
}
