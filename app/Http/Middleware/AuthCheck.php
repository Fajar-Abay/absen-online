<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AuthCheck
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user login via Laravel Auth, lanjut
        if (Auth::check()) {
            return $next($request);
        }

        // Routes yang boleh diakses tanpa login
        $allowedRoutes = [
            'login',
            'login.post',
            'password.request',
            'password.sendCode',
            'password.resetForm',
            'password.reset',
        ];

        // Jika route termasuk allowedRoutes, lanjut
        if ($request->route()?->getName() && in_array($request->route()->getName(), $allowedRoutes)) {
            return $next($request);
        }

        // Kalau belum login, redirect ke login
        return redirect()->route('login');
    }
}
