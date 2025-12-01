<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login.form')
                ->with('error', 'Debes iniciar sesión para acceder a esta página.');
        }

        if (!Auth::user()->isAdmin()) {
            return redirect()->route('inicio')
                ->with('error', 'No tienes permisos para acceder a esta página.');
        }

        return $next($request);
    }
}




