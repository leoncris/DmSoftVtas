<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Filament\Facades\Filament;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
            $user = $request->user('web'); // <- usar el guard de Filament

        // if ($user && !$user->activo) {
        //     // cerrar sesión usando el guard correcto
        //     Filament::auth()->logout();

        //     return redirect()->route('filament.auth.login')
        //         ->withErrors(['email' => 'Tu cuenta está inactiva. Contacta al administrador.']);
        // }

        // return $next($request);

          if ($user && !$user->activo) {
            Auth::guard('web')->logout(); // cerrar sesión
            return redirect(config('filament.path') . '/admin/login')
                 ->withErrors(['email' => 'Tu cuenta está inactiva. Contacta al administrador.']);
        }

        return $next($request);
    }
}
