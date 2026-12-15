<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Room extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    protected $fillable = [
        'user_id',
        'building',
        'type_code',
        'number',
        'code',
        'width',
        'height',
        'length',
        'chair_total',
        'image_room',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'number' => 'integer',
    ];

    /** Label tipe ruangan berdasarkan kode tipe. */
    public const TYPE_LABELS = [
        '1' => 'Ruang Kelas',
        'R' => 'Ruang Rektor',
        '3' => 'Ruang Fakultas',
        '4' => 'Ruang Laboratorium',
    ];

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->type_code] ?? ($this->type_code ?: '-');
    }

    protected static function booted(): void
    {
        // Saat membuat ruangan baru: isi nomor urut + kode otomatis.
        static::creating(function (Room $room) {
            if (blank($room->building) || blank($room->type_code)) {
                return;
            }

            if (blank($room->number)) {
                $room->number = static::nextNumber($room->building, $room->type_code);
            }

            if (blank($room->code)) {
                $room->code = static::formatCode(
                    $room->building,
                    $room->type_code,
                    (int) $room->number,
                );
            }
        });

        // Saat gedung/tipe diubah: hitung ulang nomor + kode dari kombinasi baru.
        // where('id', '!=', ...) mencegah ruangan ini ikut terhitung sebagai max.
        static::updating(function (Room $room) {
            if (! $room->isDirty(['building', 'type_code'])) {
                return;
            }

            $room->number = static::nextNumber(
                $room->building,
                $room->type_code,
                $room->getKey(),
            );

            $room->code = static::formatCode(
                $room->building,
                $room->type_code,
                (int) $room->number,
            );
        });
    }

    /**
     * Ambil nomor berikutnya untuk kombinasi building + type_code.
     *
     * lockForUpdate() menahan baris terakhir sampai transaksi selesai, sehingga
     * dua request bersamaan tidak mendapat nomor yang sama. Unique composite
     * ['building', 'type_code', 'number'] menjadi pengaman terakhir.
     */
    protected static function nextNumber(string $building, string $typeCode, ?string $excludeId = null): int
    {
        return DB::transaction(function () use ($building, $typeCode, $excludeId) {
            $query = static::query()
                ->where('building', $building)
                ->where('type_code', $typeCode);

            if ($excludeId !== null) {
                $query->where('id', '!=', $excludeId);
            }

            // orderByDesc + lockForUpdate dipakai agar kompatibel dengan PostgreSQL
            // (FOR UPDATE tidak boleh digabung langsung dengan fungsi agregat MAX).
            $lastRoom = $query
                ->orderByDesc('number')
                ->lockForUpdate()
                ->first();

            return $lastRoom ? ((int) $lastRoom->number) + 1 : 1;
        });
    }

    /**
     * Format kode: {building}{type_code}{number 2 digit}.
     */
    protected static function formatCode(string $building, string $typeCode, int $number): string
    {
        return $building . $typeCode . str_pad((string) $number, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Kode pratinjau untuk form (endpoint rooms/preview-code).
     * Prefix building & type_code selalu berasal dari parameter (value select),
     * bukan hardcode di backend.
     */
    public static function generateCode(string $building, string $typeCode): string
    {
        $nextNumber = static::nextNumber($building, $typeCode);

        return static::formatCode($building, $typeCode, $nextNumber);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class, 'room_id');
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_rooms', 'room_id', 'booking_id');
    }

    /**
     * Semua foto ruangan. Kolom image_room menyimpan JSON array path foto.
     *
     * @return array<int, string>
     */
    public function allImages(): array
    {
        $images = $this->image_room ?? [];

        if (is_string($images)) {
            $images = json_decode($images, true) ?: [];
        }

        return array_values(array_filter((array) $images));
    }
}
