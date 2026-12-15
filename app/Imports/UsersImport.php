<?php

namespace App\Imports;

use App\Imports\Concerns\PreviewsImportRows;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use App\Support\Validation\FieldRules;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Throwable;

/**
 * Import pengguna — relasi role & unit dicari dari kode di Excel,
 * lalu disimpan sebagai role_id / unit_id.
 *
 * Mendukung mode pratinjau (`new UsersImport(dryRun: true)`) yang hanya
 * memvalidasi tanpa menulis ke database, termasuk duplikat di file yang sama.
 */
class UsersImport implements ToCollection, WithHeadingRow
{
    use PreviewsImportRows;

    public int $imported = 0;

    public array $errors = [];

    public const PREVIEW_HEADINGS = [
        'KODE', 'NAMA', 'USERNAME', 'EMAIL', 'ROLE', 'UNIT', 'STATUS',
    ];

    private const EXPECTED_KEYS = [
        'kode_pengguna', 'nama', 'username', 'email', 'role', 'unit', 'status',
    ];

    /** Nilai unik yang sudah dipakai baris sebelumnya di file ini. */
    private array $pendingCodes = [];

    private array $pendingUsernames = [];

    private array $pendingEmails = [];

    public function collection(Collection $rows): void
    {
        $rows->each(function ($row, $index): void {
            $line = $index + 2; // baris 1 = header

            if (! $this->isDataRow($row)) {
                return;
            }

            try {
                $cells = $this->insertRow($row, $line);
                $this->recordValidRow($line, $cells);
            } catch (ValidationException $e) {
                $message = $this->validationMessage($e);
                $this->errors[] = 'Baris '.$line.': '.$message;
                $this->recordInvalidRow($line, $message, $this->rawPreviewCells($row));
            } catch (Throwable $e) {
                report($e);
                $message = 'Data tidak dapat diproses. Periksa format dan isi baris.';
                $this->errors[] = 'Baris '.$line.': '.$message;
                $this->recordInvalidRow($line, $message, $this->rawPreviewCells($row));
            }
        });
    }

    private function isDataRow($row): bool
    {
        $rowKeys = collect($row->keys())
            ->map(fn ($key) => Str::snake(Str::lower(trim((string) $key))))
            ->all();

        return ! empty(array_intersect($rowKeys, self::EXPECTED_KEYS));
    }

    private function insertRow($row, int $line): array
    {
        $data = $this->toData($row);

        $validator = Validator::make($data, [
            'kode_pengguna' => FieldRules::code('users', 'code_user', null, 50, false),
            'nama' => FieldRules::personName(100),
            'username' => array_merge(FieldRules::username(), [Rule::unique('users', 'username')]),
            'email' => array_merge(FieldRules::email(), [Rule::unique('users', 'email')]),
            'role' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*$/',
                'exists:roles,slug',
            ],
            'unit' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/^[A-Za-z0-9._\/-]+$/',
                'exists:units,code_unit',
            ],
            'status' => FieldRules::enum(['Aktif', 'Nonaktif']),
        ], [], [
            'kode_pengguna' => 'kode pengguna',
            'nama' => 'nama',
            'username' => 'username',
            'email' => 'email',
            'role' => 'role',
            'unit' => 'unit',
            'status' => 'status',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $this->ensureUniqueWithinFile($data);

        $role = Role::query()->where('slug', $data['role'])->first();
        $unit = Unit::query()->where('code_unit', $data['unit'])->first();

        if (! $role || ! $unit) {
            throw new InvalidArgumentException('Kode role atau unit tidak ditemukan.');
        }

        if (! $this->dryRun) {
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

        // Ingat nilai unik setelah baris benar-benar lolos semua pengecekan.
        $this->rememberUniqueValues($data, $line);

        return $this->previewCells($data);
    }

    /**
     * Cek duplikat kode/username/email terhadap baris lain di file yang sama.
     * Validator `unique` hanya melihat data yang sudah ada di database.
     *
     * @throws InvalidArgumentException
     */
    private function ensureUniqueWithinFile(array $data): void
    {
        $checks = [
            ['value' => $data['kode_pengguna'] ?? null, 'map' => $this->pendingCodes, 'label' => 'Kode pengguna'],
            ['value' => $data['username'], 'map' => $this->pendingUsernames, 'label' => 'Username'],
            ['value' => $data['email'], 'map' => $this->pendingEmails, 'label' => 'Email'],
        ];

        foreach ($checks as $check) {
            if (! $check['value']) {
                continue;
            }

            $key = Str::lower($check['value']);

            if (isset($check['map'][$key])) {
                throw new InvalidArgumentException(
                    $check['label'].' "'.$check['value'].'" sudah dipakai pada baris '.$check['map'][$key].'.'
                );
            }
        }
    }

    private function rememberUniqueValues(array $data, int $line): void
    {
        if ($data['kode_pengguna'] ?? null) {
            $this->pendingCodes[Str::lower($data['kode_pengguna'])] = $line;
        }

        $this->pendingUsernames[Str::lower($data['username'])] = $line;
        $this->pendingEmails[Str::lower($data['email'])] = $line;
    }

    private function previewCells(array $data): array
    {
        return [
            $data['kode_pengguna'] ?: 'Otomatis',
            $data['nama'] ?? '-',
            $data['username'] ?? '-',
            $data['email'] ?? '-',
            $data['role'] ?? '-',
            $data['unit'] ?? '-',
            $data['status'] ?? '-',
        ];
    }

    private function rawPreviewCells($row): array
    {
        $normalized = $this->normalizeKeys($row);

        return [
            $this->display($normalized['kode_pengguna'] ?? null),
            $this->display($normalized['nama'] ?? null),
            $this->display($normalized['username'] ?? null),
            $this->display($normalized['email'] ?? null),
            $this->display($normalized['role'] ?? null),
            $this->display($normalized['unit'] ?? null),
            $this->display($normalized['status'] ?? null),
        ];
    }

    private function display($value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return (string) $value;
    }

    private function normalizeKeys($row): array
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $normalized[Str::snake(Str::lower(trim((string) $key)))] = $value;
        }

        return $normalized;
    }

    private function toData($row): array
    {
        $normalized = $this->normalizeKeys($row);
        $email = $this->clean($normalized['email'] ?? null);

        return [
            'kode_pengguna' => $this->clean($normalized['kode_pengguna'] ?? null),
            'nama' => $this->clean($normalized['nama'] ?? null),
            'username' => $this->clean($normalized['username'] ?? null),
            'email' => $email === null ? null : mb_strtolower($email),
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
