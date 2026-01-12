<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Menangani permintaan masuk.
     * Jika user sudah login dan mencoba akses /login atau /register, 
     * buang mereka kembali ke /home.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Jangan arahkan ke RouteServiceProvider::HOME jika isinya masih /dashboard
                // Langsung arahkan ke string '/home' agar aman
                return redirect('/home');
            }
        }

        return $next($request);
    }
}