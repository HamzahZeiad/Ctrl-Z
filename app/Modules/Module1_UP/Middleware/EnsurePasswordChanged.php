<?php

namespace App\Modules\Module1_UP\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsurePasswordChanged - Forces users to change password on first login
 */
class EnsurePasswordChanged
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::user();
        
        if ($user && $user->isActive() && $user->mustChangePassword()) {
            // Allow access to change password page and logout
            if ($request->routeIs('change-password') || 
                $request->routeIs('change-password.update') || 
                $request->routeIs('logout')) {
                return $next($request);
            }
            
            return redirect()->route('change-password')
                           ->with('warning', 'You must change your password before continuing.');
        }

        return $next($request);
    }
}
