<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = ['id'];

    public function getRouteKeyName(): string
    {
        return 'booking_code';
    }

    protected $casts = [
        'date'       => 'date',
        'start_time' => 'string',
        'end_time'   => 'string',
    ];

    /**
     * Auto-generate booking_code (BK-YYYYMMDD-XXXX) saat pengajuan dibuat.
     */
    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (empty($booking->booking_code)) {
                $booking->booking_code = self::generateBookingCode();
            }
        });
    }

    public static function generateBookingCode(): string
    {
        do {
            $code = 'BK-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    // Relasi: Permohonan dimiliki oleh 1 User (Peminjam)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Permohonan memilih 1 Unit / Lembaga
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    // Relasi: Detail ruangan yang dipesan (booking_rooms)
    public function rooms()
    {
        return $this->hasMany(BookingRoom::class);
    }

    // Relasi: Detail barang/inventaris yang dipesan (booking_item)
    public function items()
    {
        return $this->hasMany(BookingInventory::class);
    }

    /**
     * Label status untuk tampilan (DB menyimpan huruf kecil).
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending'   => 'Pending',
            'approved'  => 'Approved',
            'rejected'  => 'Rejected',
            'cancelled' => 'Cancelled',
            'completed' => 'Completed',
            default     => ucfirst((string) $this->status),
        };
    }

    /**
     * Gaya badge status (konsisten dengan fitur lain).
     */
    public function statusBadgeStyle(): string
    {
        return match ($this->status) {
            'pending'   => 'bg-amber-50 text-amber-800 border-amber-200',
            'approved'  => 'bg-blue-50 text-blue-700 border-blue-200',
            'rejected'  => 'bg-red-50 text-red-700 border-red-200',
            'cancelled' => 'bg-slate-100 text-slate-600 border-slate-200',
            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default     => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }
}
