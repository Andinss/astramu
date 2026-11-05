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
            'Pending' => 'bg-amber-50 text-amber-800 border-amber-200',
            'Ongoing' => 'bg-blue-50 text-blue-700 border-blue-200',
            'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-50 text-slate-700 border-slate-200',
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