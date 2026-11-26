<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Exports\UserTemplateExport;
use App\Imports\UsersImport;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $roles = Role::all();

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
            $data['is_reset_password'] = true;
            $data['password'] = Hash::make($data['username']);
            User::create($data);

            ToastMagic::success('Success', 'Berhasil Membuat Data Pengguna !');

            return redirect()->route('data-user');
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Error', 'Gagal Membuat Data Pengguna !'.$message);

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
                'code_user' => 'required|string|max:255|unique:users,code_user,'.$user->id,
                'username' => 'required|string|max:255|unique:users,username,'.$user->id,
                'email' => 'required|email|unique:users,email,'.$user->id,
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

        ToastMagic::success('Berhasil', 'Unit "'.$user->name.'" Berhasil Dihapus.');

        return redirect()->route('data-user');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => ! $user->is_active]);

        ToastMagic::success(
            'Berhasil',
            'Pengguna "'.$user->name.'" berhasil '.($user->is_active ? 'diaktifkan' : 'dinonaktifkan').'.'
        );

        return redirect()->route('data-user');
    }

    /**
     * Export pengguna — Excel (Unduh) atau halaman cetak/PDF.
     * Role & unit ditulis memakai kode (role.slug / unit.code_unit).
     */
    public function export(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $users = $this->baseUserQuery($request)->get()->sortBy('code_user')->values();

        if (($request->input('export_format') ?? 'pdf') === 'pdf') {
            return response()->view('users.print', $this->printContext($request, $users));
        }

        return Excel::download(new UsersExport($users), 'pengguna-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Unduh template Excel impor pengguna.
     */
    public function template()
    {
        $exampleRow = [
            '', // KODE_PENGGUNA — kosong, sistem generate otomatis USR-YYYYMMDD-NNNN
            'Ahmad Fauzan', // NAMA
            'ahmad_fauzan', // USERNAME
            'ahmad.fauzan@astramu.ac.id', // EMAIL
            Role::query()->where('is_active', true)->orderBy('slug')->value('slug') ?? Role::generateSlug(), // ROLE
            Unit::query()->where('is_active', true)->orderBy('code_unit')->value('code_unit') ?? 'UNT-20261126-0001', // UNIT
            'Aktif', // STATUS
        ];

        return Excel::download(new UserTemplateExport($exampleRow), 'template-import-pengguna.xlsx');
    }

    /**
     * Halaman cetak pengguna (dipakai Export PDF).
     */
    public function print(Request $request)
    {
        $users = $this->baseUserQuery($request)->get()->sortBy('code_user')->values();

        return response()->view('users.print', $this->printContext($request, $users));
    }

    /**
     * Import pengguna dari Excel/CSV — kolom ROLE & UNIT memakai kode.
     */
    public function import(Request $request)
    {
        $request->validate(['import_file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:2048']]);

        $import = new UsersImport;
        Excel::import($import, $request->file('import_file'));

        $errorCount = count($import->errors);

        if ($errorCount > 0) {
            $errors = array_slice($import->errors, 0, 5);
            $message = "Berhasil diimpor: {$import->imported} baris. Gagal: {$errorCount} baris.";
            if ($errorCount > count($errors)) {
                $message .= "\n...dan ".($errorCount - count($errors)).' baris lainnya.';
            }
            $message .= "\n".implode("\n", $errors);
            ToastMagic::warning('Import Pengguna', $message);
        } else {
            ToastMagic::success('Berhasil', "Berhasil diimpor {$import->imported} baris pengguna.");
        }

        return redirect()->route('data-user');
    }

    /**
     * Query dasar pengguna yang dipakai export & print.
     */
    private function baseUserQuery(Request $request): Builder
    {
        $role = $request->input('role');
        $status = $request->input('status');

        return User::query()
            ->with(['role', 'unit'])
            ->when($role, fn ($query) => $query->whereHas('role', fn ($q) => $q->where('slug', $role)))
            ->when($status !== null && $status !== '', fn ($query) => $query->where('is_active', (bool) $status));
    }

    /**
     * Data view halaman cetak pengguna.
     */
    private function printContext(Request $request, Collection $users): array
    {
        $roleCode = $request->input('role');
        $status = $request->input('status');

        return [
            'users' => $users,
            'roleFilter' => $roleCode ? Role::where('slug', $roleCode)->first() : null,
            'statusLabel' => $status === null || $status === '' ? null : ((bool) $status ? 'Aktif' : 'Nonaktif'),
        ];
    }
}
