<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $modules = [
            'dashboard' => ['label' => 'Dashboard', 'actions' => ['view']],
            'bookings' => ['label' => 'Peminjaman', 'actions' => ['view', 'create', 'edit', 'delete']],
            'inventories' => ['label' => 'Inventaris', 'actions' => ['view', 'create', 'edit', 'delete']],
            'supplies' => ['label' => 'Barang', 'actions' => ['view', 'create', 'edit', 'delete']],
            'units' => ['label' => 'Unit', 'actions' => ['view', 'create', 'edit', 'delete']],
            'rooms' => ['label' => 'Ruangan', 'actions' => ['view', 'create', 'edit', 'delete']],
            'facilities' => ['label' => 'Fasilitas', 'actions' => ['view', 'create', 'edit', 'delete']],
            'categories' => ['label' => 'Kategori', 'actions' => ['view', 'create', 'edit', 'delete']],
            'complaints' => ['label' => 'Keluhan', 'actions' => ['view', 'create', 'edit', 'delete']],
            'users' => ['label' => 'Pengguna', 'actions' => ['view', 'create', 'edit', 'delete']],
            'roles' => ['label' => 'Peran', 'actions' => ['view', 'create', 'edit', 'delete']],
            'permissions' => ['label' => 'Izin', 'actions' => ['view', 'create', 'edit', 'delete']],
            'archives' => ['label' => 'Arsip Surat', 'actions' => ['view', 'create', 'edit', 'delete']],
            'item-requests' => ['label' => 'Permintaan Barang', 'actions' => ['view', 'create', 'edit', 'delete', 'approve']],
            'my-item-requests' => ['label' => 'Pengajuan Saya', 'actions' => ['view', 'create', 'edit', 'delete']],
            'log-audits' => ['label' => 'Log Audit', 'actions' => ['view']],
        ];

        $actionLabels = [
            'view' => 'Lihat',
            'create' => 'Tambah',
            'edit' => 'Ubah',
            'delete' => 'Hapus',
            'approve' => 'Approve  ',
        ];

        $permissions = [];

        foreach ($modules as $module => $config) {
            foreach ($config['actions'] as $action) {
                $permissions[] = [
                    'id' => (string) Str::uuid(),
                    'name' => $module . '.' . $action,
                    'module' => $module,
                    'display_name' => $actionLabels[$action] . ' ' . $config['label'],
                    'action' => $action . '_' . $module,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // Upsert berdasarkan kolom `action` (unique) supaya aman dijalankan
        // berulang tanpa menghasilkan baris permission duplikat.
        DB::table('permissions')->upsert(
            $permissions,
            ['action'],
            ['name', 'module', 'display_name', 'updated_at']
        );
    }
}
