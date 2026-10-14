<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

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
