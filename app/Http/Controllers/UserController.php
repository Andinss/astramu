<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $roles= Role::all();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $units = Unit::all();
        $roles = Role::all();
        return view(
            'users.create',
            [
                'action' => route('user.store'),
                'method' => 'POST',
                'user' => null,
            ],
            compact('units', 'roles'),
        );
    }

    public function store(Request $request)
    {
        try {
            // dd($request->all());
            $data = $request->validate([
                'role_id' => 'required',
                'unit_id' => 'required',
                'name' => 'required|string|max:255',
                'code_user' => 'required|string|max:255|unique:users,code_user',
                'username' => 'required|string|max:255|unique:users,username',
                'email' => 'required|email|unique:users,email',
                'is_active' => 'required',
            ]);
            $data['is_reset_password'] = true ;
            $data['password'] = Hash::make($data['username']);
            User::create($data);

            ToastMagic::success('Success', 'Berhasil Membuat Data Pengguna !');
            return redirect()->route('data-user');
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Error', 'Gagal Membuat Data Pengguna !' . $message);
            return back()->withInput();
        }
    }

    public function edit(User $user)
    {
        $units = Unit::all();
        $roles = Role::all();
        return view(
            'users.edit',
            [
                'action' => route('user.update', $user),
                'method' => 'PUT',
                'user' => $user,
            ],
            compact('roles', 'units'),
        );
    }

    public function update(Request $request, User $user)
    {
        try {
            $rules = [
                'role_id' => 'required',
                'unit_id' => 'required',
                'name' => 'required|string|max:255',
                'code_user' => 'required|string|max:255|unique:users,code_user,' . $user->id,
                'username' => 'required|string|max:255|unique:users,username,' . $user->id,
                'email' => 'required|email|unique:users,email,' . $user->id,
                'is_active' => 'required',
            ];

            $validatedData = $request->validate($rules);
            $user->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Pengguna !');

            return redirect()->route('data-user');
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Validasi Gagal', $message);
            ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function destroy(User $user)
    {
        if ($user->name === 'Administrator') {
            ToastMagic::error('Gagal Menghapus', 'Akun Administrator dilindungi dan tidak boleh dihapus.');

            return redirect()->route('data-user');
        }
        // $userCount = User::count();
        // if ($userCount > 0) {
        //     ToastMagic::error('Gagal Menghapus', 'Pengguna "' . $user->name . '" masih digunakan oleh ' . $userCount . ' pengguna.');

        //     return redirect()->route('data-role');
        // }

        $user->delete();

        ToastMagic::success('Berhasil', 'Unit "' . $user->name . '" Berhasil Dihapus.');

        return redirect()->route('data-user');
    }

    public function toggleActive(User $user)
{
    $user->update(['is_active' => !$user->is_active]);

    ToastMagic::success(
        'Berhasil',
        'Pengguna "' . $user->name . '" berhasil ' . ($user->is_active ? 'diaktifkan' : 'dinonaktifkan') . '.'
    );

    return redirect()->route('data-user');
}
}
