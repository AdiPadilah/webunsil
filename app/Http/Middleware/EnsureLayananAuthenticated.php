<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureLayananAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('layanan');
        $user = $guard->user();
        $webUser = Auth::guard('web')->user();

        if ($webUser && $webUser->is_active && $webUser->isAdmin()) {
            return $next($request);
        }

        if (
            ! $guard->check()
            || ! $user
            || ! $user->is_active
            || ($user->isMahasiswa() && ! $user->isVerified())
        ) {
            if ($guard->check()) {
                $guard->logout();
            }

            $request->session()->put('layanan_intended', $request->fullUrl());
            $targetTitle = AutoLogoutLayanan::PROTECTED_PAGES[trim($request->path(), '/')] ?? 'halaman akademik ini';

            return redirect()
                ->route('layanan')
                ->with('info', "Silakan masuk untuk mengakses {$targetTitle}.");
        }

        return $next($request);
    }
}
