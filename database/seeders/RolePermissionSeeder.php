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
            'Admin Akademik' => ['dashboard', 'bookings', 'my-bookings', 'schedule', 'rooms', 'archives', 'my-item-requests', 'academic-periods', 'my-supplies'],
            'Pimpinan' => ['dashboard', 'inventories', 'supplies', 'bookings', 'my-bookings', 'schedule', 'my-complaints', 'archives', 'log-audits', 'my-item-requests', 'academic-periods', 'my-supplies'],
            'Dosen' => ['dashboard', 'my-bookings', 'my-item-requests', 'my-complaints', 'my-supplies'],
            'Auditor' => ['dashboard', 'inventories', 'my-complaints', 'log-audits', 'my-item-requests', 'my-supplies'],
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