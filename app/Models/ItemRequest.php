<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ItemRequest extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Gunakan kode pengajuan sebagai route key agar UUID tidak terekspos di URL.
     *
     * Kode berisi garis miring (contoh: 01/BAUK-UM/P/XI/2026), sehingga route
     * terkait wajib memakai constraint `->where('itemRequest', '.*')`.
     */
    public function getRouteKeyName(): string
    {
        return 'code';
    }

    protected $fillable = [
    'user_id',
    'unit_id',
    'code',
    'name',
    'brand',
    'spesification',
    'price',
    'total_price',
    'item_type',
    'functional',
    'quantity',
    'uom',
    'date_request',
    'date_retrieved',
    'urgency_level',
    'status',
    'reference_url',
    'reject_reason',
    'biro_approved_by',
    'biro_approved_at',
    'warek_approved_by',
    'warek_approved_at',
    'inventory_id',
];

    /** Pemilik pengajuan. */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Unit / lembaga pengaju. */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /** Approver tahap 1 (ACC pertama). */
    public function biroApprover()
    {
        return $this->belongsTo(User::class, 'biro_approved_by');
    }

    /** Approver tahap 2 (ACC kedua). */
    public function warekApprover()
    {
        return $this->belongsTo(User::class, 'warek_approved_by');
    }

    /** Data inventaris hasil pengambilan barang. */
    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    protected $casts = [
    'date_request' => 'date:Y:m:d',
    'date_retrieved' => 'date:Y:m:d',
    'biro_approved_at' => 'datetime',
    'warek_approved_at' => 'datetime',
];

    /** Bulan dalam angka Romawi untuk format kode pengajuan. */
    public const ROMAN_MONTHS = [
        1  => 'I',
        2  => 'II',
        3  => 'III',
        4  => 'IV',
        5  => 'V',
        6  => 'VI',
        7  => 'VII',
        8  => 'VIII',
        9  => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII',
    ];

    /** Kode unit tetap pada nomor surat pengajuan pengadaan. */
    public const UNIT_CODE = 'BAUK-UM';

    /**
     * Format kode: 01/BAUK-UM/P/IX/2026
     * (nomor urut per bulan)/(kode unit tetap)/(P = pengadaan)/(bulan Romawi)/(tahun)
     */
    public static function generateCode(): string
    {
        $now = now();

        $suffix = sprintf(
            '/%s/P/%s/%d',
            self::UNIT_CODE,
            self::ROMAN_MONTHS[$now->month],
            $now->year,
        );

        // Nomor urut terbesar untuk bulan + tahun yang sama.
        $lastNumber = (int) self::where('code', 'like', '%' . $suffix)
            ->get()
            ->map(fn ($request) => (int) strtok($request->code, '/'))
            ->max();

        return str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT) . $suffix;
    }

    /** Label status dalam Bahasa Indonesia untuk alur ACC dua tahap. */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'Pending'   => 'Menunggu ACC Tahap 1',
            'Approved'  => 'Di-ACC Tahap 1 — Menunggu ACC Tahap 2',
            'Rejected'  => 'Ditolak',
            'Ongoing'   => 'Disetujui — Barang Belum Diambil',
            'Completed' => 'Selesai / Diambil',
            default     => $this->status,
        };
    }

    /** Kelas warna badge status. */
    public function statusColor(): string
    {
        return match ($this->status) {
            'Pending'   => 'bg-amber-50 text-amber-800 border-amber-200',
            'Approved'  => 'bg-blue-50 text-blue-700 border-blue-200',
            'Rejected'  => 'bg-red-50 text-red-700 border-red-200',
            'Ongoing'   => 'bg-orange-50 text-orange-700 border-orange-200',
            'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default     => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }

    /**
     * Pemetaan spesifikasi pengajuan ke kategori inventaris.
     */
    public static function categoryForInventory(string $spesification): string
    {
        return match ($spesification) {
            'Elektronik', 'Komputer & Jaringan'         => 'elektronik',
            'Mebel/Furnitur'                            => 'furnitur',
            'Peralatan Laboratorium', 'Perlengkapan Medis' => 'laboratorium',
            'Kendaraan'                                 => 'kendaraan',
            default                                     => 'utilitas',
        };
    }
}
