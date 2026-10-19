<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ItemRequest extends Model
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
    'code',
    'spesification',
    'price',
    'total_price',
    'item_type',
    'functional',
    'quantity',
    'uom',
    'date_request',
    'date_retrieved',
    'urgency_level',
    'status',
    'reference_url',
    'reject_reason',
];

    /** Pemilik pengajuan. */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Unit / lembaga pengaju. */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    protected $casts = [
    'date_request' => 'date:Y:m:d',
    'date_retrieved' => 'date:Y:m:d',
];
}
