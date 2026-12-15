<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export data pengguna — kolom mengikuti tabel di halaman Pengguna.
 * Role & unit ditulis memakai kode (role.slug, unit.code_unit).
 */
class UsersExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $users) {}

    public function collection(): Collection
    {
        return $this->users;
    }

    public function headings(): array
    {
        return ['KODE PENGGUNA', 'NAMA', 'USERNAME', 'EMAIL', 'ROLE', 'UNIT', 'STATUS'];
    }

    public function map(mixed $row): array
    {
        /** @var User $row */
        return [
            $row->code_user,
            $row->name,
            $row->username,
            $row->email,
            $row->role?->slug ?? '',
            $row->unit?->code_unit ?? '',
            $row->is_active ? 'Aktif' : 'Nonaktif',
        ];
    }
}
