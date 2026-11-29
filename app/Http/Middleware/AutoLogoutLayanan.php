<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLogoutLayanan
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->isMethod('GET')
            && $request->route() !== null
            && ! $request->ajax()
            && ! $request->expectsJson()
            && ! $request->headers->has('Sec-Purpose')
            && ! $request->headers->has('Purpose')
            && ! $request->is('layanan', 'layanan/*', 'download', 'admin', 'admin/*', 'livewire*', 'filament*', 'up')
        ) {
            $guard = Auth::guard('layanan');
            if ($guard->check()) {
                // Only clear the layanan guard so active admin sessions remain intact.
                $guard->logout();
            }
        }

        return $next($request);
    }
}
