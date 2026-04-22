<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('hasPermission')) {
    function hasPermission(string $module, string $action): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        if (($user->role ?? 'user') === 'admin') {
            return true;
        }

        return $user->hasPermission($module, $action);
    }
}

