<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ResetController extends Controller
{
  public function index()
    {


        return view('auth.reset-password');
    }

    public function update(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'password_baru' => 'required|string|min:8|confirmed',
        ]);
        
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->password = Hash::make($request->password_baru);
        $user->is_reset_password = false;
        $user->save();

        $role = $user->role->nama_role;

        switch ($role) {
            case 'pengelola':
                Alert::success('Success', 'Selamat Datang '.$user->username)->showConfirmButton('OK', '#344CB7');

                return redirect()->route('home');

            case 'guru wali':
                Alert::success('Success', 'Selamat Datang Guru '.$user->Guru->nama_guru)->showConfirmButton('OK', '#344CB7');

                return redirect()->route('home');

            case 'guru piket':
                Alert::success('Success', 'Selamat Datang Guru Piket '.$user->Guru->nama_guru)->showConfirmButton('OK', '#344CB7');

                return redirect()->route('home');

            case 'siswa':
                Alert::success('Success', 'Selamat Datang '.$user->Siswa->nama_siswa)->showConfirmButton('OK', '#344CB7');

                return redirect()->route('home-siswa');

            default:
                Auth::logout();
                Alert::error('Error', 'Akun tidak dikenali')->showConfirmButton('OK', '#344CB7');

                return redirect()->route('login');
        }
    }
}
