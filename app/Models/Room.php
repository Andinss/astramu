<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Room extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['user_id', 'code', 'name_building', 'width', 'height', 'chair_total', 'image_room', 'is_active'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'facility_rooms', 'room_id', 'facilities_id')
            ->withPivot('quantity');
    }

    /**
     * Ganti seluruh fasilitas ruangan ini berdasarkan daftar id fasilitas.
     *
     * Pivot facility_rooms memakai uuid sebagai primary key tanpa default,
     * sehingga id dibuat manual mengikuti pola yang dipakai di
     * Role::syncPermissions() dan seeder. Method sync() bawaan Laravel tidak
     * mengisi kolom id sehingga akan gagal not-null.
     *
     * @param  array<int, string>  $facilityIds
     */
    public function syncFacilities(array $facilityIds): void
    {
        DB::table('facility_rooms')->where('room_id', $this->id)->delete();

        if (empty($facilityIds)) {
            $this->unsetRelation('facilities');

            return;
        }

        $now = Carbon::now();

        DB::table('facility_rooms')->insert(
            array_map(fn (string $facilityId) => [
                'id' => (string) Str::uuid(),
                'room_id' => $this->id,
                'facilities_id' => $facilityId,
                'quantity' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ], array_values($facilityIds))
        );

        $this->unsetRelation('facilities');
    }

    public function facilityrooms()
    {
        return $this->hasMany(FacilityRoom::class, 'room_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
