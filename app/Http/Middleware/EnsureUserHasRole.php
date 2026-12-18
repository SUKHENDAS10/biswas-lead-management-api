<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
   public function handle(Request $request, Closure $next, string ...$roles)
{
    $user = $request->user();

    if (! $user || ! in_array($user->role, $roles, true)) {
        return response()->json(['message' => 'এই কাজের অনুমতি আপনার নেই।'], 403);
    }
    return $next($request);
}
}
