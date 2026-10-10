<?php

namespace App\Http\Controllers;

use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    // Menampilkan form login
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $turnstileResponse = $request->input('cf-turnstile-response');

        if (!$turnstileResponse) {
            ToastMagic::error('Error', 'Verifikasi keamanan belum dilakukan.');

            return back();
        }

        $verify = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'secret' => config('services.turnstile.secret_key'),
            'response' => $turnstileResponse,
            'remoteip' => $request->ip(),
        ]);

        $result = $verify->json();

        if (!($result['success'] ?? false)) {
            ToastMagic::error('Error', 'Verifikasi keamanan gagal.');

            return back();
        }
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_.\s-]+$/'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                ToastMagic::error('Akun Nonaktif', 'Akun Anda sedang dinonaktifkan. Hubungi administrator.');

                return redirect()->route('login');
            }
            $request->session()->regenerate();

            $user = Auth::user();
            $nama_role = $user->role->name;

            switch ($nama_role) {
                case 'SuperAdmin':
                    ToastMagic::info('Selamat Datang', 'Anda Berhasil Masuk ' . $user->name);

                    return redirect()->route('dashboard-admin');

                case 'User':
                    ToastMagic::info('Selamat Datang', 'Anda Berhasil Masuk ' . $user->username);

                    return redirect()->route('user.dashboard');

                default:
                    Auth::logout();
                    ToastMagic::error('Error', 'Role tidak dikenali');

                    return redirect()->route('login');
            }
        }

        ToastMagic::error('Error', 'Login Gagal Periksa Password Dan Username Anda !');

        return back();
    }

    public function logout(Request $request)
    {
        // Logout
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect
        ToastMagic::success('Success', 'Terimakasih !');

        return redirect()->route('login.view');
    }
}
