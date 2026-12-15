<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\ForceResetPassword;
use App\Http\Middleware\NormalizeInput;
use App\Http\Middleware\Permission;
use App\Http\Middleware\PreventDoubleSubmission;
use App\Http\Middleware\Role;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
        ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'callback',
        ]);

        // NormalizeInput = trim + normalisasi Unicode (password dikecualikan).
        // Force reset password + cek akun aktif berlaku untuk semua route web.
        // PreventDoubleSubmission = idempotency guard untuk form create/edit.
        $middleware->web(append: [
            NormalizeInput::class,
            ForceResetPassword::class,
            PreventDoubleSubmission::class,
        ]);

        $middleware->alias([
            'role' => Role::class,
            'auth' => Authenticate::class,
            'forceresetpassword' => ForceResetPassword::class,
            'permission' => Permission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
