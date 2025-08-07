<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles  List of allowed roles (e.g., 'admin', 'operator', 'supervisor')
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Check if the user is authenticated.
        // If not logged in, redirect to the login page.
        if (!Auth::check()) {
            return redirect()->route('login'); // Ensure your login route name is 'login'
        }

        $user = Auth::user(); // Get the currently logged-in user instance (this is your Datauser instance)

        // 2. Check if the user has a role object and a matching role name.
        // Based on your Datauser and Role models:
        // - Datauser has a role_id.
        // - Datauser has a belongsTo relationship to Role (public function role()).
        // - The Role model has a 'name' column for the role name.
        // So, we can access the user's role through $user->role->name.
        if ($user && $user->role && in_array($user->role->name, $roles)) {
            return $next($request);
        }

        // 3. If the user does not have the appropriate role, deny access (Forbidden).
        abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}
