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
            'bookings' => ['label' => 'Peminjaman', 'actions' => ['view', 'create', 'edit', 'delete', 'approve', 'export', 'import']],
            'my-bookings' => ['label' => 'Peminjaman Saya', 'actions' => ['view', 'create', 'edit', 'delete']],
            'schedule' => ['label' => 'Jadwal', 'actions' => ['view', 'create', 'edit', 'delete', 'export', 'import']],
            'inventories' => ['label' => 'Inventaris', 'actions' => ['view', 'create', 'edit', 'delete', 'export', 'import']],
            'supplies' => ['label' => 'Barang', 'actions' => ['view', 'create', 'edit', 'delete', 'export', 'import']],
            'my-supplies' => ['label' => 'Persediaan Saya', 'actions' => ['view']],
            'units' => ['label' => 'Unit', 'actions' => ['view', 'create', 'edit', 'delete']],
            'rooms' => ['label' => 'Ruangan', 'actions' => ['view', 'create', 'edit', 'delete', 'export', 'import']],
            'complaints' => ['label' => 'Keluhan Masuk', 'actions' => ['view', 'update', 'export', 'import']],
            'my-complaints' => ['label' => 'Pengaduan Saya', 'actions' => ['view', 'create', 'delete']],
            'users' => ['label' => 'Pengguna', 'actions' => ['view', 'create', 'edit', 'delete', 'export', 'import']],
            'roles' => ['label' => 'Peran', 'actions' => ['view', 'create', 'edit', 'delete']],
            'permissions' => ['label' => 'Izin', 'actions' => ['view', 'create', 'edit', 'delete']],
            'archives' => ['label' => 'Arsip Surat', 'actions' => ['view', 'create', 'edit', 'delete']],
            'item-requests' => ['label' => 'Permintaan Barang', 'actions' => ['view', 'create', 'edit', 'delete', 'approve', 'approve-step-1', 'approve-step-2', 'retrieve', 'export', 'import']],
            'my-item-requests' => ['label' => 'Pengajuan Saya', 'actions' => ['view', 'create', 'edit', 'delete']],
            'academic-periods' => ['label' => 'Tahun Ajaran', 'actions' => ['view', 'create', 'edit', 'delete']],
            'study-programs' => ['label' => 'Program Studi', 'actions' => ['view', 'create', 'edit', 'delete']],
            'log-audits' => ['label' => 'Log Audit', 'actions' => ['view']],
        ];

        $actionLabels = [
            'view' => 'Lihat',
            'create' => 'Tambah',
            'edit' => 'Ubah',
            'delete' => 'Hapus',
            'approve' => 'Approve',
            'update' => 'Tindak Lanjut',
            'approve-step-1' => 'ACC Tahap 1',
            'approve-step-2' => 'ACC Tahap 2',
            'retrieve' => 'Verifikasi Pengambilan',
            'export' => 'Export',
            'import' => 'Import',
        ];

        $permissions = [];

        foreach ($modules as $module => $config) {
            foreach ($config['actions'] as $action) {
                $permissions[] = [
                    'id' => (string) Str::uuid(),
                    'name' => $module.'.'.$action,
                    'module' => $module,
                    'display_name' => $actionLabels[$action].' '.$config['label'],
                    'action' => $action.'_'.str_replace('-', '_', $module),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        $orphanIds = DB::table('permissions')
            ->whereIn('module', ['penjadwalan'])
            ->pluck('id');

        if ($orphanIds->isNotEmpty()) {
            DB::table('role_permissions')->whereIn('permission_id', $orphanIds)->delete();
            DB::table('permissions')->whereIn('id', $orphanIds)->delete();
        }
        $orphanBookingIds = DB::table('permissions')
            ->where('module', 'bookings')
            ->whereNotIn('action', [
                'view_bookings',
                'create_bookings',
                'edit_bookings',
                'delete_bookings',
                'approve_bookings',
                'export_bookings',
                'import_bookings',
            ])
            ->pluck('id');

        if ($orphanBookingIds->isNotEmpty()) {
            DB::table('role_permissions')->whereIn('permission_id', $orphanBookingIds)->delete();
            DB::table('permissions')->whereIn('id', $orphanBookingIds)->delete();
        }

        // Modul Kategori tidak punya halaman aktif → hapus izin lama & relasinya.
        $categoryIds = DB::table('permissions')
            ->where('module', 'categories')
            ->pluck('id');

        if ($categoryIds->isNotEmpty()) {
            DB::table('role_permissions')->whereIn('permission_id', $categoryIds)->delete();
            DB::table('permissions')->whereIn('id', $categoryIds)->delete();
        }

        DB::table('permissions')->upsert(
            $permissions,
            ['action'],
            ['name', 'module', 'display_name', 'updated_at']
        );
    }
}
