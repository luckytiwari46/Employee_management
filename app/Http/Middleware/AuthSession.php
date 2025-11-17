<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('employee_id')) {
            return redirect('/login')->with('error', 'Please log in first.');
        }
        return $next($request);
    }
}