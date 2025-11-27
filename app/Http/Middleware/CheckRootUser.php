<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRootUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login'); // or your login route
        }

        $user = Auth::user();

        // Check if user has 'root' or 'admin' role
        if ($user->role !== 'admin' && $user->role !== 'root') {
            abort(403, 'Unauthorized access'); // Forbidden
        }

        return $next($request);
    }
}
