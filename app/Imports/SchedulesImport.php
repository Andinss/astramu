<?php

namespace App\Imports;

use App\Models\AcademicPeriod;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\StudyProgram;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Throwable;

/**
 * Import jadwal dari file Excel/CSV — baris valid langsung disimpan,
 * baris yang error dikumpulkan di `$errors` (lihat `$imported`).
 */
class SchedulesImport implements ToCollection, WithHeadingRow
{
    /** Jumlah baris berhasil diimpor. */
    public int $imported = 0;

    /** Deskripsi baris yang gagal (prefix "Baris N: ..."). */
    public array $errors = [];

    public function collection(Collection $rows): void
    {
        $rows->each(function ($row, $index): void {
            $line = $index + 2; // baris Excel: baris 1 = header

            // Skip baris yang bukan sheet "Jadwal" (mis. sheet "Petunjuh"
            // pada template) — detect via key heading.
            $rowKeys = collect($row->keys())
                ->map(fn ($key) => Str::snake(Str::lower(trim((string) $key))))
                ->all();
            if (empty(array_intersect($rowKeys, static::EXPECTED_KEYS))) {
                return;
            }

            try {
                $this->insertRow($row, $line);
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

    private const EXPECTED_KEYS = [
        'kode', 'tahun_ajaran', 'program_studi', 'ruangan', 'mata_kuliah',
        'dosen', 'hari', 'jam_mulai', 'jam_selesai',
    ];

    private function insertRow($row, int $line): void
    {
        $data = $this->toData($row);

        $messages = [
            'required' => 'Wajib diisi.',
            'in' => 'Nilai tidak valid.',
            'max' => 'Terlalu panjang.',
        ];

        $validator = Validator::make($data, [
            'kode' => ['nullable', 'string', 'max:255'],
            'tahun_ajaran' => ['required', 'string', 'max:255'],
            'program_studi' => ['nullable', 'string', 'max:255'],
            'ruangan' => ['required', 'string', 'max:255'],
            'mata_kuliah' => ['required', 'string', 'max:255'],
            'dosen' => ['required', 'string', 'max:255'],
            'hari' => ['required', 'in:senin,selasa,rabu,kamis,jumat,sabtu,minggu'],
            'jam_mulai' => ['required', 'string'],
            'jam_selesai' => ['required', 'string'],
        ], $messages);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Kode lama tidak boleh dipakai baris lain; kosong → generate otomatis.
        if ($data['kode']) {
            if (Schedule::query()->where('code', $data['kode'])->exists()) {
                throw new InvalidArgumentException('Kode "'.$data['kode'].'" sudah dipakai.');
            }
        }

        // Referensi: tahun ajaran (cocok nama, case-insensitive).
        $period = AcademicPeriod::query()
            ->whereRaw('LOWER(name) = ?', strtolower($data['tahun_ajaran']))
            ->first();
        if (! $period) {
            throw new InvalidArgumentException('Tahun ajaran "'.$data['tahun_ajaran'].'" tidak ditemukan.');
        }

        // Program Studi opsional (cocok kode).
        $prodi = null;
        if ($data['program_studi']) {
            $prodi = StudyProgram::query()->where('code', $data['program_studi'])->first();
            if (! $prodi) {
                throw new InvalidArgumentException('Program Studi "'.$data['program_studi'].'" tidak ditemukan.');
            }
        }

        // Ruangan wajib ada.
        $room = Room::query()->where('code', $data['ruangan'])->first();
        if (! $room) {
            throw new InvalidArgumentException('Ruangan "'.$data['ruangan'].'" tidak ditemukan.');
        }

        // Bentrok ruangan: tahun ajaran + ruangan + hari + selang jam.
        $conflict = Schedule::hasRoomConflict([
            'academic_period_id' => $period->id,
            'room_id' => $room->id,
            'day_of_week' => $data['hari'],
            'start_time' => $data['jam_mulai'],
            'end_time' => $data['jam_selesai'],
        ]);
        if ($conflict) {
            throw new InvalidArgumentException('Ruangan '.$room->code.' sudah dipakai '.ucfirst($data['hari'])
                .' pukul '.$data['jam_mulai'].'–'.$data['jam_selesai'].' ('.$conflict->course.').');
        }

        Schedule::create([
            'code' => $data['kode'] ?: Schedule::generateCode(),
            'academic_period_id' => $period->id,
            'study_program_id' => $prodi?->id,
            'room_id' => $room->id,
            'course' => $data['mata_kuliah'],
            'lecturer' => $data['dosen'],
            'day_of_week' => $data['hari'],
            'start_time' => $data['jam_mulai'],
            'end_time' => $data['jam_selesai'],
        ]);

        $this->imported++;
    }

    private function toData($row): array
    {
        $row = $this->normalizeKeys($row);

        return [
            'kode' => $this->clean($row['kode'] ?? null),
            'tahun_ajaran' => $this->clean($row['tahun_ajaran'] ?? null),
            'program_studi' => $this->clean($row['program_studi'] ?? null),
            'ruangan' => $this->clean($row['ruangan'] ?? null),
            'mata_kuliah' => $this->clean($row['mata_kuliah'] ?? null),
            'dosen' => $this->clean($row['dosen'] ?? null),
            'hari' => $this->clean($row['hari'] ?? null),
            'jam_mulai' => $this->toTimeString($row['jam_mulai'] ?? null),
            'jam_selesai' => $this->toTimeString($row['jam_selesai'] ?? null),
        ];
    }

    /**
     * Normalisasi kunci baris (header bisa masih berupa teks seperti
     * "Tahun Ajaran" → "tahun_ajaran", atau langsung snake_case).
     */
    private function normalizeKeys($row): array
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $normalized[Str::snake(Str::lower(trim((string) $key)))] = $value;
        }

        return $normalized;
    }

    private function clean($value): ?string
    {
        if ($value === null) {
            return null;
        }
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /**
     * Normalisasi jam menjadi "H:i" — terima string ("08:00", "8:00"),
     * serial angka dari Excel (tombol kanan tahun 1899-12-30), atau Carbon.
     */
    private function toTimeString($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value)->format('H:i');
        }

        if (is_numeric($value)) {
            return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->format('H:i');
        }

        return Carbon::parse($value)->format('H:i');
    }
}
