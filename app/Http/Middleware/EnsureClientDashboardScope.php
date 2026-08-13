<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureClientDashboardScope
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user && $user->can('Access:ClientPortal')) {
            // Only allow accessing / or /dashboard or /livewire/* or /api/* or logout
            $path = $request->path();
            if ($path !== '/' && $path !== 'dashboard' && ! str_starts_with($path, 'livewire/') && ! str_starts_with($path, 'api/') && ! str_starts_with($path, 'logout')) {
                return redirect()->route('filament.admin.pages.dashboard')->with('warning', 'Halaman tidak tersedia untuk akun Anda.');
            }
        }

        return $next($request);
    }
}
