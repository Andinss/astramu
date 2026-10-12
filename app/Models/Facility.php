<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['user_id','name', 'description','image_facility','code','quantity','merk','is_active'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

     public function room()
    {
        return $this->belongsToMany(Room::class, 'facility_rooms', 'facilities_id', 'room_id')
            ->withPivot('quantity');
    }

    public function facilityrooms()
    {
        return $this->hasMany(FacilityRoom::class, 'facilities_id');
    }
}
