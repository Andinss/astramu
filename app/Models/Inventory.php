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
        'quantity',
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
        'quantity' => 'integer',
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

    public static function generateCode(): string
    {
        $date = date('Ymd');
        $lastInventory = self::where('code', 'like', 'INV-%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastInventory) {

            $lastNumber = (int) substr($lastInventory->code, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "INV-{$date}-{$nextNumber}";
    }
}