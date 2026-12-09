<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class NotificationService
{
    /**
     * Kirim notifikasi ke user-user yang memiliki permission tertentu.
     *
     * @param  array<int, string>  $permissions
     */
    public static function notifyByPermissions(array $permissions, Notification $notification, ?string $excludeUserId = null): void
    {
        $recipients = self::recipientsByPermissions($permissions, $excludeUserId);

        if ($recipients->isNotEmpty()) {
            try {
                NotificationFacade::send($recipients, $notification);
            } catch (\Throwable $e) {
                // Kegagalan broadcast (mis. Reverb mati) tidak boleh
                // menggagalkan aksi utama seperti approve/reject.
                report($e);
            }
        }
    }

    /**
     * Kirim notifikasi ke satu user (pemilik record).
     */
    public static function notifyUser(?User $user, Notification $notification, ?string $excludeUserId = null): void
    {
        if (! $user || ! $user->is_active) {
            return;
        }

        if ($excludeUserId && $user->id === $excludeUserId) {
            return;
        }

        try {
            $user->notify($notification);
        } catch (\Throwable $e) {
            // Notifikasi database tetap diutamakan; kegagalan siaran real-time
            // cukup dicatat tanpa membatalkan proses utama.
            report($e);
        }
    }

    /**
     * Ambil user aktif penerima berdasarkan permission RBAC.
     *
     * @param  array<int, string>  $permissions
     * @return Collection<int, User>
     */
    public static function recipientsByPermissions(array $permissions, ?string $excludeUserId = null): Collection
    {
        return User::query()
            ->where('is_active', true)
            ->when($excludeUserId, fn ($query) => $query->where('id', '!=', $excludeUserId))
            ->whereHas('role', function ($query) use ($permissions) {
                $query->where('name', 'SuperAdmin')
                    ->orWhereHas('permissions', function ($permQuery) use ($permissions) {
                        $permQuery->whereIn('name', $permissions);
                    });
            })
            ->get();
    }
}
