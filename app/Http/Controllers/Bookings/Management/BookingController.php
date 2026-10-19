<?php

namespace App\Http\Controllers\Bookings\Management;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Schedule;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $academicPeriods = AcademicPeriod::query()
            ->orderByDesc('academic_year')
            ->orderByDesc('start_date')
            ->get();

        // Tahun ajaran yang dipilih (dropdown di atas kalender),
        // default ke tahun ajaran aktif.
        $activePeriod = $academicPeriods->firstWhere('is_active', true);

        $academicPeriod = $academicPeriods->firstWhere('id', $request->query('period'))
            ?? $activePeriod
            ?? $academicPeriods->first();

        // Filter fakultas (dropdown di atas kalender) — hanya unit aktif,
        // dipilih lewat kode unit (code_unit) supaya tidak bocor uuid di URL.
        $units = Unit::where('is_active', true)->orderBy('name')->get();
        $unitFilter = $units->firstWhere('code_unit', $request->query('unit'));

        $schedulesQuery = $academicPeriod
            ? $academicPeriod->schedules()->with(['room', 'unit'])
            : null;

        if ($schedulesQuery && $unitFilter) {
            $schedulesQuery->where('unit_id', $unitFilter->id);
        }

        $schedules = $schedulesQuery ? $schedulesQuery->get() : collect();

        // Event minggu berjalan disuntik langsung ke halaman supaya
        // jadwal tampil seketika saat halaman dibuka (tanpa menunggu
        // satu round-trip axios); selebihnya diambil per rentang tampil.
        $now = now();
        $initialEvents = $schedules
            ->flatMap(fn (Schedule $schedule) => $schedule->calendarEvents(
                $now->copy()->startOfWeek()->subDay(),
                $now->copy()->endOfWeek()->addDay(),
            ))
            ->values()
            ->all();

        // Rentang jam kalender mengikuti jadwal paling awal / paling akhir
        // supaya jadwal pagi buta atau malam hari tetap terlihat.
        $earliestHour = $schedules->min(fn (Schedule $schedule) => (int) $schedule->start_time->format('G'));
        $latestHour = $schedules->max(fn (Schedule $schedule) => (int) $schedule->end_time->format('G'));

        return view('bookings.management.index', [
            'academicPeriods' => $academicPeriods,
            'academicPeriod'  => $academicPeriod,
            'activePeriod'    => $activePeriod,
            'units'           => $units,
            'unitFilter'      => $unitFilter,
            'schedules'       => $schedules,
            'initialEvents'   => $initialEvents,
            'slotMinTime'     => sprintf('%02d:00:00', max(0, ($earliestHour ?? 7) - 1)),
            'slotMaxTime'     => sprintf('%02d:00:00', min(24, ($latestHour ?? 21) + 2)),
        ]);
    }

    /**
     * Data event kalender (JSON) untuk FullCalendar di halaman Peminjaman.
     * Kalender bersifat tampil-saja; kelola jadwal ada di halaman Jadwal.
     */
    public function events(Request $request)
    {
        $periodId = $request->query('period');

        if (! $periodId) {
            return response()->json(['events' => []]);
        }

        $from = Carbon::parse($request->query('start') ?? now())->subDay()->startOfDay();
        $until = Carbon::parse($request->query('end') ?? $from->copy()->addWeek())->addDay()->endOfDay();

        $maxUntil = $from->copy()->addMonths(6);

        if ($until->gt($maxUntil)) {
            $until = $maxUntil;
        }

        $events = Schedule::query()
            ->with(['room', 'unit', 'academicPeriod'])
            ->where('academic_period_id', $periodId)
            ->when($request->query('unit'), fn ($query, $unitCode) => $query->whereHas(
                'unit',
                fn ($unitQuery) => $unitQuery->where('code_unit', $unitCode)
            ))
            ->get()
            ->flatMap(fn (Schedule $schedule) => $schedule->calendarEvents($from, $until))
            ->values()
            ->all();

        return response()->json(['events' => $events]);
    }
}
