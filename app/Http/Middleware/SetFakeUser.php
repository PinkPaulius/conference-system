<?php

namespace App\Http\Middleware;

use App\Services\UserService;
use Closure;

class SetFakeUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $role
     * @return mixed
     */
    public function handle($request, Closure $next, $role = 'client')
    {
        /** @var UserService $users */
        $users = app(UserService::class);

        // Pick a demo user by role (falls back to 'client' if not found)
        $user = $users->firstByRole($role) ?? $users->firstByRole('client');

        if ($user) {
            // Simulate "logged-in" user
            session(['current_user_id' => $user['id']]);
            // Share user to all views (navbar etc.)
            view()->share('currentUser', $user);
        }

        return $next($request);
    }
}
