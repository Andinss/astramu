<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'module',
        'display_name',
        'action',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public const MODULE_META = [
        'dashboard' => [
            'label' => 'Dashboard',
            'icon' => 'ri-dashboard-line',
            'description' => 'Halaman utama & ringkasan',
        ],
        'inventories' => [
            'label' => 'Inventaris',
            'icon' => 'ri-archive-2-line',
            'description' => 'Kelola data aset & barang',
        ],
        'supplies' => [
            'label' => 'Persediaan',
            'icon' => 'ri-stack-line',
            'description' => 'Stok & kategori barang',
        ],
        'item-requests' => [
            'label' => 'Pengajuan Barang',
            'icon' => 'ri-shopping-cart-2-line',
            'description' => 'Permintaan pengadaan barang',
        ],
        'my-item-requests' => [
            'label' => 'Pengajuan Saya',
            'icon' => 'ri-file-list-3-line',
            'description' => 'Pengajuan kebutuhan barang oleh pengguna',
        ],
        'bookings' => [
            'label' => 'Peminjaman',
            'icon' => 'ri-calendar-line',
            'description' => 'Peminjaman ruang & alat',
        ],
        'my-bookings' => [
            'label' => 'Peminjaman Saya',
            'icon' => 'ri-calendar-check-line',
            'description' => 'Peminjaman ruang & alat oleh pengguna',
        ],
        'schedule' => [
            'label' => 'Jadwal',
            'icon' => 'ri-calendar-todo-line',
            'description' => 'Jadwal kuliah per tahun ajaran',
        ],
        'academic-periods' => [
            'label' => 'Tahun Ajaran',
            'icon' => 'ri-calendar-2-line',
            'description' => 'Periode / tahun ajaran akademik',
        ],
        'study-programs' => [
            'label' => 'Program Studi',
            'icon' => 'ri-graduation-cap-line',
            'description' => 'Data program studi per fakultas',
        ],
        'rooms' => [
            'label' => 'Ruangan',
            'icon' => 'ri-door-open-line',
            'description' => 'Data gedung & ruangan',
        ],
        'complaints' => [
            'label' => 'Keluhan',
            'icon' => 'ri-error-warning-line',
            'description' => 'Pengaduan & perbaikan sarpras',
        ],
        'my-complaints' => [
            'label' => 'Pengaduan Saya',
            'icon' => 'ri-file-list-3-line',
            'description' => 'Pengaduan kerusakan sarana oleh pengguna',
        ],
        'archives' => [
            'label' => 'Arsip Surat',
            'icon' => 'ri-mail-check-line',
            'description' => 'Dokumen & surat kampus',
        ],
        'categories' => [
            'label' => 'Kategori',
            'icon' => 'ri-list-check-2',
            'description' => 'Kategori aset & barang',
        ],
        'units' => [
            'label' => 'Unit / Lembaga',
            'icon' => 'ri-building-line',
            'description' => 'Struktur unit organisasi',
        ],
        'users' => [
            'label' => 'Pengguna',
            'icon' => 'ri-group-line',
            'description' => 'Akun pengguna sistem',
        ],
        'roles' => [
            'label' => 'Hak Akses',
            'icon' => 'ri-shield-user-line',
            'description' => 'Peran & hak akses',
        ],
        'permissions' => [
            'label' => 'Izin',
            'icon' => 'ri-lock-password-line',
            'description' => 'Izin akses sistem',
        ],
        'log-audits' => [
            'label' => 'Log Audit',
            'icon' => 'ri-history-line',
            'description' => 'Riwayat aktivitas sistem',
        ],
    ];

    /**
     * Label pendek untuk tiap jenis aksi (dipakai pada checkbox hak akses).
     */
    public const ACTION_LABELS = [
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

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions', 'permission_id', 'role_id');
    }

    /**
     * Metadata tampilan sebuah modul (dengan fallback untuk modul baru).
     */
    public static function moduleMeta(string $module): array
    {
        return self::MODULE_META[$module] ?? [
            'label' => ucfirst(str_replace(['-', '_'], ' ', $module)),
            'icon' => 'ri-apps-2-line',
            'description' => 'Modul '.$module,
        ];
    }

    /**
     * Label pendek untuk sebuah jenis aksi.
     */
    public static function actionLabel(string $action): string
    {
        return self::ACTION_LABELS[$action] ?? ucfirst($action);
    }

    /**
     * Seluruh modul yang tersedia di tabel permissions, diurutkan sesuai
     * urutan MODULE_META lalu diikuti modul baru yang belum terdaftar.
     * Setiap modul dilengkapi daftar aksi (Lihat/Tambah/Ubah/Hapus/Approve)
     * yang bisa dipilih peran.
     *
     * @return array<int, array{key: string, label: string, icon: string, description: string, actions: array<int, array{name: string, action: string, label: string}>}>
     */
    public static function availableModules(): array
    {
        $permissions = static::orderBy('module')
            ->get();

        $order = array_flip(array_keys(self::ACTION_LABELS));

        // Nama permission berformat "{module}.{action}", sedangkan kolom
        // `action` berformat "{action}_{module}". Untuk label & urutan kita
        // butuh aksi pendeknya saja (mis. "export", "view").
        $actionKey = static function (Permission $permission): string {
            $parts = explode('.', $permission->name, 2);

            return $parts[1] ?? $permission->action;
        };

        $grouped = [];

        foreach (array_keys(self::MODULE_META) as $module) {
            $grouped[$module] = [];
        }

        foreach ($permissions as $permission) {
            if (! isset($grouped[$permission->module])) {
                $grouped[$permission->module] = [];
            }

            $grouped[$permission->module][] = $permission;
        }

        $modules = [];

        foreach ($grouped as $module => $rows) {
            if (empty($rows)) {
                continue;
            }

            $actions = collect($rows)
                ->sortBy(fn ($p) => $order[$actionKey($p)] ?? 999)
                ->map(fn ($p) => [
                    'name' => $p->name,
                    'action' => $actionKey($p),
                    'label' => self::actionLabel($actionKey($p)),
                ])
                ->values()
                ->all();

            $meta = self::moduleMeta($module);

            $modules[] = [
                'key' => $module,
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'description' => $meta['description'],
                'actions' => $actions,
            ];
        }

        return $modules;
    }

    /**
     * Jumlah total modul/halaman yang tersedia pada sistem.
     */
    public static function moduleCount(): int
    {
        return static::distinct()->count('module');
    }
}
