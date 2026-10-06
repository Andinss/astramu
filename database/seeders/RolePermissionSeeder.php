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
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = DB::table('roles')->where('name', 'SuperAdmin')->first();

        if (!$adminRole) {
            return;
        }

        $now = Carbon::now();
        $assignments = [];

        foreach (DB::table('permissions')->pluck('id') as $permissionId) {
            $assignments[] = [
                'id' => (string) Str::uuid(),
                'role_id' => $adminRole->id,
                'permission_id' => $permissionId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('role_permissions')->insert($assignments);
    }
}
