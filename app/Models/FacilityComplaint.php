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

    public function statusLabel(): string
    {
        return match ($this->status) {
            'Pending'     => 'Menunggu',
            'In Progress' => 'Diproses',
            'Completed'   => 'Selesai',
            'Rejected'    => 'Ditolak',
            default       => ucfirst((string) $this->status),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'Pending'     => 'text-white bg-amber-500',
            'In Progress' => 'text-white bg-blue-600',
            'Completed'   => 'text-white bg-emerald-500',
            'Rejected'    => 'text-white bg-red-500',
            default       => 'text-white bg-slate-500',
        };
    }

    public static function generateCode(): string
    {
        $date = date('Ymd');
        
        $lastComplaint = self::where('code', 'like', 'CMP-%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastComplaint) {
            $lastNumber = (int) substr($lastComplaint->code, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "CMP-{$date}-{$nextNumber}";
    }
}