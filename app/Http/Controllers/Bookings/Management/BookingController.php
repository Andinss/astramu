<?php

namespace App\Http\Controllers\Bookings\Management;

use App\Exports\BookingsExport;
use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\StudyProgram;
use App\Notifications\BookingStatusUpdated;
use App\Services\NotificationService;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class BookingController extends Controller
{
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

        $studyPrograms = StudyProgram::where('is_active', true)->orderBy('name')->get();

        $prodiParam = (string) $request->query('prodi', '');
        $prodiFilter = $prodiParam !== ''
            ? ($studyPrograms->firstWhere('code', $prodiParam) ?? $studyPrograms->firstWhere('name', $prodiParam))
            : null;

        $semesterParam = $request->query('semester');
        $semesterFilter = is_numeric($semesterParam) ? (int) $semesterParam : null;

        $schedulesQuery = $academicPeriod
            ? $academicPeriod->schedules()->with(['room', 'studyProgram'])
            : null;

        if ($schedulesQuery && $prodiFilter) {
            $schedulesQuery->whereHas(
                'studyProgram',
                fn ($query) => $query->where('name', $prodiFilter->name)
            );
        }

        if ($schedulesQuery && $semesterFilter) {
            $schedulesQuery->whereHas(
                'studyProgram',
                fn ($query) => $query->where('semester', $semesterFilter)
            );
        }

        $schedules = $schedulesQuery ? $schedulesQuery->get() : collect();

        $now = now();
        $initialEvents = $schedules
            ->flatMap(fn (Schedule $schedule) => $schedule->calendarEvents(
                $now->copy()->startOfWeek()->subDay(),
                $now->copy()->endOfWeek()->addDay(),
            ))
            ->values()
            ->all();

        $earliestHour = $schedules->min(fn (Schedule $schedule) => (int) $schedule->start_time->format('G'));
        $latestHour = $schedules->max(fn (Schedule $schedule) => (int) $schedule->end_time->format('G'));

        $bookings = Booking::with(['unit', 'user', 'rooms.room', 'items.inventory'])
            ->latest()
            ->get();

        $stats = [
            'total' => $bookings->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'approved' => $bookings->where('status', 'approved')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
        ];

        return view('bookings.management.index', [
            'academicPeriods' => $academicPeriods,
            'academicPeriod' => $academicPeriod,
            'activePeriod' => $activePeriod,
            'studyPrograms' => $studyPrograms,
            'prodiFilter' => $prodiFilter,
            'semesterFilter' => $semesterFilter,
            'schedules' => $schedules,
            'initialEvents' => $initialEvents,
            'slotMinTime' => sprintf('%02d:00:00', max(0, ($earliestHour ?? 7) - 1)),
            'slotMaxTime' => sprintf('%02d:00:00', min(24, ($latestHour ?? 21) + 2)),
            'bookings' => $bookings,
            'stats' => $stats,
        ]);
    }

    /**
     * Data event kalender (JSON) untuk FullCalendar di halaman Peminjaman.
     * Kalender bersifat tampil-saja; kelola jadwal ada di halaman Jadwal.
     */
    public function events(Request $request)
    {
        // data-period dari kalender: hanya uuid valid yang dipakai sebagai
        // filter (sentinel "all" / kosong berarti tidak ada jadwal ditandai).
        $periodId = $request->query('period');

        if (! is_string($periodId) || ! Str::isUuid($periodId)) {
            return response()->json([
                'events' => [],
                'count' => 0,
                'slotMinTime' => '07:00:00',
                'slotMaxTime' => '21:00:00',
            ]);
        }

        $from = Carbon::parse($request->query('start') ?? now())->subDay()->startOfDay();
        $until = Carbon::parse($request->query('end') ?? $from->copy()->startOfWeek())->addDay()->endOfDay();

        $maxUntil = $from->copy()->addMonths(6);

        if ($until->gt($maxUntil)) {
            $until = $maxUntil;
        }

        $prodiParam = (string) $request->query('prodi', '');
        $prodiFilter = $prodiParam !== ''
            ? StudyProgram::query()
                ->where('code', $prodiParam)
                ->orWhere('name', $prodiParam)
                ->first()
            : null;

        $semesterParam = $request->query('semester');
        $semesterFilter = is_numeric($semesterParam) ? (int) $semesterParam : null;

        $schedules = Schedule::query()
            ->with(['room', 'studyProgram', 'academicPeriod'])
            ->where('academic_period_id', $periodId)
            ->when($prodiFilter || $semesterFilter, fn ($query) => $query->whereHas(
                'studyProgram',
                function ($prodiQuery) use ($prodiFilter, $semesterFilter) {
                    if ($prodiFilter) {
                        $prodiQuery->where('name', $prodiFilter->name);
                    }

                    if ($semesterFilter) {
                        $prodiQuery->where('semester', $semesterFilter);
                    }
                }
            ))
            ->get();

        $events = $schedules
            ->flatMap(fn (Schedule $schedule) => $schedule->calendarEvents($from, $until))
            ->values()
            ->all();

        // Jumlah jadwal + rentang jam ikut dikirim karena filter kalender
        // dikerjakan tanpa reload halaman: JS yang memperbaruinya.
        $earliestHour = $schedules->min(fn (Schedule $schedule) => (int) $schedule->start_time->format('G'));
        $latestHour = $schedules->max(fn (Schedule $schedule) => (int) $schedule->end_time->format('G'));

        return response()->json([
            'events' => $events,
            'count' => $schedules->count(),
            'slotMinTime' => sprintf('%02d:00:00', max(0, ($earliestHour ?? 7) - 1)),
            'slotMaxTime' => sprintf('%02d:00:00', min(24, ($latestHour ?? 21) + 2)),
        ]);
    }

    /**
     * Detail satu pengajuan peminjaman (sisi manajemen).
     */
    public function show(Booking $booking)
    {
        $booking->load(['unit', 'user', 'rooms.room', 'items.inventory']);

        return view('bookings.management.show', compact('booking'));
    }

    /**
     * Setujui / tolak pengajuan peminjaman.
     */
    public function approve(Request $request, Booking $booking)
    {
        try {
            if ($booking->status === 'completed') {
                ToastMagic::error('Gagal', 'Peminjaman yang sudah selesai tidak dapat diubah lagi.');

                return redirect()->route('booking.show', $booking);
            }

            $validated = $request->validate([
                'status' => FieldRules::enum(['approved', 'rejected']),
                'reject_reason' => ['required_if:status,rejected', 'nullable', ...FieldRules::freeText(500, 3, false)],
            ]);

            $booking->update([
                'status' => $validated['status'],
                'reject_reason' => $validated['reject_reason'] ?? null,
            ]);

            $booking->loadMissing('user');
            $isApproved = $validated['status'] === 'approved';
            NotificationService::notifyUser($booking->user, new BookingStatusUpdated([
                'category' => 'booking',
                'title' => $isApproved ? 'Peminjaman disetujui' : 'Peminjaman ditolak',
                'message' => $isApproved
                    ? 'Pengajuan peminjaman "'.$booking->activity_name.'" ('.$booking->booking_code.') telah disetujui.'
                    : 'Pengajuan peminjaman "'.$booking->activity_name.'" ('.$booking->booking_code.') ditolak.'.(!empty($validated['reject_reason']) ? ' Alasan: '.$validated['reject_reason'] : ''),
                'url' => route('my-booking.show', $booking),
                'reference_code' => $booking->booking_code,
                'status' => $booking->statusLabel(),
                'actor_name' => $request->user()?->name,
                'icon' => $isApproved ? 'ri-checkbox-circle-line' : 'ri-close-circle-line',
                'icon_bg' => $isApproved ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-red-50 text-red-600 border-red-200',
            ]), $request->user()?->id);

            ToastMagic::success(
                'Berhasil',
                $isApproved
                    ? 'Pengajuan "'.$booking->booking_code.'" disetujui.'
                    : 'Pengajuan "'.$booking->booking_code.'" ditolak.'
            );

            return redirect()->route('booking.show', $booking);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal memperbarui status. Coba lagi.');

            return back();
        }
    }

    /**
     * Tandai peminjaman selesai — admin memeriksa dulu bukti pengembalian.
     */
    public function complete(Request $request, Booking $booking)
    {
        try {
            if ($booking->status !== 'approved') {
                ToastMagic::error('Gagal', 'Hanya pengajuan berstatus Disetujui yang dapat ditandai selesai.');

                return redirect()->route('booking.show', $booking);
            }

            $request->validate([
                'verified' => 'required|accepted',
            ], [
                'verified.required' => 'Centang dulu pernyataan pemeriksaan bukti pengembalian.',
                'verified.accepted' => 'Centang dulu pernyataan pemeriksaan bukti pengembalian.',
            ]);

            $total = $booking->rooms()->count() + $booking->items()->count();

            $verified = $booking->rooms()
                ->whereNotNull('returned_at')
                ->whereNotNull('return_image')
                ->count()
                + $booking->items()
                    ->whereNotNull('returned_at')
                    ->whereNotNull('return_image')
                    ->count();

            if ($total === 0 || $verified !== $total) {
                $missing = max(0, $total - $verified);

                ToastMagic::error(
                    'Belum Bisa Selesai',
                    'Masih ada '.$missing.' baris yang belum memiliki bukti pengembalian. Periksa dulu buktinya.'
                );

                return redirect()->route('booking.show', $booking);
            }

            $booking->update(['status' => 'completed']);

            $booking->loadMissing('user');
            NotificationService::notifyUser($booking->user, new BookingStatusUpdated([
                'category' => 'booking',
                'title' => 'Peminjaman selesai',
                'message' => 'Peminjaman "'.$booking->activity_name.'" ('.$booking->booking_code.') telah ditandai selesai.',
                'url' => route('my-booking.show', $booking),
                'reference_code' => $booking->booking_code,
                'status' => $booking->statusLabel(),
                'actor_name' => $request->user()?->name,
                'icon' => 'ri-check-double-line',
                'icon_bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ]), $request->user()?->id);

            ToastMagic::success('Berhasil', 'Peminjaman "'.$booking->booking_code.'" ditandai selesai.');

            return redirect()->route('booking.show', $booking);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal menandai selesai. Coba lagi.');

            return back();
        }
    }

    /**
     * Export data peminjaman — Excel (Unduh) atau halaman cetak/PDF.
     * Filter status, unit, fasilitas & rentang tanggal dari form modal.
     */
    public function export(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $bookings = $this->baseBookingQuery($request)->get()->sortByDesc('date_time')->values();

        if (($request->export_format ?? 'pdf') === 'pdf') {
            return response()->view('bookings.management.print', $this->printContext($request, $bookings));
        }

        return Excel::download(new BookingsExport($bookings), 'peminjaman-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Halaman cetak peminjaman (dipakai Export PDF).
     */
    public function print(Request $request)
    {
        $bookings = $this->baseBookingQuery($request)->get()->sortByDesc('date_time')->values();

        return response()->view('bookings.management.print', $this->printContext($request, $bookings));
    }

    /**
     * Query dasar peminjaman yang dipakai export & print.
     */
    private function baseBookingQuery(Request $request): Builder
    {
        $status = $request->input('status');
        $unit = $request->input('unit');
        $fasilitas = $request->input('fasilitas');
        $from = $request->input('tanggal_awal');
        $to = $request->input('tanggal_akhir');

        return Booking::query()
            ->with(['user', 'unit', 'rooms.room', 'items.inventory'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($unit, fn ($query) => $query->whereHas('user', fn ($q) => $q
                ->whereHas('unit', fn ($q2) => $q2->where('name', $unit))))
            ->when($fasilitas, fn ($query) => $query->whereHas('rooms', fn ($q) => $q
                ->whereHas('room', fn ($q2) => $q2->where('code', $fasilitas))))
            ->when($from, fn ($query) => $query->whereDate('date_time', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('date_time', '<=', $to));
    }

    /**
     * Data view halaman cetak peminjaman.
     */
    private function printContext(Request $request, Collection $bookings): array
    {
        $status = $request->input('status');
        $statusLabel = match ($status) {
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            'completed' => 'Selesai',
            default => null,
        };

        $from = $request->input('tanggal_awal');
        $to = $request->input('tanggal_akhir');

        return [
            'bookings' => $bookings,
            'statusLabel' => $statusLabel,
            'unitFilter' => $request->input('unit'),
            'fasilitasFilter' => $request->input('fasilitas'),
            'dateRange' => ($from || $to) ? trim(($from ?? '').' s/d '.($to ?? '')) : null,
        ];
    }
}
