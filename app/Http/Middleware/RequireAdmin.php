<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->session()->has('member_impersonation'), 403);
        abort_unless($request->user()?->isAdmin(), 403);

        return $next($request);
    }
}
