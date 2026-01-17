<?php

namespace App\Modules\Module1_UP\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureAccountActive - Blocks pending users from accessing protected pages
 */
class EnsureAccountActive
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::user();
        
        if ($user && $user->isPending()) {
            // Allow access to pending page and logout
            if ($request->routeIs('pending') || $request->routeIs('logout')) {
                return $next($request);
            }
            
            return redirect()->route('pending');
        }

        return $next($request);
    }
}
