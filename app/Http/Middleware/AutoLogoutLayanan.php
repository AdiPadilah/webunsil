<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLogoutLayanan
{
    /**
     * Academic routes sharing the active Layanan Terpadu student session.
     *
     * @var list<string>
     */
    public const PROTECTED_PATHS = [
        'alur-pengurusan-kerja-praktik',
        'daftar-kerja-praktik',
        'dokumentasi-kerja-praktik',
        'alur-pengurusan-skripsi',
        'jadwal-sidang-skripsi',
        'seminar-proposal',
        'seminar-hasil',
        'sidang-akhir',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->isMethod('GET')
            && $request->route() !== null
            && ! $request->ajax()
            && ! $request->expectsJson()
            && ! $request->headers->has('Sec-Purpose')
            && ! $request->headers->has('Purpose')
            && ! $request->is(
                'layanan',
                'layanan/*',
                'download',
                'admin',
                'admin/*',
                'livewire*',
                'filament*',
                'up',
                ...self::PROTECTED_PATHS,
            )
        ) {
            $guard = Auth::guard('layanan');
            if ($guard->check()) {
                // Only clear the layanan guard so active admin sessions remain intact.
                $guard->logout();
            }

            $request->session()->forget('layanan_intended');
        }

        return $next($request);
    }
}
