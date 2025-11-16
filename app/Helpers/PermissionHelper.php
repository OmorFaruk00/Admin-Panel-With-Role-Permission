<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('canRoute')) {
    /**
     * Check if the authenticated user can access a given route
     */
    function canRoute(string $routeName): bool
    {
        $user = Auth::user();
        if (!$user) return false;

        // Super user can access all routes
        if ($user->roles->contains('slug', 'su')) {
            return true;
        }

        // Role permissions
        $rolePermissions = $user->roles
            ->pluck('permissions')
            ->filter()
            ->map(fn($p) => json_decode($p, true))
            ->flatten()
            ->toArray();

        // Personal permissions
        $personalPermissions = $user->permissions ? json_decode($user->permissions, true) : [];

        $allPermissions = array_merge($rolePermissions, $personalPermissions);

        return in_array($routeName, $allPermissions);
    }
}
