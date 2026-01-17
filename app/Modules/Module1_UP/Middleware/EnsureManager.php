<?php

namespace App\Modules\Module1_UP\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureManager - Only allows Manager role access
 */
class EnsureManager
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::user();
        
        if (!$user || !$user->isManager()) {
            abort(403, 'Access denied. Manager privileges required.');
        }

        return $next($request);
    }
}
