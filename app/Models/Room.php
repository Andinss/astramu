<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    protected $fillable = ['user_id', 'code', 'name_building', 'width', 'height', 'length', 'chair_total', 'image_room', 'images', 'is_active'];

    protected $casts = [
        'images' => 'array',
    ];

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

    public function allImages(): array
    {
        $images = $this->images ?? [];
        if ($this->image_room && !in_array($this->image_room, $images, true)) {
            array_unshift($images, $this->image_room);
        }
        return array_values(array_filter($images));
    }

    public static function generateCode(): string
    {
        $date = date('Ymd');
        $lastRoom = self::where('code', 'like', 'RM-%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastRoom) {
            $lastNumber = (int) substr($lastRoom->code, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "RM-{$date}-{$nextNumber}";
    }
}