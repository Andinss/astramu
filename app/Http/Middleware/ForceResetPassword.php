<?php

namespace App\Http\Middleware;

use Closure;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceResetPassword
{
    /**
     * Role yang dibebaskan dari paksaan ganti password.
     *
     * @var list<string>
     */
    protected array $exceptRoles = ['SuperAdmin'];

    /**
     * Route yang tetap boleh diakses saat wajib ganti password.
     *
     * @var list<string>
     */
    protected array $exceptRoutes = [
        'reset-password',
        'reset-password.update',
        'logout',
        'login',
        'login.view',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Tamu / belum wajib reset password → lanjut biasa.
        if ($user === null || ! (bool) $user->is_reset_password) {
            return $next($request);
        }

        // Role tertentu dibebaskan dari paksaan reset password.
        if (in_array($user->role?->name, $this->exceptRoles, true)) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        // Route yang dikecualikan (form reset password, logout, dll) → lanjut.
        if ($routeName !== null && in_array($routeName, $this->exceptRoutes, true)) {
            return $next($request);
        }

        ToastMagic::error('Ganti Password', 'Anda wajib mengganti password terlebih dahulu.');

        return redirect()->route('reset-password');
    }
}
