<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Supplie extends Model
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
        'code',
        'name',
        'category',
        'brand',
        'quantity',
        'unit',
        'price',
        'acquired_at',
        'description',
        'image_supply',
    ];

    protected $casts = [
        'acquired_at' => 'date',
        'price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supplyRequests()
    {
        return $this->hasMany(SupplyRequest::class, 'supply_id')->latest();
    }

    public function transactions()
    {
        return $this->hasMany(SupplyTransaction::class, 'supply_id')->latest('transaction_date');
    }

    public function availableStock(): int
    {
        return (int) filter_var($this->quantity, FILTER_SANITIZE_NUMBER_INT);
    }

    public function hasStock(): bool
    {
        return $this->availableStock() > 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    /**
     * Terapkan stok masuk dengan harga beli tertentu → hitung moving average.
     *
     * Formula:
     *   harga_baru = ((stok_lama × harga_lama) + (qty_masuk × harga_beli)) / (stok_lama + qty_masuk)
     */
    public function applyIncomingStock(int $incomingQty, float $purchasePricePerUnit): void
    {
        $oldStock = $this->availableStock();
        $oldPrice = (float) $this->price;

        $newStock = $oldStock + $incomingQty;

        if ($newStock <= 0) {
            $newAveragePrice = $purchasePricePerUnit;
        } else {
            $newAveragePrice = (($oldStock * $oldPrice) + ($incomingQty * $purchasePricePerUnit)) / $newStock;
        }

        $this->update([
            'quantity' => (string) $newStock,
            'price' => $newAveragePrice,
        ]);
    }

    public function applyOutgoingStock(int $outgoingQty): void
    {
        $oldStock = $this->availableStock();
        $newStock = max(0, $oldStock - $outgoingQty);

        $this->update([
            'quantity' => (string) $newStock,
        ]);
    }

    public static function generateCode(): string
    {
        $date = date('Ymd');
        $lastSupply = self::where('code', 'like', 'SPL-%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastSupply) {
            $lastNumber = (int) substr($lastSupply->code, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "SPL-{$date}-{$nextNumber}";
    }
}