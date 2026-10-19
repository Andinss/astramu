<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $adminRole = DB::table('roles')->where('name', 'SuperAdmin')->first();

        DB::table('users')->updateOrInsert(
            ['username' => 'Adminastramu'],
            [
                'id' => Str::uuid(),
                'role_id' => $adminRole->id,
                'name' => 'Administrator',
                'code_user' => '00012026',
                'email' => 'admin@example.com',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('@dmin@stramu2026'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        );
    }
}