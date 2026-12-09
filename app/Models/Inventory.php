<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Inventory extends Model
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
        'room_id',
        'code',
        'name',
        'quantity',
        'unit',
        'category',
        'qr_token',
        'brand',
        'serial_number',
        'pic_name',
        'condition',
        'acquired_at',
        'price',
        'other_expenses',
        'acquisition_cost',
        'book_value',
        'use_life_months',
        'image_inventory',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'acquired_at' => 'date',
        'price' => 'decimal:2',
        'other_expenses' => 'decimal:2',
        'acquisition_cost' => 'decimal:2',
        'book_value' => 'decimal:2',
        'use_life_months' => 'integer',
    ];

    /** Opsi masa manfaat ekonomis (bulan => label). */
    public const USE_LIFE_OPTIONS = [
        48 => '4 Tahun (48 bulan)',
        60 => '5 Tahun (60 bulan)',
        240 => '20 Tahun (240 bulan)',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function depreciations()
    {
        return $this->hasMany(Depreciation::class)->orderBy('depreciation_date');
    }

    /**
     * Pastikan inventaris ini punya token QR. Token diisi sekali saat
     * data dibuat (dan diisi susulan untuk data lama yang masih kosong).
     */
    public function ensureQrToken(): string
    {
        if (empty($this->qr_token)) {
            $this->qr_token = (string) \Illuminate\Support\Str::uuid();
            $this->save();
        }

        return $this->qr_token;
    }

    /**
     * Path file QR tersimpan (satu file per inventaris).
     * Nama file memuat hash URL scan, sehingga QR lama otomatis dianggap
     * kedaluwarsa dan dibuat ulang ketika tujuan QR berubah.
     */
    public function qrStoragePath(): string
    {
        $version = substr(md5($this->qrScanUrl()), 0, 8);

        return 'qr-inventories/' . $this->id . '-' . $version . '.svg';
    }

    public function hasQrFile(): bool
    {
        return Storage::disk('public')->exists($this->qrStoragePath());
    }

    /**
     * Generate file QR hanya jika belum ada — panggilan berikutnya
     * kembali ke file yang sudah tersimpan tanpa regenerate ulang.
     */
    public function generateQrFile(): string
    {
        if (! $this->hasQrFile()) {
            $this->ensureQrToken();

            Storage::disk('public')->put(
                $this->qrStoragePath(),
                QrCode::size(300)->generate($this->qrScanUrl()),
            );
        }

        return Storage::disk('public')->url($this->qrStoragePath());
    }

    /**
     * URL yang di-encode ke dalam QR. Memakai kode inventaris (bukan id
     * internal), lalu browser membuka halaman informasi publik inventaris.
     */
    public function qrScanUrl(): string
    {
        return route('inventory.qr.scan', $this->code);
    }

    public static function generateCode(): string
    {
        $date = date('Ymd');
        $lastInventory = self::where('code', 'like', 'INV-%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastInventory) {

            $lastNumber = (int) substr($lastInventory->code, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "INV-{$date}-{$nextNumber}";
    }
}