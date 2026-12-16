<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    private const VALID_ADMIN_ROLES = ['admin', 'super_admin'];

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $roleName = $user?->role?->name;

        if (
            $user === null
            || ! $user->is_active
            || ! in_array($roleName, self::VALID_ADMIN_ROLES, true)
        ) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('status', 'Sesi admin tidak valid. Silakan masuk kembali.');
        }

        if ($roleName !== 'super_admin' && ! in_array($roleName, $roles, true)) {
            abort(Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
