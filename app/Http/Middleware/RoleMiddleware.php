<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Kalau role-nya gak cocok, tendang ke halaman kasir!
        if ($request->user()->role !== $role) {
            return redirect()->route('kasir.index'); 
        }

        return $next($request);
    }
}