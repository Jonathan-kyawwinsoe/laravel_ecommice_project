<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenicationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Add authentication logic here
        if (Auth::user()) {
            return $request->route()->getName() == 'login' || $request->route()->getName() == 'register' ? back() : $next($request);
        } else {
            return $next($request);
        }

    }
}

// $request->route()->getName() == 'login'|| $request->route()->getName() == 'register'
