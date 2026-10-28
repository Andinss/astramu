<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class BookingInventory extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'booking_item';

    protected $fillable = [
        'booking_id',
        'inventory_id',
        'date',
        'time_start',
        'time_end',
        'notes',
        'quantity',
        'handed_by',
        'handed_at',
        'handover_image',
        'returned_at',
        'returned_by',
        'return_image',
    ];

    protected $casts = [
        'date'      => 'date',
        'handed_at' => 'datetime',
        'returned_at' => 'datetime',
        'quantity'  => 'integer',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    /**
     * Apakah baris ini sudah diserahkan ke peminjam?
     */
    public function isHandedOver(): bool
    {
        return $this->handed_at !== null;
    }

    /**
     * Apakah baris ini sudah dikembalikan?
     */
    public function isReturned(): bool
    {
        return $this->returned_at !== null;
    }
}
