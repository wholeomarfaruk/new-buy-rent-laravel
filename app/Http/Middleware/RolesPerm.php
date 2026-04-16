<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RolesPerm
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::user()) {
            Auth::logout();
            return redirect(route('home'));
        }

        // Roles to restrict (admin, agency, agent)
        $restrictedRoles = ['admin', 'agency', 'agent'];

        // Check if the user has any of the restricted roles
        foreach ($restrictedRoles as $role) {
            if (Auth::user()->hasRole($role)) {
                return redirect(route('home'));
            }
        }

        // Allow the request if none of the restricted roles matched
        return $next($request);
    }
}
