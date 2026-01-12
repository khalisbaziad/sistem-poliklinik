<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleControl
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Jika user belum login atau role tidak sesuai, kembalikan ke home
        if (!auth()->check() || auth()->user()->role !== $role) {
            return redirect('/home')->with('error', 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}