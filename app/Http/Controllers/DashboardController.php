<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Dashboard utama untuk semua role.
     * Tampilan dipilih berdasarkan permission, bukan nama role,
     * sehingga role baru otomatis mendapat tampilan yang tepat.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Punya izin kelola data (users.view) → tampilan admin, selain itu tampilan user.
        $view = $user->hasPermission('users.view')
            ? 'dashboard.admin.index'
            : 'dashboard.user.index';

        return view($view);
    }

    public function admin()
    {
        return view('dashboard.admin.index');
    }

    public function user()
    {
        return view('dashboard.user.index');
    }
}
