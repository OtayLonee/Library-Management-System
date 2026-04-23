<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStaff
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in AND has the correct role
        if (auth()->check() && (auth()->user()->role === 'staff' || auth()->user()->role === 'admin')) {
            return $next($request);
        }

        // Redirect students/unauthorized users away
        return redirect('/dashboard')->with('error', 'Unauthorized access.');
    }
}
