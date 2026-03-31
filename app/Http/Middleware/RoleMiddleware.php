<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        // Cast session role and allowed roles to int for reliable comparison
        $userRole = (int) session('role');
        $allowed  = array_map('intval', $roles);

        if (!in_array($userRole, $allowed)) {
            return redirect()->route('dashboard')
                ->with('error', 'Unauthorized access.');
        }

        return $next($request);
    }
}
