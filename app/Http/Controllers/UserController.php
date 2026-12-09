<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Exports\UserTemplateExport;
use App\Imports\UsersImport;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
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
                'role_id' => ['required', 'integer', 'exists:roles,id'],
                'unit_id' => ['required', 'uuid', 'exists:units,id'],
                'name' => FieldRules::personName(100),
                'code_user' => FieldRules::code('users', 'code_user', null, 50),
                'username' => array_merge(FieldRules::username(), [Rule::unique('users', 'username')]),
                'email' => array_merge(FieldRules::email(), [Rule::unique('users', 'email')]),
                'is_active' => ['required', 'boolean'],
            ]);
            $data['is_reset_password'] = true;
            $data['password'] = Hash::make($data['username']);
            User::create($data);

            ToastMagic::success('Success', 'Berhasil Membuat Data Pengguna !');

            return redirect()->route('data-user');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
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
                'role_id' => ['required', 'integer', 'exists:roles,id'],
                'unit_id' => ['required', 'uuid', 'exists:units,id'],
                'name' => FieldRules::personName(100),
                'code_user' => FieldRules::code('users', 'code_user', $user->id, 50),
                'username' => array_merge(FieldRules::username(), [Rule::unique('users', 'username')->ignore($user->id)]),
                'email' => array_merge(FieldRules::email(), [Rule::unique('users', 'email')->ignore($user->id)]),
                'is_active' => ['required', 'boolean'],
            ];

            $validatedData = $request->validate($rules);
            $user->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Pengguna !');

            return redirect()->route('data-user');
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function destroy(Request $request, User $user)
    {
        $wantsJson = $request->expectsJson();

        if ($user->name === 'Administrator') {
            $message = 'Akun Administrator dilindungi dan tidak boleh dihapus.';

            if ($wantsJson) {
                return response()->json(['title' => 'Gagal Menghapus', 'message' => $message], 422);
            }

            ToastMagic::error('Gagal Menghapus', $message);

            return redirect()->route('data-user');
        }
        // $userCount = User::count();
        // if ($userCount > 0) {
        //     ToastMagic::error('Gagal Menghapus', 'Pengguna "' . $user->name . '" masih digunakan oleh ' . $userCount . ' pengguna.');

        //     return redirect()->route('data-role');
        // }

        $name = $user->name;
        $user->delete();

        $message = 'Pengguna "'.$name.'" berhasil dihapus.';

        if ($wantsJson) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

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
        $request->validate(['import_file' => FieldRules::importFile()]);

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
