<?php

namespace App\Http\Controllers;

use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Menampilkan form login
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Respons gagal: JSON untuk permintaan AJAX (fetch), atau
        // redirect dengan toast untuk form biasa sebagai fallback.
        $fail = function (string $title, string $message, int $status = 422) use ($request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], $status);
            }

            ToastMagic::error($title, $message);

            return back();
        };

        $turnstileResponse = $request->input('cf-turnstile-response');

        if (!$turnstileResponse) {
            return $fail('Error', 'Verifikasi keamanan belum dilakukan.');
        }

        $verify = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'secret' => config('services.turnstile.secret_key'),
            'response' => $turnstileResponse,
            'remoteip' => $request->ip(),
        ]);

        $result = $verify->json();

        if (!($result['success'] ?? false)) {
            return $fail('Error', 'Verifikasi keamanan gagal.');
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

                return $fail(
                    'Akun Nonaktif',
                    'Akun Anda sedang dinonaktifkan. Hubungi administrator.',
                    403,
                );
            }

            // Session baru setelah login sukses — cegah session fixation.
            $request->session()->regenerate();
            ToastMagic::info('Selamat Datang', 'Anda Berhasil Masuk ' . $user->name);

            if ($request->expectsJson()) {
                return response()->json(['redirect' => route('dashboard')]);
            }

            return redirect()->route('dashboard');
        }

        return $fail('Error', 'Login Gagal Periksa Password Dan Username Anda !', 401);
    }

    public function logout(Request $request)
    {
        // Logout
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect
        ToastMagic::success('Logout Berhasil', 'Semoga Harimu Menyenangkan !');

        if ($request->expectsJson()) {
            return response()->json(['redirect' => route('login.view')]);
        }

        return redirect()->route('login.view');
    }

    /**
     * Tampilkan form permintaan tautan reset password.
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Kirim tautan reset password ke email pengguna.
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Email gagal dikirim. Silakan hubungi administrator.'], 500);
            }

            ToastMagic::error('Gagal Mengirim', 'Email gagal dikirim. Silakan hubungi administrator.');

            return back()->withInput();
        }

        if ($status === Password::RESET_LINK_SENT) {
            // Toast di-flash ke session: muncul setelah JS mengarahkan
            // browser ke halaman login.
            ToastMagic::success('Email Terkirim', 'Silakan periksa kotak masuk email Anda untuk tautan reset kata sandi.');

            if ($request->expectsJson()) {
                return response()->json(['redirect' => route('login.view')]);
            }

            return back();
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Email tidak terdaftar atau permintaan terlalu sering. Silakan coba lagi.'], 422);
        }

        ToastMagic::error('Gagal Mengirim', 'Email tidak terdaftar atau permintaan terlalu sering. Silakan coba lagi.');

        return back()->withInput();
    }

    /**
     * Tampilkan form reset password dari tautan email.
     */
    public function showResetPasswordForm(Request $request, string $token)
    {
        $email = $request->query('email');

        if (! $email) {
            ToastMagic::error('Tautan Tidak Valid', 'Silakan minta tautan reset kata sandi baru.');

            return redirect()->route('password.request');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    /**
     * Simpan password baru dari tautan reset email.
     */
    public function resetPassword(Request $request, string $token)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            [
                'email' => $request->email,
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation,
                'token' => $token,
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'is_reset_password' => false,
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            // Toast di-flash ke session: muncul setelah JS mengarahkan
            // browser ke halaman login.
            ToastMagic::success('Berhasil', 'Kata sandi berhasil direset. Silakan masuk dengan kata sandi baru.');

            if ($request->expectsJson()) {
                return response()->json(['redirect' => route('login.view')]);
            }

            return redirect()->route('login.view');
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.'], 422);
        }

        ToastMagic::error('Gagal Reset', 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.');

        return back()->withInput($request->only('email'));
    }
}
