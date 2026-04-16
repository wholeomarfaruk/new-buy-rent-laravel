<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Agency
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::user()) {
            Auth::logout();
            return redirect(route('home'));
        }
        if (!Auth::user()->role_id == 2) {
            Auth::logout();
            return redirect(route('home'));
        }
        if(Auth::user()->role_id == 2){
            return $next($request);
        } else {
            return redirect(route('home'));
        }
    }
}
