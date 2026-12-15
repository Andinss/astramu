<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Contoh data peran sesuai struktur halaman "Hak Akses & Peran".
     * Seeder ini aman dijalankan ulang (updateOrCreate berdasarkan nama).
     */
    public function run(): void
    {
        // Hanya SuperAdmin yang di-seed — role lain (Admin Sarpras, Admin
        // Akademik, Pimpinan, Dosen, Auditor) sesuaikan dari process manual.
        $roles = [
            [
                'name' => 'SuperAdmin',
                'description' => 'Super Administrator AstraMU',
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            // firstOrCreate: slug hanya dibuat sekali, tidak berubah saat seeder
            // dijalankan ulang (konsep sama seperti kode unit).
            $saved = Role::firstOrCreate(
                ['name' => $role['name']],
                [
                    'slug' => Role::generateSlug(),
                    'description' => $role['description'],
                    'is_active' => $role['is_active'],
                ]
            );

            // SuperAdmin selalu memiliki seluruh izin (90).
            if ($saved->isSuperAdmin()) {
                $saved->syncPermissions(Permission::pluck('name')->all());
            }
        }
    }
}
