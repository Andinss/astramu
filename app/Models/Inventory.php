<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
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
        'room_id',
        'code',
        'name',
        'category',
        'brand',
        'serial_number',
        'pic_name',
        'condition',
        'acquired_at',
        'price',
        'image_inventory',
    ];

    protected $casts = [
        'acquired_at' => 'date',
        'price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}