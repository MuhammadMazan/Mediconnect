<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Make sure the user is logged in
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        // 2. Make sure the account has not been blocked/deactivated by Admin
        if (!auth()->user()->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->with('error', 'Your account is inactive. Please contact Admin.');
        }

        // 3. Make sure the user's role matches the dashboard they are opening
        if (auth()->user()->role !== $role) {
            return redirect('/')->with('error', 'You do not have permission to access that page.');
        }

        return $next($request);
    }
}