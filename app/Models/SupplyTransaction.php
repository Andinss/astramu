<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SupplyTransaction extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'supply_transaction';

    protected $fillable = [
        'supply_id',
        'transaction_type',
        'quantity',
        'reserve_price',
        'total_price',
        'description',
        'transaction_date',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'reserve_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function supply()
    {
        return $this->belongsTo(Supplie::class, 'supply_id');
    }

    public function typeLabel(): string
    {
        return $this->transaction_type === 'in' ? 'Stok Masuk' : 'Stok Keluar';
    }

    public function typeColor(): string
    {
        return $this->transaction_type === 'in'
            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
            : 'bg-rose-50 text-rose-700 border-rose-200';
    }
}