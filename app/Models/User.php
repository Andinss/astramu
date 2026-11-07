<?php

namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ForgotPassword;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    use HasUuids;
    public $incrementing = false;

    protected $keyType = 'string';

    public function getRouteKeyName(): string
    {
        return 'code_user';
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $fillable = [
        'role_id',
        'unit_id',
        'name',
        'code_user',
        'username',
        'email',
        'password',
        'is_active', // Tambahan baru
        'is_reset_password', // Tambahan baru
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_reset_password' => 'boolean',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function archive()
    {
        return $this->hasMany(LetterArchive::class,'user_id','id');
    }
    public function room()
    {
        return $this->hasMany(Room::class, 'user_id','id');
    }
    
 

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Daftar permission yang dimiliki role user ini.
     */
    public function permissions()
    {
        return $this->role?->permissions ?? collect();
    }

    /**
     * Apakah user punya satu permission tertentu (contoh: "users.view").
     * SuperAdmin selalu dianggap punya semua permission.
     */
    public function hasPermission(string $name): bool
    {
        if ($this->role?->name === 'SuperAdmin') {
            return true;
        }

        return $this->permissions()->contains('name', $name);
    }

    /**
     * Apakah user punya salah satu dari sekian permission.
     *
     * @param  array<int, string>  $names
     */
    public function hasAnyPermission(array $names): bool
    {
        foreach ($names as $name) {
            if ($this->hasPermission($name)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Apakah user punya akses ke satu modul tertentu (untuk keperluan sidebar).
     * SuperAdmin selalu dianggap punya semua modul.
     */
    public function hasModule(string $module): bool
    {
        if ($this->role?->name === 'SuperAdmin') {
            return true;
        }

        return $this->permissions()->contains('module', $module);
    }

    /**
     * Kirim tautan reset password memakai notification kustom AstraMU.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ForgotPassword($token));
    }
}
