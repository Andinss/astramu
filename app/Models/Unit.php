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
        return $this->hasMany(User::class,'unit_id');
    }
}
