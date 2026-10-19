<?php

namespace App\Http\Controllers\Schedule\Management;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Unit;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    /**
     * Halaman Jadwal: form tambah jadwal + daftar jadwal
     * per tahun ajaran & fakultas.
     */
    public function index(Request $request)
    {
        $academicPeriods = AcademicPeriod::query()
            ->orderByDesc('academic_year')
            ->orderByDesc('start_date')
            ->get();

        $activePeriod = $academicPeriods->firstWhere('is_active', true);

        $academicPeriod = $academicPeriods->firstWhere('id', $request->query('period'))
            ?? $activePeriod
            ?? $academicPeriods->first();

        // Filter fakultas (dropdown di atas tabel) — hanya unit aktif,
        // dipilih lewat kode unit (code_unit) supaya tidak bocor uuid di URL.
        $units = Unit::where('is_active', true)->orderBy('name')->get();
        $unitFilter = $units->firstWhere('code_unit', $request->query('unit'));

        // Urut: hari (Senin..Minggu) lalu jam mulai.
        $schedulesQuery = $academicPeriod
            ? $academicPeriod->schedules()->with(['room', 'unit'])
            : null;

        if ($schedulesQuery && $unitFilter) {
            $schedulesQuery->where('unit_id', $unitFilter->id);
        }

        $schedules = $schedulesQuery
            ? $schedulesQuery->get()
                ->sortBy(fn (Schedule $schedule) => [
                    Schedule::DAY_INDEX[$schedule->day_of_week] ?? 0,
                    $schedule->start_time->format('H:i'),
                ])
                ->values()
            : collect();

        return view('schedule.management.index', [
            'academicPeriods' => $academicPeriods,
            'academicPeriod'  => $academicPeriod,
            'activePeriod'    => $activePeriod,
            'units'           => $units,
            'unitFilter'      => $unitFilter,
            'schedules'       => $schedules,
            'rooms'           => Room::where('is_active', true)->orderBy('code')->get(),
        ]);
    }

    /**
     * Simpan jadwal baru (form biasa, tanpa AJAX).
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'academic_period_id' => ['required', 'exists:academic_periods,id'],
                'unit_id'            => ['nullable', 'exists:units,id'],
                'room_id'            => ['required', 'exists:rooms,id'],
                'course'             => ['required', 'string', 'max:255'],
                'lecturer'           => ['required', 'string', 'max:255'],
                'day_of_week'        => ['required', 'in:' . implode(',', Schedule::DAYS)],
                'start_time'         => ['required', 'date_format:H:i'],
                'end_time'           => ['required', 'date_format:H:i', 'after:start_time'],
            ]);

            // Tolak bentrok ruangan: tahun ajaran + ruangan + hari sama,
            // rentang jam tabrakan (overlap).
            $conflict = Schedule::query()
                ->with('room')
                ->where('academic_period_id', $validated['academic_period_id'])
                ->where('room_id', $validated['room_id'])
                ->where('day_of_week', $validated['day_of_week'])
                ->get()
                ->first(fn (Schedule $schedule) => $schedule->start_time->format('H:i') < $validated['end_time']
                    && $schedule->end_time->format('H:i') > $validated['start_time']);

            if ($conflict) {
                throw ValidationException::withMessages([
                    'room_id' => 'Ruangan ' . ($conflict->room?->code ?? '-')
                        . ' sudah dipakai ' . ucfirst($conflict->day_of_week)
                        . ' pukul ' . $conflict->start_time->format('H:i') . '–' . $conflict->end_time->format('H:i')
                        . ' (' . $conflict->course . ').',
                ]);
            }

            $schedule = Schedule::create($validated);

            ToastMagic::success('Berhasil', 'Jadwal "' . $validated['course'] . '" berhasil ditambahkan.');

            return redirect()->route('data-schedule', [
                'period' => $schedule->academic_period_id,
                'unit'   => $schedule->unit?->code_unit,
            ]);
        } catch (ValidationException $e) {
            ToastMagic::error('Validasi Gagal', implode("\n", $e->validator->errors()->all()));

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal menyimpan jadwal. ' . $e->getMessage());

            return back()->withInput();
        }
    }

    /**
     * Hapus jadwal (tombol .btn-ajax-delete di tabel daftar jadwal).
     */
    public function destroy(Request $request, Schedule $schedule)
    {
        $course = $schedule->course;
        $periodId = $schedule->academic_period_id;
        $unitCode = $schedule->unit?->code_unit;

        $schedule->delete();

        $message = 'Jadwal "' . $course . '" berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-schedule', [
            'period' => $periodId,
            'unit'   => $unitCode,
        ]);
    }
}
