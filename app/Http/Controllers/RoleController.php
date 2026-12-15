<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Modul yang tidak boleh ditampilkan sebagai pilihan hak akses di form
     * karena halamannya memang tidak ada (tidak ada controller/view).
     * 'permissions' = menu "Izin" yang sudah dihapus dari sidebar.
     */
    protected array $hiddenModules = ['permissions'];

    public function index()
    {
        $roles = Role::withCount('users')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        return view('roles.index', [
            'roles' => $roles,
            'permissionCount' => Permission::count(),
            'stats' => [
                'roles' => Role::count(),
                'active' => Role::where('is_active', true)->count(),
                'users' => User::count(),
                'grants' => DB::table('role_permissions')->count(),
            ],
        ]);
    }

    public function create()
    {
        return view('roles.create', [
            'role' => null,
            'modules' => $this->assignableModules(),
            'selected' => [],
            'generatedCode' => Role::generateSlug(),
        ]);
    }

    public function store(Request $request)
    {
        // Slug dibuat otomatis sebelum validasi; user bisa juga isi slug manual.
        if (blank($request->input('slug'))) {
            $request->merge(['slug' => Role::generateSlug()]);
        }

        $validator = $this->makeRoleValidator($request);

        if ($validator->fails()) {
            ToastMagic::error($validator->errors());

            return redirect()->route('role.create')->withInput()->withErrors($validator->errors());
        }

        $data = $validator->validated();

        $role = Role::create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'is_active' => $data['status'] === 'aktif',
        ]);

        // SuperAdmin selalu mendapat seluruh izin, terlepas dari checkbox.
        $permissions = $role->isSuperAdmin()
            ? Permission::pluck('name')->all()
            : $data['permissions'];

        $role->syncPermissions($permissions);

        ToastMagic::success('Berhasil', 'Peran "'.$role->name.'" berhasil disimpan.');

        return redirect()->route('data-role');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', [
            'role' => $role,
            'modules' => $this->assignableModules($role),
            'selected' => $role->permissions->pluck('name')->all(),
        ]);
    }

    public function update(Request $request, Role $role)
    {
        if (blank($request->input('slug'))) {
            // Di edit, slug lama tetap dipakai kalau field kosong (readonly).
            $request->merge(['slug' => $role->slug ?: Role::generateSlug()]);
        }

        $validator = $this->makeRoleValidator($request, $role);

        if ($validator->fails()) {
            ToastMagic::error($validator->errors());

            return redirect()->route('role.edit', $role)->withInput()->withErrors($validator->errors());
        }

        $data = $validator->validated();

        $role->update([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'is_active' => $data['status'] === 'aktif',
        ]);

        // SuperAdmin selalu mendapat seluruh izin.
        $permissions = ($data['name'] === 'SuperAdmin' || $role->isSuperAdmin())
            ? Permission::pluck('name')->all()
            : $data['permissions'];

        $role->syncPermissions($permissions);

        ToastMagic::success('Berhasil', 'Peran "'.$role->name.'" berhasil diperbarui.');

        return redirect()->route('data-role');
    }

    public function destroy(Request $request, Role $role)
    {
        $wantsJson = $request->expectsJson();

        if ($role->name === 'SuperAdmin') {
            $message = 'Peran SuperAdmin dilindungi dan tidak boleh dihapus.';

            if ($wantsJson) {
                return response()->json(['title' => 'Gagal Menghapus', 'message' => $message], 422);
            }

            ToastMagic::error('Gagal Menghapus', $message);

            return redirect()->route('data-role');
        }

        $userCount = $role->users()->count();

        if ($userCount > 0) {
            $message = 'Peran "'.$role->name.'" masih digunakan oleh '.$userCount.' pengguna.';

            if ($wantsJson) {
                return response()->json(['title' => 'Gagal Menghapus', 'message' => $message], 422);
            }

            ToastMagic::error('Gagal Menghapus', $message);

            return redirect()->route('data-role');
        }

        $role->dropPermissions();
        $role->delete();

        $message = 'Peran "'.$role->name.'" berhasil dihapus.';

        if ($wantsJson) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-role');
    }

    /**
     * Daftar modul yang boleh ditampilkan sebagai pilihan hak akses di form.
     * Modul yang halamannya tidak ada (mis. "Izin") dibuang agar tidak muncul.
     *
     * @return array<int, array<string, mixed>>
     */
    private function assignableModules(?Role $role = null): array
    {
        // SuperAdmin melihat & mengelola seluruh modul termasuk "Izin".
        // Peran lain tetap tidak melihat modul yang disembunyikan.
        $hidden = $role?->isSuperAdmin() ? [] : $this->hiddenModules;

        return array_values(array_filter(
            Permission::availableModules(),
            fn (array $module) => ! in_array($module['key'], $hidden, true)
        ));
    }

    private function makeRoleValidator(Request $request, ?Role $role = null): \Illuminate\Validation\Validator
    {
        $rules = [
            'name' => FieldRules::personName(100),
            'slug' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*$/',
            ],
            'description' => FieldRules::freeText(255, 2, false),
            'status' => FieldRules::enum(['aktif', 'nonaktif']),
            'permissions' => ['required', 'array', 'min:1', 'max:500'],
            'permissions.*' => [
                'required',
                'string',
                'distinct',
                Rule::in(Permission::pluck('name')->all()),
            ],
        ];

        $uniqueName = Rule::unique('roles', 'name');
        $uniqueSlug = Rule::unique('roles', 'slug');

        if ($role !== null) {
            $uniqueName->ignore($role);
            $uniqueSlug->ignore($role);
        }

        $rules['name'][] = $uniqueName;
        $rules['slug'][] = $uniqueSlug;

        $validator = Validator::make($request->all(), $rules, [
            'slug.regex' => 'Kode peran hanya boleh berisi huruf (besar/kecil), angka, dan tanda minus.',
            'permissions.required' => 'Pilih minimal satu halaman yang boleh diakses peran ini.',
            'permissions.*.in' => 'Terdapat halaman yang tidak dikenal pada daftar hak akses.',
        ]);

        return $validator;
    }
}
