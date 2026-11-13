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
            'bookings' => ['label' => 'Peminjaman', 'actions' => ['view', 'approve']],
            'my-bookings' => ['label' => 'Peminjaman Saya', 'actions' => ['view', 'create', 'edit', 'delete']],
            'schedule' => ['label' => 'Jadwal', 'actions' => ['view', 'create', 'edit', 'delete']],
            'inventories' => ['label' => 'Inventaris', 'actions' => ['view', 'create', 'edit', 'delete']],
            'supplies' => ['label' => 'Barang', 'actions' => ['view', 'create', 'edit', 'delete']],
            'my-supplies' => ['label' => 'Persediaan Saya', 'actions' => ['view']],
            'units' => ['label' => 'Unit', 'actions' => ['view', 'create', 'edit', 'delete']],
            'rooms' => ['label' => 'Ruangan', 'actions' => ['view', 'create', 'edit', 'delete']],
            'categories' => ['label' => 'Kategori', 'actions' => ['view', 'create', 'edit', 'delete']],
            'complaints' => ['label' => 'Keluhan Masuk', 'actions' => ['view', 'update']],
            'my-complaints' => ['label' => 'Pengaduan Saya', 'actions' => ['view', 'create', 'delete']],
            'users' => ['label' => 'Pengguna', 'actions' => ['view', 'create', 'edit', 'delete']],
            'roles' => ['label' => 'Peran', 'actions' => ['view', 'create', 'edit', 'delete']],
            'permissions' => ['label' => 'Izin', 'actions' => ['view', 'create', 'edit', 'delete']],
            'archives' => ['label' => 'Arsip Surat', 'actions' => ['view', 'create', 'edit', 'delete']],
            'item-requests' => ['label' => 'Permintaan Barang', 'actions' => ['view', 'create', 'edit', 'delete', 'approve', 'approve-step-1', 'approve-step-2', 'retrieve']],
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
        ];

        $permissions = [];

        foreach ($modules as $module => $config) {
            foreach ($config['actions'] as $action) {
                $permissions[] = [
                    'id' => (string) Str::uuid(),
                    'name' => $module . '.' . $action,
                    'module' => $module,
                    'display_name' => $actionLabels[$action] . ' ' . $config['label'],
                    'action' => $action . '_' . str_replace('-', '_', $module),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // Modul yang halamannya sudah dihapus/diubah namanya: buang baris
        // permission beserta tautan role-nya supaya tidak menumpuk.
        // 'penjadwalan' → digantikan 'schedule', 'facilities' → halamannya tidak ada lagi.
        $orphanIds = DB::table('permissions')
            ->whereIn('module', ['penjadwalan', 'facilities'])
            ->pluck('id');

        if ($orphanIds->isNotEmpty()) {
            DB::table('role_permissions')->whereIn('permission_id', $orphanIds)->delete();
            DB::table('permissions')->whereIn('id', $orphanIds)->delete();
        }

        // Action lama modul bookings (create/edit/delete) diganti menjadi
        // view + approve; hapus baris lama supaya tidak menumpuk.
        $orphanBookingIds = DB::table('permissions')
            ->where('module', 'bookings')
            ->whereNotIn('action', ['view_bookings', 'approve_bookings'])
            ->pluck('id');

        if ($orphanBookingIds->isNotEmpty()) {
            DB::table('role_permissions')->whereIn('permission_id', $orphanBookingIds)->delete();
            DB::table('permissions')->whereIn('id', $orphanBookingIds)->delete();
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