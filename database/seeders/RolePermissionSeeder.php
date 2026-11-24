<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Atur ulang hak akses tiap peran berdasarkan daftar modul.
     * Seeder ini aman dijalankan ulang (hapus lalu insert ulang).
     */
    public function run(): void
    {
        // Modul khusus user (tidak boleh diberikan ke SuperAdmin via null)
        $userOnlyModules = ['my-complaints', 'my-bookings', 'my-supplies'];

        $assignments = [
            'SuperAdmin' => null, // Semua modul (kecuali user-only)
            'Admin Sarpras' => ['dashboard', 'inventories', 'supplies', 'bookings', 'my-bookings', 'complaints', 'item-requests', 'my-item-requests'],
            'Admin Akademik' => ['dashboard', 'bookings', 'my-bookings', 'schedule', 'rooms', 'archives', 'my-item-requests', 'academic-periods', 'study-programs', 'my-supplies'],
            'Pimpinan' => ['dashboard', 'inventories', 'supplies', 'bookings', 'my-bookings', 'schedule', 'my-complaints', 'archives', 'log-audits', 'item-requests', 'my-item-requests', 'academic-periods', 'study-programs', 'my-supplies'],
            'Dosen' => ['dashboard', 'my-bookings', 'my-item-requests', 'my-complaints', 'my-supplies'],
            'Auditor' => ['dashboard', 'inventories', 'my-complaints', 'log-audits', 'my-item-requests', 'my-supplies'],
        ];

        // Pembatasan aksi per modul untuk role tertentu (null = semua aksi modul).
        // ACC tahap 2 (Warek / Rektorat) tidak diberikan ke Admin Sarpras.
        $moduleActionLimits = [
            'Admin Sarpras' => [
                'item-requests' => ['view', 'create', 'edit', 'delete', 'approve', 'approve-step-1', 'retrieve'],
            ],
            'Pimpinan' => [
                'item-requests' => ['view', 'approve-step-2'],
                'study-programs' => ['view'],
            ],
        ];

        $now = Carbon::now();

        foreach ($assignments as $roleName => $modules) {
            $role = DB::table('roles')->where('name', $roleName)->first();

            if (! $role) {
                continue;
            }

            $permissionQuery = DB::table('permissions');

            if ($modules === null) {
                $permissions = $permissionQuery->whereNotIn('module', $userOnlyModules)->get();
            } else {
                $permissions = $permissionQuery->whereIn('module', $modules)->get();
            }

            // Export/Import bersifat opt-in: jangan diberikan otomatis ke role.
            // Admin mencentangnya manual di halaman Role sesuai kebutuhan.
            $permissions = $permissions->reject(function ($permission) {
                $action = Str::before($permission->action, '_');

                return in_array($action, ['export', 'import'], true);
            });

            // Terapkan pembatasan aksi per modul bila ada.
            $allowedActions = $moduleActionLimits[$roleName] ?? [];

            if ($allowedActions !== []) {
                $permissions = $permissions->filter(function ($permission) use ($allowedActions) {
                    $limit = $allowedActions[$permission->module] ?? null;

                    if ($limit === null) {
                        return true;
                    }

                    // Permission DB memakai format aksi "view_item-requests"-style:
                    // {action}_{module_dengan_underscore}.
                    $allowedActionNames = array_map(
                        fn ($action) => $action.'_'.str_replace('-', '_', $permission->module),
                        $limit,
                    );

                    return in_array($permission->action, $allowedActionNames, true);
                });
            }

            DB::table('role_permissions')->where('role_id', $role->id)->delete();

            $rows = [];

            foreach ($permissions as $permission) {
                $rows[] = [
                    'id' => (string) Str::uuid(),
                    'role_id' => $role->id,
                    'permission_id' => $permission->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (! empty($rows)) {
                DB::table('role_permissions')->insert($rows);
            }
        }
    }
}
