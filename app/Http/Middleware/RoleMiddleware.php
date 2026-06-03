<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    // $request → current HTTP request
    // $next → allows request to continue
    // ...$roles → multiple roles passed dynamically
    public function handle($request, Closure $next, ...$roles)//closure-next step in pipeline
{
    if (!auth()->check()) {
        return redirect('/login');
    }

    if (!in_array(auth()->user()->role, $roles)) {
        abort(403, 'Unauthorized access');
    }

    return $next($request);//pass request to controller
}
}