<?php

namespace Roshp\LaravelRakshak\Http\Middleware;

use App\Traits\APIResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    use APIResponse;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        // Get the authenticated user
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check if the user is authenticated and has the required role
        if (!$user || !$user->hasRole(explode('|', $roles))) {
            // If the user does not have the required roles, return 403 Forbidden response
            return $this->unauthorizedResponse();
        }

        // If user has the required role, proceed with the request
        return $next($request);
    }
}
