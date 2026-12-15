<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Schedule;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LandingController extends Controller
{
    /**
     * Landing page + data awal filter kalender "Jadwal".
     *
     * Kalender publik selalu mengacu pada tahun ajaran/periode yang sedang
     * aktif. Filter program studi hanya menampilkan prodi yang semesternya
     * sejenis dengan periode aktif: ganjil → semester 1/3/5/7, genap →
     * semester 2/4/6/8.
     */
    public function index()
    {
        $activePeriod = AcademicPeriod::active()->first();

        $studyPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        if ($activePeriod) {
            $wantedParity = $activePeriod->semester_type === 'even' ? 0 : 1;

            $studyPrograms = $studyPrograms
                ->filter(fn (StudyProgram $prodi) => $prodi->semester !== null
                    && $prodi->semester > 0
                    && $prodi->semester % 2 === $wantedParity)
                ->values();
        } else {
            // Tanpa periode aktif tidak ada jadwal yang bisa ditampilkan.
            $studyPrograms = collect();
        }

        return view('welcome', [
            'studyPrograms' => $studyPrograms,
            'activePeriod'  => $activePeriod,
        ]);
    }

    /**
     * Event kalender untuk section "Jadwal" di landing page.
     *
     * Route ini PUBLIK (tanpa login), jadi isinya sengaja dibatasi:
     * hanya jadwal kuliah pada PERIODE AKADEMIK YANG AKTIF, tanpa data
     * peminjaman, dan rentang tarikan dipotong maksimal 3 bulan supaya
     * seluruh basis data tidak bisa ditarik sekali jalan.
     */
    public function schedule(Request $request)
    {
        $period = AcademicPeriod::active()->first();

        if (! $period) {
            return $this->emptyResponse();
        }

        $from = Carbon::parse($request->query('start') ?? now())->startOfDay();
        $until = Carbon::parse($request->query('end') ?? $from->copy()->addWeeks(2))->startOfDay();

        if ($until->gt($maxUntil = $from->copy()->addMonths(3)->startOfDay())) {
            $until = $maxUntil;
        }

        $schedules = Schedule::query()
            ->with(['room', 'studyProgram'])
            ->where('academic_period_id', $period->id)
            ->get();

        $events = $schedules
            ->flatMap(fn (Schedule $schedule) => $schedule->calendarEvents($from, $until))
            ->values()
            ->all();

        // Rentang jam kalender mengikuti jadwal paling awal / paling akhir.
        $earliestHour = $schedules->min(fn (Schedule $schedule) => (int) $schedule->start_time->format('G'));
        $latestHour = $schedules->max(fn (Schedule $schedule) => (int) $schedule->end_time->format('G'));

        return response()->json([
            'events'        => $events,
            'period'        => $period->name,
            'academic_year' => $period->academic_year,
            'semester_type' => $period->semester_type,
            'count'         => $schedules->count(),
            'slotMinTime'   => sprintf('%02d:00:00', max(0, ($earliestHour ?? 7) - 1)),
            'slotMaxTime'   => sprintf('%02d:00:00', min(24, ($latestHour ?? 17) + 2)),
        ]);
    }

    /**
     * Payload kosong saat belum ada periode akademik aktif.
     */
    private function emptyResponse(): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'events'        => [],
            'period'        => null,
            'academic_year' => null,
            'semester_type' => null,
            'count'         => 0,
            'slotMinTime'   => '07:00:00',
            'slotMaxTime'   => '17:00:00',
        ]);
    }
}
