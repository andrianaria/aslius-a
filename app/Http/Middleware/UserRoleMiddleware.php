<?php

namespace App\Http\Middleware;

use App\Policies\UserPolicy;
use Closure;
use Illuminate\Support\Facades\Auth;

class UserRoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        $user = Auth::user();

        if (!$user || !method_exists(UserPolicy::class, $role) || !UserPolicy::$role($user)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
