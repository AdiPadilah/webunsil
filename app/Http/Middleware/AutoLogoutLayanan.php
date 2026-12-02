<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLogoutLayanan
{
    /**
     * Map of protected KP/Skripsi paths to their human-readable page titles.
     *
     * @var array<string, string>
     */
    public const PROTECTED_PAGES = [
        'alur-pengurusan-kerja-praktik' => 'Alur Pengurusan Kerja Praktik',
        'daftar-kerja-praktik' => 'Daftar Kerja Praktik',
        'dokumentasi-kerja-praktik' => 'Dokumentasi Kerja Praktik',
        'alur-pengurusan-skripsi' => 'Alur Pengurusan Skripsi',
        'jadwal-sidang-skripsi' => 'Jadwal Sidang Skripsi',
        'seminar-proposal' => 'Seminar Proposal',
        'seminar-hasil' => 'Seminar Hasil',
        'sidang-akhir' => 'Sidang Akhir',
    ];

    /** @return list<string> */
    public static function protectedPaths(): array
    {
        return array_keys(self::PROTECTED_PAGES);
    }

    public static function targetTitleFromUrl(?string $url): ?string
    {
        if (! is_string($url) || $url === '') {
            return null;
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        return self::PROTECTED_PAGES[$path] ?? null;
    }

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
                ...self::protectedPaths(),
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
