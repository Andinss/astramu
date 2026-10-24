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

    protected $fillable = ['user_id', 'code', 'name_building', 'width', 'height', 'length', 'chair_total', 'image_room', 'is_active'];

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
}
