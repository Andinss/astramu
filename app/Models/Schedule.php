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
     * Warna lencana hari di tabel jadwal (halaman Jadwal) — selang-seling biru & kuning.
     * 'bg' = latar lembut, 'fg' = teks, 'border' = warna aksen.
     */
    public const DAY_COLORS = [
        'senin' => ['bg' => '#eff6ff', 'fg' => '#1e40af', 'border' => '#2563eb'],
        'selasa' => ['bg' => '#fefce8', 'fg' => '#854d0e', 'border' => '#eab308'],
        'rabu' => ['bg' => '#eff6ff', 'fg' => '#1e40af', 'border' => '#2563eb'],
        'kamis' => ['bg' => '#fefce8', 'fg' => '#854d0e', 'border' => '#eab308'],
        'jumat' => ['bg' => '#eff6ff', 'fg' => '#1e40af', 'border' => '#2563eb'],
        'sabtu' => ['bg' => '#fefce8', 'fg' => '#854d0e', 'border' => '#eab308'],
        'minggu' => ['bg' => '#eff6ff', 'fg' => '#1e40af', 'border' => '#2563eb'],
    ];

    /**
     * Palet warna event kalender — satu pasangan warna PER PROGRAM STUDI
     * (bukan per hari), gaya aksen: background lembut + strip warna di tepi
     * kiri (bukan blok warna penuh, supaya tampilan bulan/agenda tidak ramai).
     * Dipilih deterministik dari id prodi lewat `prodiColor()` — satu program
     * studi selalu mendapat warna yang sama tanpa perlu tabel mapping.
     */
    public const PRODI_COLORS = [
        ['bg' => '#eff6ff', 'fg' => '#1e40af', 'border' => '#2563eb'], // biru
        ['bg' => '#fefce8', 'fg' => '#854d0e', 'border' => '#eab308'], // kuning
        ['bg' => '#f0fdf4', 'fg' => '#166534', 'border' => '#22c55e'], // hijau
        ['bg' => '#f5f3ff', 'fg' => '#5b21b6', 'border' => '#8b5cf6'], // ungu
        ['bg' => '#fff1f2', 'fg' => '#9f1239', 'border' => '#f43f5e'], // mawar
        ['bg' => '#ecfeff', 'fg' => '#155e75', 'border' => '#06b6d4'], // sian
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
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    /**
     * Warna program studi untuk satu jadwal — deterministik: id prodi yang
     * sama selalu mendapat pasangan warna yang sama dari palet PRODI_COLORS.
     */
    public static function prodiColor(?string $studyProgramId): array
    {
        if (! $studyProgramId) {
            return self::NO_PRODI_COLOR;
        }

        return self::PRODI_COLORS[crc32($studyProgramId) % count(self::PRODI_COLORS)];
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

        $roomCode = $this->room?->code ?? '-';
        $roomLabel = $this->room
            ? trim(($this->room->name ?? '').' (Code: '.$roomCode.')')
            : '-';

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
                'backgroundColor' => $color['bg'],
                'textColor' => $color['fg'],
                'borderColor' => $color['border'],
                'extendedProps' => [
                    'schedule_id' => $this->id,
                    'course' => $this->course,
                    'prodi' => $this->studyProgram?->name,
                    'prodi_code' => $this->studyProgram?->code,
                    'prodi_semester' => $this->studyProgram?->semester,
                    'lecturer' => $this->lecturer,
                    'room_code' => $roomCode,
                    'room' => $roomLabel,
                    'day' => $dayLabel,
                    'time' => $timeLabel,
                ],
            ];
        }

        return $events;
    }
}
