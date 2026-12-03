<?php

namespace App\Exports;

use App\Models\Booking;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export data peminjaman — kolom mengikuti tabel di halaman Peminjaman.
 */
class BookingsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $bookings) {}

    public function collection(): Collection
    {
        return $this->bookings;
    }

    public function headings(): array
    {
        return ['KODE', 'PEMINJAM', 'UNIT', 'FASILITAS', 'TANGGAL', 'WAKTU', 'STATUS'];
    }

    public function map(mixed $row): array
    {
        /** @var Booking $row */
        $facilities = $row->rooms->pluck('room.code')->filter()
            ->merge($row->items->pluck('inventory.name')->filter())
            ->implode(', ');

        return [
            $row->booking_code,
            $row->user?->name ?? '',
            $row->unit?->name ?? '',
            $facilities,
            $row->datesLabel(),
            substr((string) $row->start_time, 0, 5).' - '.substr((string) $row->end_time, 0, 5),
            $row->statusLabel(),
        ];
    }
}
