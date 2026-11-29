<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminSessionOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Filament::auth();
        $panel = Filament::getCurrentOrDefaultPanel();
        $user = $guard->user();

        if ($panel !== null && $user instanceof FilamentUser && ! $user->canAccessPanel($panel)) {
            // Drop stale non-admin sessions on the admin guard instead of trapping users in a 403 loop.
            $guard->logout();
        }

        return $next($request);
    }
}
