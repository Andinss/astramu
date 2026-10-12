<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class FacilityRoom extends Model
{
    use HasUuids;
    
    public $incrementing = false;

    protected $keyType = 'string';
    protected $table = 'facility_rooms';

    protected $guarded = ['id'];

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class, 'facilities_id');
    }
}
