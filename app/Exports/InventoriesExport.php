<?php

namespace App\Exports;

use App\Models\Inventory;
use App\Services\DepreciationService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export inventaris — 11 kolom aktiva: kode, nama, biaya, umur ekonomis,
 * depresiasi bulanan/tahunan, akumulasi, nilai buku, lokasi, kondisi, kategori.
 *
 * HEADINGS & row() dipakai bersama oleh export Excel dan halaman cetak/PDF
 * (resources/views/inventories/print.blade.php) agar isinya selalu sama.
 */
class InventoriesExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    /** Urutan kolom sekaligus label header. */
    public const HEADINGS = [
        'kode_aktiva' => 'Kode Aktiva',
        'nama_aktiva' => 'Nama Aktiva',
        'harga_perolehan' => 'Harga Perolehan',
        'umur_ekonomis' => 'Umur Ekonomis',
        'depresiasi_bulan' => 'Depresiasi/Bulan',
        'depresiasi_tahun' => 'Depresiasi/Tahun',
        'akumulasi_depresiasi' => 'Akumulasi Depresiasi',
        'nilai_buku' => 'Nilai Buku',
        'lokasi' => 'Lokasi',
        'kondisi' => 'Kondisi',
        'kategori' => 'Kategori',
    ];

    public function __construct(private Collection $inventories) {}

    public function collection(): Collection
    {
        return $this->inventories;
    }

    public function headings(): array
    {
        return array_values(self::HEADINGS);
    }

    public function map(mixed $row): array
    {
        return array_values(self::row($row));
    }

    /**
     * Satu baris data aktiva, urut sesuai HEADINGS.
     *
     * @return array<string, string>
     */
    public static function row(Inventory $inventory): array
    {
        $summary = DepreciationService::summary($inventory);

        return [
            'kode_aktiva' => $inventory->code ?? '-',
            'nama_aktiva' => $inventory->name ?? '-',
            'harga_perolehan' => self::rupiah($summary['acquisition_cost']),
            'umur_ekonomis' => Inventory::USE_LIFE_OPTIONS[$summary['use_life_months']] ?? '-',
            'depresiasi_bulan' => self::rupiah($summary['monthly']),
            'depresiasi_tahun' => self::rupiah($summary['yearly']),
            'akumulasi_depresiasi' => self::rupiah($summary['accumulated']),
            'nilai_buku' => self::rupiah($summary['book_value']),
            'lokasi' => $inventory->room?->code ?? '-',
            'kondisi' => self::conditionLabel($inventory->condition),
            'kategori' => $inventory->category ?? '-',
        ];
    }

    public static function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }

    public static function conditionLabel(?string $condition): string
    {
        return match ($condition) {
            'baik' => 'Baik',
            'diperbaiki' => 'Diperbaiki',
            'rusak' => 'Rusak',
            default => $condition ?? '-',
        };
    }
}
