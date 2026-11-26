<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Role extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Route model binding memakai slug peran, bukan uuid.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    protected static function booted(): void
    {
        static::creating(function (Role $role) {
            // Slug auto kalau kosong (kode peran tidak dipakai lagi — cukup slug).
            if (blank($role->slug)) {
                $role->slug = static::generateSlug();
            }
        });
    }

    /**
     * Generate slug peran dengan konsep yang sama seperti kode unit:
     * RL-YYYYMMDD-NNNN (contoh: RL-20261126-0001).
     */
    public static function generateSlug(): string
    {
        $date = date('Ymd');

        $lastRole = static::query()
            ->where('slug', 'like', 'RL-%')
            ->orderBy('slug', 'desc')
            ->first();

        if ($lastRole) {
            $lastNumber = (int) substr($lastRole->slug, -4);
            $nextNumber = str_pad((string) ($lastNumber + 1), 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "RL-{$date}-{$nextNumber}";
    }

    /**
     * Pengguna yang menggunakan peran ini.
     */
    public function user()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Alias baru dari relation user() agar penamaannya konsisten (users_count, dll).
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id');
    }

    /**
     * Apakah peran ini adalah SuperAdmin (selalu mendapatkan semua izin).
     */
    public function isSuperAdmin(): bool
    {
        return $this->name === 'SuperAdmin';
    }

    /**
     * Daftar modul/halaman yang boleh diakses peran ini.
     *
     * @return array<int, string>
     */
    public function modules(): array
    {
        return $this->permissions->pluck('module')->unique()->values()->all();
    }

    /**
     * Ganti seluruh hak akses peran berdasarkan daftar permission
     * (format "modul.aksi", contoh: bookings.create, inventories.view).
     *
     * Pivot role_permissions memakai uuid sebagai primary key tanpa default,
     * sehingga id dibuat manual mengikuti pola yang dipakai di seeder.
     *
     * @param  array<int, string>  $permissionNames
     */
    public function syncPermissions(array $permissionNames): void
    {
        $permissionIds = Permission::whereIn('name', $permissionNames)->pluck('id')->all();

        DB::table('role_permissions')->where('role_id', $this->id)->delete();

        if (empty($permissionIds)) {
            $this->unsetRelation('permissions');

            return;
        }

        $now = Carbon::now();

        DB::table('role_permissions')->insert(
            array_map(fn (string $permissionId) => [
                'id' => (string) Str::uuid(),
                'role_id' => $this->id,
                'permission_id' => $permissionId,
                'created_at' => $now,
                'updated_at' => $now,
            ], $permissionIds)
        );

        $this->unsetRelation('permissions');
    }

    public function dropPermissions(): void
    {
        DB::table('role_permissions')->where('role_id', $this->id)->delete();

        $this->unsetRelation('permissions');
    }
}
