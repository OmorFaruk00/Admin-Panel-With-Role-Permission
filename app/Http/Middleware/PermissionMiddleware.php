<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $routeName = $request->route()->getName();

        if (!$this->hasAccess($user, $routeName)) {
            return response()->json(['error' => 'Unauthorized Access'], 403);
        }

        return $next($request);
    }

    /**
     * Check if user has access to the route
     */
    protected function hasAccess($user, string $routeName): bool
    {
        // Super user can access all routes
        if ($user->roles->contains('slug', 'su')) {
            return true;
        }

        // Collect role permissions
        $rolePermissions = $user->roles
            ->pluck('permissions')
            ->filter() // remove nulls
            ->map(fn($p) => json_decode($p, true))
            ->flatten()
            ->toArray();

        // Collect personal permissions
        $personalPermissions = $user->permissions ? json_decode($user->permissions, true) : [];

        // Merge all permissions
        $allPermissions = array_merge($rolePermissions, $personalPermissions);

        // Check if current route is allowed
        return in_array($routeName, $allPermissions);
    }
}
