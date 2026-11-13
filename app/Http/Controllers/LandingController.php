<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LandingController extends Controller
{
    /**
     * Event kalender untuk section "Jadwal" di landing page.
     *
     * Route ini PUBLIK (tanpa login), jadi isinya sengaja dibatasi:
     * hanya jadwal kuliah pada tahun ajaran aktif (atau terbaru bila tidak
     * ada yang aktif), tanpa data peminjaman, dan rentang tarikan dipotong
     * maksimal 3 bulan supaya seluruh basis data tidak bisa ditarik sekali
     * jalan.
     */
    public function schedule(Request $request)
    {
        $period = AcademicPeriod::active()->first()
            ?? AcademicPeriod::query()
                ->orderByDesc('academic_year')
                ->orderByDesc('start_date')
                ->first();

        if (! $period) {
            return response()->json([
                'events'      => [],
                'period'      => null,
                'count'       => 0,
                'slotMinTime' => '07:00:00',
                'slotMaxTime' => '17:00:00',
            ]);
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
            'events'      => $events,
            'period'      => $period->name,
            'count'       => $schedules->count(),
            'slotMinTime' => sprintf('%02d:00:00', max(0, ($earliestHour ?? 7) - 1)),
            'slotMaxTime' => sprintf('%02d:00:00', min(24, ($latestHour ?? 17) + 2)),
        ]);
    }
}
