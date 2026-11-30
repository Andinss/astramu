<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SupplyRequest extends Model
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
        'supply_id',
        'code',
        'quantity',
        'unit',
        'price_at_request',
        'total_price',
        'status',
        'reason',
        'approved_by',
        'processed_at',
        'completed_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price_at_request' => 'decimal:2',
        'total_price' => 'decimal:2',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supply()
    {
        return $this->belongsTo(Supplie::class, 'supply_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'Pending' => 'Menunggu',
            'Ongoing' => 'Proses',
            'Completed' => 'Selesai',
            'Rejected' => 'Ditolak',
            default => $this->status,
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'Pending' => 'text-white bg-amber-500',
            'Ongoing' => 'text-white bg-blue-600',
            'Completed' => 'text-white bg-emerald-500',
            'Rejected' => 'text-white bg-red-500',
            default => 'text-white bg-slate-500',
        };
    }

    public static function generateCode(): string
    {
        $date = date('Ymd');
        
        $lastRequest = self::where('code', 'like', 'REQ-SPL-%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastRequest) {
            $lastNumber = (int) substr($lastRequest->code, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "REQ-SPL-{$date}-{$nextNumber}";
    }
}