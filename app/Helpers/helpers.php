<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (! function_exists('hasPermission')) {
    function hasPermission()
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        // Fetch all permissions for this user's role
        $permissions = DB::table('role_permissions')
            ->where('role_id', $user->permissions_id) // assuming permissions_id = role_id
            ->pluck('permission') // adjust column name
            ->toArray();

        return $permissions;
    }
}
