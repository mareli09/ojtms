<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FacultyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session('user') && session('user')->role === 'faculty') {
            return $next($request);
        }
        return redirect('/login')->with('error', 'Unauthorized access. Faculty only.');
    }
}
