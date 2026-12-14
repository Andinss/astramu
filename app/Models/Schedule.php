<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Schedule extends Model
{
    use HasUuids;

    /**
     * Nama hari — nilai yang sah untuk kolom `day_of_week`.
     */
    public const DAYS = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

    /**
     * Index hari untuk kalender (0 = Minggu, 6 = Sabtu).
     */
    public const DAY_INDEX = [
        'minggu' => 0,
        'senin' => 1,
        'selasa' => 2,
        'rabu' => 3,
        'kamis' => 4,
        'jumat' => 5,
        'sabtu' => 6,
    ];

    /**
     * Warna lencana hari di tabel jadwal (halaman Jadwal) — satu warna per hari.
     * 'bg' = class latar Tailwind solid, 'fg' = class teks, 'border' = aksen.
     * Dipakai lewat `dayColor()`.
     */
    public const DAY_COLORS = [
        'senin' => ['bg' => 'bg-amber-500', 'fg' => 'text-white', 'border' => 'bg-amber-500'],
        'selasa' => ['bg' => 'bg-lime-500', 'fg' => 'text-white', 'border' => 'bg-lime-500'],
        'rabu' => ['bg' => 'bg-emerald-500', 'fg' => 'text-white', 'border' => 'bg-emerald-500'],
        'kamis' => ['bg' => 'bg-teal-500', 'fg' => 'text-white', 'border' => 'bg-teal-500'],
        'jumat' => ['bg' => 'bg-sky-500', 'fg' => 'text-white', 'border' => 'bg-sky-500'],
        'sabtu' => ['bg' => 'bg-orange-500', 'fg' => 'text-white', 'border' => 'bg-orange-500'],
        'minggu' => ['bg' => 'bg-rose-500', 'fg' => 'text-white', 'border' => 'bg-rose-500'],
    ];

    /**
     * Palet warna event kalender — satu pasangan warna PER PROGRAM STUDI
     * (bukan per hari). `border` dipakai sebagai warna solid event (dan dot
     * legend), `fg`/`bg` disimpan sebagai cadangan untuk tampilan lembut.
     * Dipilih deterministik dari id prodi lewat `prodiColor()` — satu program
     * studi selalu mendapat warna yang sama tanpa perlu tabel mapping.
     */
    public const PRODI_COLORS = [
        ['bg' => '#e3f0fd', 'fg' => '#194776', 'border' => '#1d73c9'], // 1
        ['bg' => '#fdf4e3', 'fg' => '#765719', 'border' => '#c98f1d'], // 2
        ['bg' => '#e3fdee', 'fg' => '#197640', 'border' => '#1dc964'], // 3
        ['bg' => '#eee3fd', 'fg' => '#401976', 'border' => '#641dc9'], // 4
        ['bg' => '#fde3eb', 'fg' => '#761938', 'border' => '#c91d56'], // 5
        ['bg' => '#e3fbfd', 'fg' => '#196e76', 'border' => '#1dbac9'], // 6
        ['bg' => '#fdebe3', 'fg' => '#763819', 'border' => '#c9561d'], // 7
        ['bg' => '#eefde3', 'fg' => '#407619', 'border' => '#64c91d'], // 8
        ['bg' => '#e3e7fd', 'fg' => '#192876', 'border' => '#1d39c9'], // 9
        ['bg' => '#fde3f4', 'fg' => '#761957', 'border' => '#c91d8f'], // 10
        ['bg' => '#e3fdf6', 'fg' => '#19765f', 'border' => '#1dc99e'], // 11
        ['bg' => '#f4e3fd', 'fg' => '#571976', 'border' => '#8f1dc9'], // 12
        ['bg' => '#fde3e3', 'fg' => '#761919', 'border' => '#c91d1d'], // 13
        ['bg' => '#fdfde3', 'fg' => '#767619', 'border' => '#c9c91d'], // 14
        ['bg' => '#e3fde3', 'fg' => '#197619', 'border' => '#1dc91d'], // 15
        ['bg' => '#e3f4fd', 'fg' => '#195776', 'border' => '#1d8fc9'], // 16
        ['bg' => '#e7e3fd', 'fg' => '#281976', 'border' => '#391dc9'], // 17
        ['bg' => '#fde3fd', 'fg' => '#761976', 'border' => '#c91dc9'], // 18
        ['bg' => '#fde3e7', 'fg' => '#761928', 'border' => '#c91d39'], // 19
        ['bg' => '#f4fde3', 'fg' => '#577619', 'border' => '#8fc91d'], // 20
        ['bg' => '#ebfde3', 'fg' => '#387619', 'border' => '#56c91d'], // 21
        ['bg' => '#e3fdeb', 'fg' => '#197638', 'border' => '#1dc956'], // 22
        ['bg' => '#e3fdfd', 'fg' => '#197676', 'border' => '#1dc9c9'], // 23
        ['bg' => '#e3ebfd', 'fg' => '#193876', 'border' => '#1d56c9'], // 24
        ['bg' => '#e3e3fd', 'fg' => '#191976', 'border' => '#1d1dc9'], // 25
        ['bg' => '#ebe3fd', 'fg' => '#381976', 'border' => '#561dc9'], // 26
        ['bg' => '#f8e3fd', 'fg' => '#661976', 'border' => '#ac1dc9'], // 27
        ['bg' => '#fde3f8', 'fg' => '#761966', 'border' => '#c91dac'], // 28
        ['bg' => '#fde3f0', 'fg' => '#761947', 'border' => '#c91d73'], // 29
        ['bg' => '#fde7e3', 'fg' => '#762819', 'border' => '#c9391d'], // 30
    ];

    /**
     * Warna netral untuk jadwal tanpa program studi.
     */
    public const NO_PRODI_COLOR = ['bg' => '#f8fafc', 'fg' => '#475569', 'border' => '#94a3b8'];

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'academic_period_id',
        'study_program_id',
        'room_id',
        'code',
        'course',
        'lecturer',
        'day_of_week',
        'start_time',
        'end_time',
        'number_of_students',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'number_of_students' => 'integer',
    ];

    /**
     * Class warna badge untuk satu hari (pill solid).
     */
    public static function dayColor(string $day): string
    {
        $color = self::DAY_COLORS[strtolower($day)] ?? null;

        return $color ? $color['bg'].' '.$color['fg'] : 'bg-slate-400 text-white';
    }

    /**
     * Warna program studi untuk satu jadwal — deterministik dan dibagikan
     * berurutan sesuai urutan prodi dibuat, supaya prodi yang berbeda
     * benar-benar mendapat warna/hue yang berbeda (bukan kebetulan hash
     * yang berdekatan).
     */
    public static function prodiColor(?string $studyProgramId): array
    {
        if (! $studyProgramId) {
            return self::NO_PRODI_COLOR;
        }

        static $colorMap = null;

        if ($colorMap === null) {
            $paletteCount = count(self::PRODI_COLORS);

            $colorMap = StudyProgram::query()
                ->orderBy('created_at')
                ->orderBy('id')
                ->pluck('id')
                ->values()
                ->mapWithKeys(fn ($id, $index) => [$id => self::PRODI_COLORS[$index % $paletteCount]])
                ->all();
        }

        return $colorMap[$studyProgramId]
            ?? self::PRODI_COLORS[crc32($studyProgramId) % count(self::PRODI_COLORS)];
    }

    /**
     * Tahun ajaran tempat jadwal ini berlaku.
     */
    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    /**
     * Generate kode baru — format `JDW-YYYYMMDD-0001`
     * (mirror pola INV- / UNT- / BK- pada model lain).
     */
    public static function generateCode(): string
    {
        $date = date('Ymd');

        $lastSchedule = self::query()
            ->where('code', 'like', 'JDW-%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastSchedule) {
            $lastNumber = (int) substr($lastSchedule->code, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "JDW-{$date}-{$nextNumber}";
    }

    /**
     * Jadwal yang bentrok (berdasarkan ruangan + hari + selang jam),
     * kecuali jadwal yang sedang diubah (`$ignore`).
     */
    public static function hasRoomConflict(array $data, ?Schedule $ignore = null): ?Schedule
    {
        return self::query()
            ->with('room')
            ->where('academic_period_id', $data['academic_period_id'])
            ->where('room_id', $data['room_id'])
            ->where('day_of_week', $data['day_of_week'])
            ->when($ignore, fn ($query) => $query->where('id', '!=', $ignore->id))
            ->get()
            ->first(fn (Schedule $schedule) => $schedule->start_time->format('H:i') < $data['end_time']
                && $schedule->end_time->format('H:i') > $data['start_time']);
    }

    /**
     * Program studi (master `study_programs`) pemilik jadwal ini (opsional).
     */
    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    /**
     * Kelas / ruangan (master `rooms`) yang dipakai jadwal ini.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Index hari untuk kalender (0 = Minggu).
     */
    public function dayIndex(): int
    {
        return self::DAY_INDEX[$this->day_of_week] ?? 1;
    }

    /**
     * Event kalender bertanggal konkret untuk rentang tanggal tertentu.
     *
     * • Rentang otomatis DIPOTONG pada tahun ajaran jadwal ini, supaya
     *   jadwal tidak "bocor" tampil di tahun ajaran berikutnya.
     * • Waktu dikirim tanpa offset (waktu lokal browser) supaya tampil
     *   persis seperti yang dimasukkan.
     *
     * @param  \DateTimeInterface|string  $rangeStart
     * @param  \DateTimeInterface|string  $rangeEnd
     * @return array<int, array<string, mixed>>
     */
    public function calendarEvents($rangeStart, $rangeEnd): array
    {
        $from = Carbon::parse($rangeStart)->startOfDay();
        $until = Carbon::parse($rangeEnd)->endOfDay();

        $periodStart = $this->academicPeriod?->start_date;
        $periodEnd = $this->academicPeriod?->end_date;

        if ($periodStart && $from->lt($periodStart)) {
            $from = $periodStart->copy()->startOfDay();
        }

        if ($periodEnd && $until->gt($periodEnd)) {
            $until = $periodEnd->copy()->endOfDay();
        }

        if ($from->gte($until)) {
            return [];
        }

        // Warna event per program studi (netral bila tanpa prodi).
        $color = self::prodiColor($this->study_program_id);

        // Kalender hanya menampilkan kode ruangan (bukan nama).
        $roomCode = $this->room?->code ?? '-';

        $startTime = $this->start_time->format('H:i:s');
        $endTime = $this->end_time->format('H:i:s');
        $timeLabel = $this->start_time->format('H:i').' – '.$this->end_time->format('H:i');
        $dayLabel = ucfirst($this->day_of_week);
        $lastDay = $until->copy()->startOfDay();

        // Majukan kursor ke hari pertama yang cocok dengan `day_of_week`.
        $cursor = $from->copy();

        while ($cursor->dayOfWeek !== $this->dayIndex()) {
            if ($cursor->gte($lastDay)) {
                return [];
            }

            $cursor->addDay();
        }

        $events = [];

        for (; $cursor->lte($lastDay); $cursor->addDays(7)) {
            $events[] = [
                'id' => $this->id.'-'.$cursor->format('Ymd'),
                'title' => $this->course,
                'start' => $cursor->copy()->setTimeFromTimeString($startTime)->format('Y-m-d\TH:i:s'),
                'end' => $cursor->copy()->setTimeFromTimeString($endTime)->format('Y-m-d\TH:i:s'),
                // Dipakai CSS month-view untuk memperkuat background event.
                'classNames' => ['prodi-event'],
                // Warna event disamakan dengan warna legend (aksen solid),
                // dipakai di mode Minggu maupun Bulan.
                'backgroundColor' => $color['border'],
                'textColor' => '#ffffff',
                'borderColor' => $color['border'],
                'extendedProps' => [
                    'schedule_id' => $this->id,
                    'course' => $this->course,
                    'prodi' => $this->studyProgram?->name,
                    'prodi_code' => $this->studyProgram?->code,
                    'prodi_semester' => $this->studyProgram?->semester,
                    'lecturer' => $this->lecturer,
                    'room_code' => $roomCode,
                    'room' => $roomCode,
                    'day' => $dayLabel,
                    'time' => $timeLabel,
                ],
            ];
        }

        return $events;
    }
}