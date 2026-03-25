<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, Closure $next, $permission)
        {
            // check if user is logged in and has permission
            $user = auth()->user();
            if (!$user || !$user->hasPermission($permission)) {
                abort(403, 'Unauthorized');
            }

            return $next($request);
        }
}
