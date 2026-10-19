<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class FacilityComplaint extends Model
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
        'unit_id',
        'room_id',
        'code',
        'message_user',
        'message_admin',
        'status',
        'image_complaint',
        'image_response',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}