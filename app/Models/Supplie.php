<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Supplie extends Model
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
        'code',
        'name',
        'category',
        'brand',
        'quantity',
        'unit',
        'price',
        'acquired_at',
        'description',
        'image_supply',
    ];

    protected $casts = [
        'acquired_at' => 'date',
        'price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}