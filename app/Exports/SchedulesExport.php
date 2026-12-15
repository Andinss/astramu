<?php

namespace App\Exports;

use App\Models\Schedule;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export jadwal ke Excel — kolom sama dengan template import
 * (kode, tahun ajaran, program studi, ruangan, mata kuliah, dosen, hari, jam).
 */
class SchedulesExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $schedules) {}

    public function collection(): Collection
    {
        return $this->schedules;
    }

    public function headings(): array
    {
        return ['KODE', 'TAHUN AJARAN', 'PROGRAM STUDI', 'RUANGAN', 'MATA KULIAH', 'DOSEN', 'HARI', 'JAM MULAI', 'JAM SELESAI', 'JUMLAH MAHASISWA'];
    }

    public function map(mixed $row): array
    {
        /** @var Schedule $row */
        return [
            $row->code,
            $row->academicPeriod?->name ?? '',
            $row->studyProgram?->code ?? '',
            $row->room?->code ?? '',
            $row->course,
            $row->lecturer ?? '',
            ucfirst($row->day_of_week),
            $row->start_time->format('H:i'),
            $row->end_time->format('H:i'),
            $row->number_of_students,
        ];
    }
}
