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
    'date_archive',
    'letter_file',
];

protected $casts = [
    'date_archive' => 'date:Y:m:d',
];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
