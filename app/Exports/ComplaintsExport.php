<?php

namespace App\Exports;

use App\Models\FacilityComplaint;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export pengaduan sarana & prasarana — kolom mengikuti tabel halaman Pengaduan.
 */
class ComplaintsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $complaints) {}

    public function collection(): Collection
    {
        return $this->complaints;
    }

    public function headings(): array
    {
        return ['KODE', 'PELAPOR', 'UNIT', 'RUANGAN', 'PESAN', 'STATUS'];
    }

    public function map(mixed $row): array
    {
        /** @var FacilityComplaint $row */
        return [
            $row->code,
            $row->user?->name ?? '',
            $row->unit?->name ?? '',
            $row->room?->name ?? '',
            $row->message_user ?? '',
            $row->status ?? '',
        ];
    }
}
