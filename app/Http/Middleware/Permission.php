<?php

namespace App\Http\Middleware;

use Closure;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Permission
{
    /**
     * Handle an incoming request.
     *
     * Cek apakah user punya minimal satu permission yang diminta.
     * Contoh pemakaian: ->middleware('permission:users.view')
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        /** @var \App\Models\User|null $user */
        $user = $request->user();

        if ($user === null) {
            ToastMagic::error('Error', 'Silakan login terlebih dahulu!');

            return redirect()->route('login.view');
        }

        // Lolos jika user punya salah satu dari permission yang diminta.
        if ($user->hasAnyPermission($permissions)) {
            return $next($request);
        }

        ToastMagic::error('Akses Ditolak', 'Anda tidak memiliki hak akses untuk halaman ini.');

        return redirect()->route('dashboard');
    }
}
