<?php

namespace App\Imports;

use App\Imports\Concerns\PreviewsImportRows;
use App\Models\AcademicPeriod;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\StudyProgram;
use App\Support\Validation\FieldRules;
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
 *
 * Mendukung mode pratinjau (`new SchedulesImport(dryRun: true)`) yang hanya
 * memvalidasi tanpa menulis ke database. Mode ini juga mendeteksi bentrok
 * antar-baris di file yang sama, bukan hanya bentrok dengan data di database.
 */
class SchedulesImport implements ToCollection, WithHeadingRow
{
    use PreviewsImportRows;

    /** Jumlah baris berhasil diimpor. */
    public int $imported = 0;

    /** Deskripsi baris yang gagal (prefix "Baris N: ..."). */
    public array $errors = [];

    /** Kolom tabel pratinjau (urutan sama dengan `previewCells()`). */
    public const PREVIEW_HEADINGS = [
        'KODE', 'TAHUN AJARAN', 'PROGRAM STUDI', 'RUANGAN', 'MATA KULIAH',
        'DOSEN', 'HARI', 'JAM MULAI', 'JAM SELESAI', 'JML MAHASISWA',
    ];

    private const EXPECTED_KEYS = [
        'kode', 'tahun_ajaran', 'program_studi', 'ruangan', 'mata_kuliah',
        'dosen', 'hari', 'jam_mulai', 'jam_selesai', 'jumlah_mahasiswa',
    ];

    /** Baris valid yang sudah diterima — untuk deteksi bentrok antar-baris. */
    private array $pendingRows = [];

    /** Kode jadwal yang sudah dipakai di file ini (lowercase => baris). */
    private array $pendingCodes = [];

    public function collection(Collection $rows): void
    {
        $rows->each(function ($row, $index): void {
            $line = $index + 2; // baris Excel: baris 1 = header

            // Skip baris yang bukan sheet "Jadwal" (mis. sheet "Petunjuh"
            // pada template) — detect via key heading.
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
            } catch (InvalidArgumentException $e) {
                $message = $e->getMessage();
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

        $messages = [
            'required' => 'Wajib diisi.',
            'in' => 'Nilai tidak valid.',
            'integer' => 'Harus berupa bilangan bulat.',
            'min' => 'Nilai terlalu kecil.',
            'max' => 'Terlalu panjang.',
            'regex' => 'Format tidak valid.',
            'date_format' => 'Format jam harus HH:MM.',
            'exists' => 'Data referensi tidak ditemukan.',
            'unique' => 'Nilai sudah dipakai.',
        ];

        $validator = Validator::make($data, [
            'kode' => FieldRules::code('schedules', 'code', null, 50, false),
            'tahun_ajaran' => FieldRules::label(100),
            'program_studi' => FieldRules::label(100, false),
            'ruangan' => FieldRules::label(50),
            'mata_kuliah' => FieldRules::label(150),
            'dosen' => FieldRules::personName(150),
            'hari' => FieldRules::enum(['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']),
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'jumlah_mahasiswa' => FieldRules::number(0, 10000, false),
        ], $messages, [
            'kode' => 'kode jadwal',
            'tahun_ajaran' => 'tahun ajaran',
            'program_studi' => 'program studi',
            'ruangan' => 'ruangan',
            'mata_kuliah' => 'mata kuliah',
            'dosen' => 'dosen',
            'hari' => 'hari',
            'jam_mulai' => 'jam mulai',
            'jam_selesai' => 'jam selesai',
            'jumlah_mahasiswa' => 'jumlah mahasiswa',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $issues = [];

        if ($data['jam_mulai'] >= $data['jam_selesai']) {
            $issues[] = 'Jam selesai harus lebih besar dari jam mulai.';
        }

        // Kode lama tidak boleh dipakai baris lain; kosong → generate otomatis.
        if ($data['kode']) {
            $codeKey = Str::lower($data['kode']);

            if (isset($this->pendingCodes[$codeKey])) {
                $issues[] = 'Kode "'.$data['kode'].'" sudah dipakai pada baris '.$this->pendingCodes[$codeKey].'.';
            } elseif (Schedule::query()->where('code', $data['kode'])->exists()) {
                $issues[] = 'Kode "'.$data['kode'].'" sudah dipakai.';
            }
        }

        // Referensi: tahun ajaran (cocok nama, case-insensitive).
        $period = AcademicPeriod::query()
            ->whereRaw('LOWER(name) = ?', strtolower($data['tahun_ajaran']))
            ->first();
        if (! $period) {
            $issues[] = 'Tahun ajaran "'.$data['tahun_ajaran'].'" tidak ditemukan.';
        }

        // Program Studi opsional (cocok kode).
        $prodi = null;
        if ($data['program_studi']) {
            $prodi = StudyProgram::query()->where('code', $data['program_studi'])->first();
            if (! $prodi) {
                $issues[] = 'Program Studi "'.$data['program_studi'].'" tidak ditemukan.';
            }
        }

        // Ruangan wajib ada.
        $room = Room::query()->where('code', $data['ruangan'])->first();
        if (! $room) {
            $issues[] = 'Ruangan "'.$data['ruangan'].'" tidak ditemukan.';
        }

        $studentCount = (int) ($data['jumlah_mahasiswa'] ?? 0);

        if ($room) {
            // Kapasitas: jumlah mahasiswa tidak boleh melebihi kursi ruangan.
            if ($studentCount > (int) $room->chair_total) {
                $issues[] = 'Kapasitas ruangan '.$room->code.' hanya '.$room->chair_total
                    .' kursi, jumlah mahasiswa '.$studentCount.' melebihi kapasitas.';
            }

            // Bentrok ruangan: tahun ajaran + ruangan + hari + selang jam.
            // Cek ke database dan ke baris-baris yang sudah lolos di file ini.
            if ($period && $data['jam_mulai'] < $data['jam_selesai']) {
                $issues = array_merge(
                    $issues,
                    $this->roomConflictMessages($period->id, $room->id, $data)
                );
            }
        }

        if ($issues !== []) {
            throw new InvalidArgumentException(
                implode("\n", array_map(fn (string $issue) => '• '.$issue, $issues))
            );
        }

        if (! $this->dryRun) {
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
                'number_of_students' => $studentCount,
            ]);

            $this->imported++;
        }

        if ($data['kode']) {
            $this->pendingCodes[Str::lower($data['kode'])] = $line;
        }

        $this->pendingRows[] = [
            'line' => $line,
            'academic_period_id' => $period->id,
            'room_id' => $room->id,
            'room_code' => $room->code,
            'day_of_week' => $data['hari'],
            'start_time' => $data['jam_mulai'],
            'end_time' => $data['jam_selesai'],
            'course' => $data['mata_kuliah'],
        ];

        return $this->previewCells($data);
    }

    /**
     * Kumpulkan semua pesan bentrok ruangan, baik dengan jadwal di database
     * maupun dengan baris lain yang sudah valid di file yang sedang diproses.
     *
     * @return array<int, string>
     */
    private function roomConflictMessages(string $periodId, string $roomId, array $data): array
    {
        $messages = [];

        $conflict = Schedule::hasRoomConflict([
            'academic_period_id' => $periodId,
            'room_id' => $roomId,
            'day_of_week' => $data['hari'],
            'start_time' => $data['jam_mulai'],
            'end_time' => $data['jam_selesai'],
        ]);

        if ($conflict) {
            $messages[] = 'Ruangan '.($conflict->room?->code ?? '-').' sudah dipakai '.ucfirst($data['hari'])
                .' pukul '.$conflict->start_time->format('H:i').'–'.$conflict->end_time->format('H:i')
                .' ('.$conflict->course.').';
        }

        foreach ($this->pendingRows as $pending) {
            if ($pending['academic_period_id'] !== $periodId
                || $pending['room_id'] !== $roomId
                || $pending['day_of_week'] !== $data['hari']) {
                continue;
            }

            $overlaps = $pending['start_time'] < $data['jam_selesai']
                && $pending['end_time'] > $data['jam_mulai'];

            if ($overlaps) {
                $messages[] = 'Bentrok dengan baris '.$pending['line'].' ('.$pending['course'].') di ruangan '
                    .$pending['room_code'].' pada '.ucfirst($data['hari']).' pukul '
                    .$pending['start_time'].'–'.$pending['end_time'].'.';
            }
        }

        return $messages;
    }

    private function previewCells(array $data): array
    {
        return [
            $data['kode'] ?: 'Otomatis',
            $data['tahun_ajaran'] ?? '-',
            $data['program_studi'] ?: '-',
            $data['ruangan'] ?? '-',
            $data['mata_kuliah'] ?? '-',
            $data['dosen'] ?? '-',
            $data['hari'] ? ucfirst($data['hari']) : '-',
            $data['jam_mulai'] ?? '-',
            $data['jam_selesai'] ?? '-',
            $data['jumlah_mahasiswa'] ?: '0',
        ];
    }

    /**
     * Nilai mentah untuk baris error (dipakai saat konversi data ikut gagal).
     */
    private function rawPreviewCells($row): array
    {
        $normalized = $this->normalizeKeys($row);

        return [
            $this->display($normalized['kode'] ?? null),
            $this->display($normalized['tahun_ajaran'] ?? null),
            $this->display($normalized['program_studi'] ?? null),
            $this->display($normalized['ruangan'] ?? null),
            $this->display($normalized['mata_kuliah'] ?? null),
            $this->display($normalized['dosen'] ?? null),
            $this->display($normalized['hari'] ?? null),
            $this->displayTime($normalized['jam_mulai'] ?? null),
            $this->displayTime($normalized['jam_selesai'] ?? null),
            $this->display($normalized['jumlah_mahasiswa'] ?? null),
        ];
    }

    /**
     * Format jam untuk baris error. Nilai mentah Excel berupa serial angka
     * (mis. 0.3333 = 08:00) sehingga harus dinormalisasi dulu agar preview
     * tidak menampilkan angka desimal.
     */
    private function displayTime($value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        try {
            return $this->toTimeString($value) ?? '-';
        } catch (Throwable) {
            return $this->display($value);
        }
    }

    private function display($value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('H:i');
        }

        return is_scalar($value) ? (string) $value : '-';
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
            'jumlah_mahasiswa' => $this->clean($row['jumlah_mahasiswa'] ?? null),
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

        try {
            if ($value instanceof \DateTimeInterface) {
                return Carbon::instance($value)->format('H:i');
            }

            if (is_numeric($value)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->format('H:i');
            }

            return Carbon::parse((string) $value)->format('H:i');
        } catch (Throwable) {
            throw new InvalidArgumentException(
                'Format jam "'.$value.'" tidak valid. Gunakan format HH:MM, misalnya 08:00.'
            );
        }
    }
}
