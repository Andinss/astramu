<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class BookingRoom extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'booking_rooms';

    protected $fillable = [
        'booking_id',
        'room_id',
        'date',
        'time_start',
        'time_end',
        'notes',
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
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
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
