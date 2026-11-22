<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Template impor jadwal — sheet "Jadwal" (contoh isian) + sheet "Petunjuh"
 * (daftar referensi valid: tahun ajaran, kode prodi, kode ruangan, hari).
 */
class ScheduleTemplateExport implements Export, WithMultipleSheets
{
    public function __construct(
        private Collection $periods,
        private Collection $prodis,
        private Collection $rooms,
        private array $exampleRow,
    ) {}

    public function sheets(): array
    {
        return [
            new ScheduleTemplateSheet([$this->exampleRow]),
            new ScheduleTemplateReferenceSheet($this->periods, $this->prodis, $this->rooms),
        ];
    }
}
