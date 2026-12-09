<?php

namespace App\Http\Controllers;

use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ResetController extends Controller
{
    /**
     * Tampilkan form wajib ganti password.
     */
    public function index()
    {
        // Tamu tidak boleh membuka form ini.
        if (Auth::guest()) {
            return redirect()->route('login.view');
        }

        // Kalau tidak sedang diwajibkan reset, kembalikan ke dashboard.
        if (! Auth::user()->is_reset_password) {
            return redirect()->route('dashboard');
        }

        return view('auth.reset-password');
    }

    /**
     * Proses simpan password baru.
     */
    public function update(Request $request)
    {
        if (Auth::guest()) {
            if ($request->expectsJson()) {
                return response()->json(['redirect' => route('login.view')]);
            }

            return redirect()->route('login.view');
        }

        $request->validate([
            'password' => FieldRules::password(true),
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->password = Hash::make($request->password);
        $user->is_reset_password = false;
        $user->save();

        // Regenerate session setelah ganti password (keamanan).
        $request->session()->regenerate();

        // Toast di-flash ke session: muncul setelah JS mengarahkan
        // browser ke dashboard.
        ToastMagic::success('Berhasil', 'Kata sandi berhasil diperbarui.');

        if ($request->expectsJson()) {
            return response()->json(['redirect' => route('dashboard')]);
        }

        return redirect()->route('dashboard');
    }
}
