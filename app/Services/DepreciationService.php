<?php

namespace App\Services;

use App\Models\Depreciation;
use App\Models\Inventory;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Perhitungan penyusutan garis lurus (straight-line).
 *
 * Satu periode = satu bulan. Yang disimpan hanya nominal pengurang per
 * periode; akumulasi & nilai buku selalu dihitung ulang dari data tersebut
 * sehingga tidak ada kolom turunan yang dobel.
 */
class DepreciationService
{
    /**
     * Nominal penyusutan per bulan berdasarkan harga perolehan & masa manfaat.
     */
    public static function monthlyAmount(Inventory $inventory): float
    {
        $cost = (float) $inventory->acquisition_cost;
        $life = (int) $inventory->use_life_months;

        if ($cost <= 0 || $life <= 0) {
            return 0.0;
        }

        return round($cost / $life, 2);
    }

    /**
     * Nominal penyusutan per tahun.
     */
    public static function yearlyAmount(Inventory $inventory): float
    {
        return round(self::monthlyAmount($inventory) * 12, 2);
    }

    /**
     * Posting penyusutan seluruh periode yang sudah jatuh tempo
     * (mulai bulan setelah tanggal perolehan sampai bulan berjalan).
     *
     * @return int jumlah baris penyusutan yang dibuat
     */
    public static function postDue(Inventory $inventory, ?CarbonImmutable $until = null): int
    {
        $until = ($until ?? CarbonImmutable::now())->startOfMonth();

        $acquisition = (float) $inventory->acquisition_cost;
        $life = (int) $inventory->use_life_months;

        if ($acquisition <= 0 || $life <= 0 || ! $inventory->acquired_at) {
            return 0;
        }

        return DB::transaction(function () use ($inventory, $acquisition, $life, $until) {
            $posted = $inventory->depreciations()->orderBy('depreciation_date')->get();
            $postedCount = $posted->count();
            $accumulated = (float) $posted->sum('depreciation_amount');

            if ($postedCount >= $life) {
                return 0;
            }

            $remainingMonths = $life - $postedCount;
            $remainingBook = max(0.0, round($acquisition - $accumulated, 2));

            if ($remainingBook <= 0) {
                return 0;
            }

            $monthly = round($remainingBook / $remainingMonths, 2);

            $next = $posted->isNotEmpty()
                ? CarbonImmutable::parse($posted->last()->depreciation_date)->startOfMonth()->addMonthNoOverflow()
                : CarbonImmutable::parse($inventory->acquired_at)->startOfMonth()->addMonthNoOverflow();

            $created = 0;

            while ($next->lessThanOrEqualTo($until) && $postedCount < $life) {
                $isLast = $postedCount === $life - 1;

                $amount = $isLast
                    ? max(0.0, round($acquisition - $accumulated, 2))
                    : $monthly;

                if ($amount <= 0) {
                    break;
                }

                $row = Depreciation::firstOrCreate(
                    [
                        'inventory_id' => $inventory->id,
                        'depreciation_date' => $next->toDateString(),
                    ],
                    ['depreciation_amount' => $amount],
                );

                if ($row->wasRecentlyCreated) {
                    $accumulated = round($accumulated + $amount, 2);
                    $created++;
                }

                $postedCount++;
                $next = $next->addMonthNoOverflow();
            }

            $inventory->forceFill([
                'book_value' => max(0.0, round($acquisition - $accumulated, 2)),
            ])->save();

            return $created;
        });
    }

    /**
     * Ringkasan depresiasi satu aset (tanpa membangun proyeksi penuh).
     *
     * Dipakai halaman detail sekaligus export/print agar angkanya selalu
     * identik. Jika relasi depreciations sudah di-load (export banyak data),
     * tidak ada query tambahan per baris.
     *
     * @return array{
     *     acquisition_cost: float,
     *     monthly: float,
     *     yearly: float,
     *     accumulated: float,
     *     book_value: float,
     *     use_life_months: int,
     *     posted_count: int,
     *     remaining_months: int
     * }
     */
    public static function summary(Inventory $inventory): array
    {
        $acquisition = (float) $inventory->acquisition_cost;
        $life = max(0, (int) $inventory->use_life_months);

        $posted = self::postedRows($inventory);
        $accumulated = round((float) $posted->sum('depreciation_amount'), 2);
        $postedCount = $posted->count();
        $remainingMonths = max(0, $life - $postedCount);
        $remainingBook = max(0.0, round($acquisition - $accumulated, 2));

        $monthly = $remainingMonths > 0
            ? round($remainingBook / $remainingMonths, 2)
            : self::monthlyAmount($inventory);

        return [
            'acquisition_cost' => $acquisition,
            'monthly' => $monthly,
            'yearly' => round($monthly * 12, 2),
            'accumulated' => $accumulated,
            'book_value' => $remainingBook,
            'use_life_months' => $life,
            'posted_count' => $postedCount,
            'remaining_months' => $remainingMonths,
        ];
    }

    /**
     * Baris depresiasi yang sudah terposting, urut periode.
     */
    private static function postedRows(Inventory $inventory): Collection
    {
        if ($inventory->relationLoaded('depreciations')) {
            return $inventory->depreciations
                ->sortBy(fn ($row) => $row->depreciation_date->timestamp)
                ->values();
        }

        return $inventory->depreciations()->orderBy('depreciation_date')->get();
    }

    /**
     * Data ringkasan + rincian bulanan/tahunan untuk halaman detail.
     *
     * @return array{
     *     acquisition_cost: float,
     *     monthly: float,
     *     yearly: float,
     *     accumulated: float,
     *     book_value: float,
     *     use_life_months: int,
     *     posted_count: int,
     *     remaining_months: int,
     *     years: array<int, array<string, mixed>>
     * }
     */
    public static function breakdown(Inventory $inventory): array
    {
        $summary = self::summary($inventory);

        $acquisition = $summary['acquisition_cost'];
        $remainingMonths = $summary['remaining_months'];
        $remainingBook = $summary['book_value'];
        $posted = self::postedRows($inventory);

        $rows = [];
        $accumulated = 0.0;

        foreach ($posted as $row) {
            $amount = (float) $row->depreciation_amount;
            $accumulated = round($accumulated + $amount, 2);

            $rows[] = [
                'period' => $row->depreciation_date,
                'amount' => $amount,
                'accumulated' => $accumulated,
                'book_value' => max(0.0, round($acquisition - $accumulated, 2)),
                'posted' => true,
            ];
        }

        // Proyeksi bulan berikutnya sampai masa manfaat habis.
        if ($remainingMonths > 0 && $remainingBook > 0) {
            $monthly = round($remainingBook / $remainingMonths, 2);

            $next = $posted->isNotEmpty()
                ? CarbonImmutable::parse($posted->last()->depreciation_date)->startOfMonth()->addMonthNoOverflow()
                : ($inventory->acquired_at
                    ? CarbonImmutable::parse($inventory->acquired_at)->startOfMonth()->addMonthNoOverflow()
                    : null);

            for ($i = 0; $i < $remainingMonths && $next; $i++) {
                $isLast = $i === $remainingMonths - 1;

                $amount = $isLast
                    ? max(0.0, round($remainingBook - ($monthly * ($remainingMonths - 1)), 2))
                    : $monthly;

                $accumulated = round($accumulated + $amount, 2);

                $rows[] = [
                    'period' => $next,
                    'amount' => $amount,
                    'accumulated' => $accumulated,
                    'book_value' => max(0.0, round($acquisition - $accumulated, 2)),
                    'posted' => false,
                ];

                $next = $next->addMonthNoOverflow();
            }
        }

        // Kelompokkan per 12 bulan (tahun ke-1, ke-2, dst).
        $years = [];

        foreach (array_chunk($rows, 12) as $index => $chunk) {
            $last = $chunk[count($chunk) - 1];

            $years[] = [
                'number' => $index + 1,
                'start' => $chunk[0]['period'],
                'end' => $last['period'],
                'months' => $chunk,
                'total' => round(array_sum(array_column($chunk, 'amount')), 2),
                'accumulated_end' => $last['accumulated'],
                'book_value_end' => $last['book_value'],
                'posted_months' => count(array_filter($chunk, fn ($row) => $row['posted'])),
            ];
        }

        return $summary + ['years' => $years];
    }
}
