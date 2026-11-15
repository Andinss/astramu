<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class StudyProgram extends Model
{
     use HasFactory, HasUuids;

    /**
     * Nama tabel yang terhubung dengan model.
     * Jika nama model 'StudyProgram', Laravel otomatis mendeteksi 'study_programs'.
     * Baris ini opsional, tapi ditulis eksplisit untuk memastikan.
     */
    protected $table = 'study_programs';

    /**
     * Atribut yang dapat diisi secara massal (mass assignment).
     * Sesuaikan dengan input yang ada di form.
     */
    protected $fillable = [
        'unit_id',
        'name',
        'code',
        'semester',
        'is_active',
    ];

    /**
     * Casting atribut ke tipe data tertentu.
     * Memastikan 'is_active' selalu mengembalikan boolean (true/false), bukan 1/0.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'semester' => 'integer',
    ];

    /**
     * Relasi ke Model Unit (Fakultas/Lembaga).
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}
