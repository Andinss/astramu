<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    public function getRouteKeyName(): string
    {
        return 'code_unit';
    }

    protected $fillable = ['name', 'code_unit', 'description', 'is_active'];

    public function users()
    {
        return $this->hasMany(User::class, 'unit_id');
    }

    public static function generateCode(): string
    {
        $date = date('Ymd');

        $lastUnit = self::where('code_unit', 'like', 'UNT-%')
            ->orderBy('code_unit', 'desc')
            ->first();

        if ($lastUnit) {
            $lastNumber = (int) substr($lastUnit->code_unit, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "UNT-{$date}-{$nextNumber}";
    }
}