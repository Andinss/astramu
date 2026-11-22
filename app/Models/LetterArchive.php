<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LetterArchive extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
    'user_id',
    'letter_number',
    'letter_title',
    'letter_type',
    'date_archive',
    'letter_file',
];

protected $casts = [
    'date_archive' => 'date:Y:m:d',
];


    public function getRouteKey(): string
    {
        $normalized = preg_replace('/[^A-Za-z0-9]+/', '-', (string) $this->letter_number);

        return mb_strtolower(trim((string) $normalized, '-'));
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        return static::query()
            ->whereRaw("trim(lower(regexp_replace(letter_number, '[^A-Za-z0-9]+', '-', 'g')), '-') = ?", [$value])
            ->first();
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
