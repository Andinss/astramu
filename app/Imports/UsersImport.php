<?php

namespace App\Imports;

use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Throwable;

/**
 * Import pengguna — relasi role & unit dicari dari kode di Excel,
 * lalu disimpan sebagai role_id / unit_id.
 */
class UsersImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;

    public array $errors = [];

    private const EXPECTED_KEYS = [
        'kode_pengguna', 'nama', 'username', 'email', 'role', 'unit', 'status',
    ];

    public function collection(Collection $rows): void
    {
        $rows->each(function ($row, $index): void {
            $line = $index + 2; // baris 1 = header

            $rowKeys = collect($row->keys())
                ->map(fn ($key) => Str::snake(Str::lower(trim((string) $key))))
                ->all();
            if (empty(array_intersect($rowKeys, self::EXPECTED_KEYS))) {
                return;
            }

            try {
                $this->insertRow($row);
            } catch (ValidationException $e) {
                $errors = collect($e->errors())
                    ->map(fn ($messages, $field) => $field.': '.implode(' ', $messages))
                    ->implode('; ');
                $this->errors[] = 'Baris '.$line.': '.$errors;
            } catch (Throwable $e) {
                $this->errors[] = 'Baris '.$line.': '.$e->getMessage();
            }
        });
    }

    private function insertRow($row): void
    {
        $data = $this->toData($row);

        $validator = Validator::make($data, [
            'kode_pengguna' => ['nullable', 'string', 'max:255', 'unique:users,code_user'],
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string', 'exists:roles,slug'],
            'unit' => ['required', 'string', 'exists:units,code_unit'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $role = Role::query()->where('slug', $data['role'])->first();
        $unit = Unit::query()->where('code_unit', $data['unit'])->first();

        if (! $role || ! $unit) {
            throw new InvalidArgumentException('Kode role atau unit tidak ditemukan.');
        }

        User::create([
            'role_id' => $role->id,
            'unit_id' => $unit->id,
            'name' => $data['nama'],
            'code_user' => $data['kode_pengguna'] ?? $this->generateCode(),
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['username']),
            'is_active' => $data['status'] === 'Aktif',
            'is_reset_password' => true,
        ]);

        $this->imported++;
    }

    private function toData($row): array
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $normalized[Str::snake(Str::lower(trim((string) $key)))] = $value;
        }

        return [
            'kode_pengguna' => $this->clean($normalized['kode_pengguna'] ?? null),
            'nama' => $this->clean($normalized['nama'] ?? null),
            'username' => $this->clean($normalized['username'] ?? null),
            'email' => $this->clean($normalized['email'] ?? null),
            'role' => $this->clean($normalized['role'] ?? null),
            'unit' => $this->clean($normalized['unit'] ?? null),
            'status' => $this->clean($normalized['status'] ?? null),
        ];
    }

    private function clean($value): ?string
    {
        if ($value === null) {
            return null;
        }
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /** Kode pengguna otomatis bila kolom KODE PENGGUNA dikosongkan. */
    private function generateCode(): string
    {
        $last = User::query()
            ->where('code_user', 'like', 'USR-%')
            ->orderBy('code_user', 'desc')
            ->first();

        $number = $last
            ? (int) substr($last->code_user, -4) + 1
            : 1;

        return 'USR-'.date('Ymd').'-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
