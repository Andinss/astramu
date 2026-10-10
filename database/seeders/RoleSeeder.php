<?php

namespace Database\Seeders;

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
        $roles = [
            [
                'name' => 'SuperAdmin',
                'slug' => 'super-admin',
                     'description' => 'Super Administrator AstraMU',
                'is_active' => true,
            ],
            [
                'name' => 'Admin Sarpras',
                'slug' => 'admin-sarpras',
                
                     'description' => 'Pengelola Sarana & Prasarana',
                'is_active' => true,
            ],
            [
                'name' => 'Admin Akademik',
                'slug' => 'admin-akademik',
                  'description' => 'Pengelola Akademik & Arsip Surat',
                'is_active' => true,
            ],
            [
                'name' => 'Pimpinan',
                'slug' => 'pimpinan',
                   'description' => 'Rektorat & Wakil Rektor',
                'is_active' => true,
            ],
            [
                'name' => 'Dosen',
                'slug' => 'dosen',
                    'description' => 'Tenaga Pengajar',
                'is_active' => true,
            ],
            [
                'name' => 'Auditor',
                'slug' => 'auditor',
                   'description' => 'Audit Internal & Verifikasi Aset',
                'is_active' => false,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }
    }
}