<?php

namespace App\Http\Middleware;

use Closure;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
       $userRole = Auth::user()->role->name ?? null;

        if (! $userRole) {
            Auth::logout();

            ToastMagic::error('Error', 'Role tidak ditemukan pada akun Anda!');

            return redirect()->route('login.view');
        }

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        switch ($userRole) {
            case 'SuperAdmin':
                return redirect()->route('dashboard');

            case 'User':
                return redirect()->route('user.dashboard');

            default:
                Auth::logout();

                ToastMagic::error('Error', 'Role tidak valid');

                return redirect()->route('login.view');
        }
    }
}
