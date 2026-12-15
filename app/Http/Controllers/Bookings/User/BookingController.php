<?php

namespace App\Http\Controllers\Bookings\User;

use App\Http\Controllers\Concerns\StoresSafeUploads;
use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Booking;
use App\Models\BookingInventory;
use App\Models\BookingRoom;
use App\Models\Inventory;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\StudyProgram;
use App\Models\Unit;
use App\Notifications\BookingStatusUpdated;
use App\Notifications\BookingSubmitted;
use App\Services\NotificationService;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    use StoresSafeUploads;

    /**
     * Halaman "Peminjaman Saya" — statistik, tabel, dan kalender yang
     * mencampur jadwal mata kuliah (bisa difilter tahun ajaran /
     * program studi, default SEMUA jadwal) dengan booking milik user.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $bookings = Booking::with(['unit', 'rooms.room', 'items.inventory'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $stats = [
            'total'     => $bookings->count(),
            'pending'   => $bookings->where('status', 'pending')->count(),
            'approved'  => $bookings->whereIn('status', ['approved'])->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
        ];
        $academicPeriods = AcademicPeriod::query()
            ->orderByDesc('academic_year')
            ->orderByDesc('start_date')
            ->get();
        $periodFilter = $academicPeriods->firstWhere('id', $request->query('period'));

        $studyPrograms = StudyProgram::where('is_active', true)->orderBy('name')->get();

        $prodiParam = (string) $request->query('prodi', '');
        $prodiFilter = $prodiParam !== ''
            ? ($studyPrograms->firstWhere('code', $prodiParam) ?? $studyPrograms->firstWhere('name', $prodiParam))
            : null;

        $semesterParam = $request->query('semester');
        $semesterFilter = is_numeric($semesterParam) ? (int) $semesterParam : null;

        $now = now();
        $weekStart = $now->copy()->startOfWeek()->subDay();
        $weekEnd = $now->copy()->endOfWeek()->addDay();

        $schedules = Schedule::query()
            ->with(['room', 'studyProgram', 'academicPeriod'])
            ->when($periodFilter, fn ($query) => $query->where('academic_period_id', $periodFilter->id))
            ->when($prodiFilter, fn ($query) => $query->whereHas(
                'studyProgram',
                fn ($prodiQuery) => $prodiQuery->where('name', $prodiFilter->name)
            ))
            ->when($semesterFilter, fn ($query) => $query->whereHas(
                'studyProgram',
                fn ($prodiQuery) => $prodiQuery->where('semester', $semesterFilter)
            ))
            ->get();

        $initialScheduleEvents = $schedules
            ->flatMap(fn (Schedule $schedule) => $schedule->calendarEvents($weekStart, $weekEnd))
            ->values()
            ->all();


        $initialEvents = $initialScheduleEvents;

        // Rentang jam kalender mengikuti jadwal pada mode default.
        $earliestHour = $schedules
            ->map(fn (Schedule $schedule) => (int) $schedule->start_time->format('G'))
            ->min();
        $latestHour = $schedules
            ->map(fn (Schedule $schedule) => (int) $schedule->end_time->format('G'))
            ->max();

        return view('bookings.user.index', [
            'bookings'        => $bookings,
            'stats'           => $stats,
            'academicPeriods' => $academicPeriods,
            'periodFilter'    => $periodFilter,
            'studyPrograms'   => $studyPrograms,
            'prodiFilter'     => $prodiFilter,
            'semesterFilter'  => $semesterFilter,
            'units'           => Unit::orderBy('name')->get(),
            'schedules'       => $schedules,
            'initialEvents'   => $initialEvents,
            'slotMinTime'     => sprintf('%02d:00:00', max(0, ($earliestHour ?? 7) - 1)),
            'slotMaxTime'     => sprintf('%02d:00:00', min(24, ($latestHour ?? 21) + 2)),
        ]);
    }


    public function events(Request $request)
    {
        $from = Carbon::parse($request->query('start') ?? now())->startOfDay();
        $until = Carbon::parse($request->query('end') ?? $from->copy()->addWeek())->startOfDay();

        if ($until->gt($maxUntil = $from->copy()->addMonths(6)->startOfDay())) {
            $until = $maxUntil;
        }

        $mode = $request->query('mode') === 'peminjaman' ? 'peminjaman' : 'jadwal';

        if ($mode === 'peminjaman') {
            $unitParam = (string) $request->query('unit', '');
            $unitId = Str::isUuid($unitParam) ? $unitParam : null;

            $bookings = Booking::with(['unit', 'rooms.room', 'items.inventory'])
                ->whereIn('status', ['pending', 'approved', 'completed'])
                ->when($unitId, fn ($query) => $query->where('unit_id', $unitId))
                ->get()
                ->filter(fn (Booking $booking) => $booking->hasSelectedDateInRange($from, $until));

            $events = $bookings
                ->flatMap(fn (Booking $booking) => $this->toCalendarEvents($booking))
                ->values()
                ->all();

            $hours = $bookings->flatMap(fn (Booking $booking) => [
                (int) substr((string) $booking->start_time, 0, 2),
                (int) substr((string) $booking->end_time, 0, 2),
            ]);

            return response()->json([
                'events'      => $events,
                'count'       => $bookings->count(),
                'slotMinTime' => sprintf('%02d:00:00', max(0, ($hours->min() ?? 7) - 1)),
                'slotMaxTime' => sprintf('%02d:00:00', min(24, ($hours->max() ?? 21) + 2)),
            ]);
        }

        // Mode Jadwal — filter tahun ajaran & program studi.
        // data-period bisa berisi sentinel "all"; hanya uuid valid yang dipakai.
        $periodParam = (string) $request->query('period', '');
        $periodId = Str::isUuid($periodParam) ? $periodParam : null;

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
            ->when($periodId, fn ($query) => $query->where('academic_period_id', $periodId))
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

        $earliestHour = $schedules->min(fn (Schedule $schedule) => (int) $schedule->start_time->format('G'));
        $latestHour = $schedules->max(fn (Schedule $schedule) => (int) $schedule->end_time->format('G'));

        return response()->json([
            'events'      => $events,
            'count'       => $schedules->count(),
            'slotMinTime' => sprintf('%02d:00:00', max(0, ($earliestHour ?? 7) - 1)),
            'slotMaxTime' => sprintf('%02d:00:00', min(24, ($latestHour ?? 21) + 2)),
        ]);
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        return view('bookings.user.show', [
            'booking' => $booking->load(['unit', 'user', 'rooms.room', 'items.inventory']),
        ]);
    }

    public function create()
    {
        $view = request()->routeIs('booking.create')
            ? 'bookings.management.create'
            : 'bookings.user.create';

        return view($view, [
            'units'       => Unit::orderBy('name')->get(),
            'rooms'       => Room::orderBy('code')->get(),
            'inventories' => Inventory::whereNull('room_id')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $this->normalizeTimes($request);

            $rules = [
                'unit_id'                => ['required', 'exists:units,id'],
                'activity_name'          => FieldRules::label(255, true, 3),
                'dates'                  => ['required', 'array', 'min:1', 'max:30'],
                'dates.*'                => ['required', 'date', 'after_or_equal:today'],
                'participants'           => FieldRules::number(1, 1000),
                'start_time'             => ['required', 'date_format:H:i'],
                'end_time'               => ['required', 'date_format:H:i', 'after:start_time'],
                'booking_mode'           => FieldRules::enum(['room', 'item', 'both']),
                // Ruangan hanya satu per peminjaman — bukan array lagi.
                'room_id'                => ['required_if:booking_mode,room,both', 'nullable', 'exists:rooms,id'],
                'inventory_ids'          => ['required_if:booking_mode,item,both', 'array', 'min:1', 'max:100'],
                'inventory_ids.*'        => ['exists:inventories,id'],
                'inventory_quantities'   => ['required_if:booking_mode,item,both', 'array'],
                'inventory_quantities.*' => ['integer', 'min:1', 'max:1000'],
                'notes'                  => FieldRules::freeText(500, 3, false),
            ];

            $validated = $request->validate($rules);

            $this->ensureRoomGap($validated);

            $booking = DB::transaction(function () use ($request, $validated) {
                $dates = $this->normalizeDates($validated['dates']);

                $booking = Booking::create([
                    'user_id'       => $request->user()->id,
                    'unit_id'       => $validated['unit_id'],
                    'activity_name' => $validated['activity_name'],
                    'dates'         => $dates->toArray(),
                    'participants'  => $validated['participants'],
                    'start_time'    => $validated['start_time'],
                    'end_time'      => $validated['end_time'],
                    'booking_mode'  => $validated['booking_mode'],
                    'notes'         => $validated['notes'] ?? null,
                    // Waktu pengajuan dibuat — bukan tanggal peminjaman.
                    'date_time'     => now(),
                    'status'        => 'pending',
                ]);

                $this->syncDetails($booking, $validated);

                return $booking;
            });

            NotificationService::notifyByPermissions(['bookings.approve'], new BookingSubmitted([
                'category' => 'booking',
                'title' => 'Pengajuan peminjaman baru',
                'message' => ($request->user()->name ?? 'Pengguna').' mengajukan peminjaman "'.$booking->activity_name.'" ('.$booking->booking_code.').',
                'url' => route('booking.show', $booking),
                'reference_code' => $booking->booking_code,
                'status' => $booking->statusLabel(),
                'actor_name' => $request->user()->name,
                'icon' => 'ri-door-open-line',
                'icon_bg' => 'bg-blue-50 text-blue-700 border-blue-200',
            ]), $request->user()->id);

            ToastMagic::success('Berhasil', 'Pengajuan peminjaman dibuat dan menunggu persetujuan.');

            return redirect($request->routeIs('booking.*') || $request->input('from') === 'management'
                ? route('data-booking')
                : route('data-my-booking'));
        } catch (ValidationException $e) {
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal membuat data. Coba lagi.');

            return back()->withInput();
        }
    }

    public function edit(Booking $booking)
    {
        abort_if(
            $booking->user_id !== Auth::id() && ! Auth::user()->hasPermission('bookings.edit'),
            403
        );

        $view = request()->routeIs('booking.edit')
            ? 'bookings.management.edit'
            : 'bookings.user.edit';

        return view($view, [
            'units'       => Unit::orderBy('name')->get(),
            'rooms'       => Room::orderBy('code')->get(),
            'inventories' => Inventory::whereNull('room_id')->orderBy('name')->get(),
            'booking'     => $booking->load(['rooms', 'items']),
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        abort_if(
            $booking->user_id !== Auth::id() && ! Auth::user()->hasPermission('bookings.edit'),
            403
        );

        // Hanya pengajuan yang masih menunggu yang boleh diubah.
        if ($booking->status !== 'pending') {
            ToastMagic::error('Tidak Bisa Diubah', 'Hanya pengajuan berstatus Pending yang dapat diubah.');

            return redirect($request->routeIs('booking.*') || $request->input('from') === 'management'
                ? route('data-booking')
                : route('data-my-booking'));
        }

        try {
            $this->normalizeTimes($request);

            $rules = [
                'unit_id'                => ['required', 'exists:units,id'],
                'activity_name'          => FieldRules::label(255, true, 3),
                'dates'                  => ['required', 'array', 'min:1', 'max:30'],
                'dates.*'                => ['required', 'date', 'after_or_equal:today'],
                'participants'           => FieldRules::number(1, 1000),
                'start_time'             => ['required', 'date_format:H:i'],
                'end_time'               => ['required', 'date_format:H:i', 'after:start_time'],
                'booking_mode'           => FieldRules::enum(['room', 'item', 'both']),
                // Ruangan hanya satu per peminjaman — bukan array lagi.
                'room_id'                => ['required_if:booking_mode,room,both', 'nullable', 'exists:rooms,id'],
                'inventory_ids'          => ['required_if:booking_mode,item,both', 'array', 'min:1', 'max:100'],
                'inventory_ids.*'        => ['exists:inventories,id'],
                'inventory_quantities'   => ['required_if:booking_mode,item,both', 'array'],
                'inventory_quantities.*' => ['integer', 'min:1', 'max:1000'],
                'notes'                  => FieldRules::freeText(500, 3, false),
            ];

            $validated = $request->validate($rules);

            $this->ensureRoomGap($validated, $booking);

            DB::transaction(function () use ($booking, $validated) {
                $dates = $this->normalizeDates($validated['dates']);

                $booking->update([
                    'unit_id'       => $validated['unit_id'],
                    'activity_name' => $validated['activity_name'],
                    'dates'         => $dates->toArray(),
                    'participants'  => $validated['participants'],
                    'start_time'    => $validated['start_time'],
                    'end_time'      => $validated['end_time'],
                    'booking_mode'  => $validated['booking_mode'],
                    'notes'         => $validated['notes'] ?? null,
                ]);

                $this->syncDetails($booking, $validated);
            });

            ToastMagic::success('Berhasil', 'Pengajuan peminjaman berhasil diperbarui.');

            return redirect($request->routeIs('booking.*') || $request->input('from') === 'management'
                ? route('data-booking')
                : route('data-my-booking'));
        } catch (ValidationException $e) {
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal memperbarui data. Coba lagi.');

            return back()->withInput();
        }
    }

    public function destroy(Request $request, Booking $booking)
    {
        $wantsJson = $request->expectsJson();

        abort_if(
            $booking->user_id !== Auth::id() && ! Auth::user()->hasPermission('bookings.delete'),
            403
        );

        $redirectTo = $request->routeIs('booking.*') || $request->input('from') === 'management'
            ? route('data-booking')
            : route('data-my-booking');

        if ($booking->status !== 'pending') {
            $message = 'Hanya pengajuan berstatus Pending yang dapat dihapus.';

            if ($wantsJson) {
                return response()->json(['title' => 'Gagal Menghapus', 'message' => $message], 422);
            }

            ToastMagic::error('Gagal Menghapus', $message);

            return redirect($redirectTo);
        }

        $code = $booking->booking_code;
        $booking->delete();

        $message = 'Pengajuan "' . $code . '" berhasil dihapus.';

        if ($wantsJson) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect($redirectTo);
    }

    /**
     * Bukti pengembalian ruangan — diinput PEMINJAM (user yang meminjam).
     */
    public function returnRoom(Request $request, Booking $booking, BookingRoom $room)
    {
        return $this->processReturn(
            $request,
            $booking,
            $room,
            'Bukti pengembalian ruangan "' . ($room->room?->code ?? '-') . '" tercatat.'
        );
    }

    /**
     * Bukti pengembalian barang — diinput PEMINJAM (user yang meminjam).
     */
    public function returnItem(Request $request, Booking $booking, BookingInventory $item)
    {
        return $this->processReturn(
            $request,
            $booking,
            $item,
            'Bukti pengembalian barang "' . ($item->inventory?->name ?? '-') . '" tercatat.'
        );
    }

    /**
     * Ubah satu booking menjadi EVENT PER TANGGAL yang dipilih.
     *
     * Setiap tanggal hanya menampilkan event di hari itu sendiri dengan
     * jam mulai/selesai asli — tidak dihubungkan ke tanggal lain supaya
     * blok warna di timeGrid tidak memanjang melewati hari yang dibooking.
     *
     * Warna mengikuti status (solid, dibedakan dari palet program studi):
     * Pending (amber), Disetujui (biru), Selesai (hijau),
     * Ditolak (merah), Dibatalkan (abu).
     */
    private function toCalendarEvents(Booking $booking): array
    {
        $dates = $booking->selectedDates();

        if ($dates === []) {
            $dates = [$booking->date_time ?? now()];
        }

        $start = substr((string) $booking->start_time, 0, 5);
        $end = substr((string) $booking->end_time, 0, 5);

        // Kalender hanya menampilkan kode ruangan (bukan nama).
        $roomCodes = $booking->rooms->pluck('room.code')->filter()->unique()->values();
        $itemCount = $booking->items->count();

        $summary = $roomCodes->implode(', ');
        $itemLabel = $itemCount > 0 ? $itemCount . ' barang' : null;

        // Warna SOLID per status — sengaja dibedakan dari palet program studi
        // yang lembut (pastel) supaya event peminjaman mudah dikenali
        // sekilas di kalender yang mencampur jadwal kuliah + booking.
        $colors = match ($booking->status) {
            'approved'  => ['bg' => '#2563eb', 'fg' => '#ffffff', 'border' => '#1d4ed8'],
            'completed' => ['bg' => '#059669', 'fg' => '#ffffff', 'border' => '#047857'],
            'rejected'  => ['bg' => '#dc2626', 'fg' => '#ffffff', 'border' => '#b91c1c'],
            'cancelled' => ['bg' => '#64748b', 'fg' => '#ffffff', 'border' => '#475569'],
            default     => ['bg' => '#d97706', 'fg' => '#ffffff', 'border' => '#b45309'], // pending
        };

        return collect($dates)
            ->map(function ($date) use ($booking, $start, $end, $summary, $itemLabel, $colors, $dates) {
                $day = $date->format('Y-m-d');

                return [
                    'id'              => $booking->id . '-' . $day,
                    'title'           => $booking->activity_name,
                    'start'           => $day . 'T' . $start . ':00',
                    'end'             => $day . 'T' . $end . ':00',
                    'allDay'          => false,
                    'backgroundColor' => $colors['bg'],
                    'textColor'       => $colors['fg'],
                    'borderColor'     => $colors['border'],
                    'extendedProps'   => [
                        'booking_code' => $booking->booking_code,
                        'unit'         => $booking->unit?->name,
                        'room'         => $summary !== '' ? $summary : '-',
                        'room_code'    => $summary !== '' ? $summary : '-',
                        'extra'        => trim($booking->statusLabel() . ($itemLabel ? ' • ' . $itemLabel : '')),
                        'day'          => $date->translatedFormat('l'),
                        'time'         => $start . ' – ' . $end,
                        'days'         => count($dates),
                        // Label baris khusus booking — menimpa label halaman
                        // supaya kalender yang mencampur jadwal kuliah + booking
                        // tetap menampilkan label yang benar per jenis event.
                        'labels'       => [
                            'title' => 'Kegiatan',
                            'unit'  => 'Unit',
                            'time'  => 'Waktu',
                            'room'  => 'Ruangan',
                            'extra' => 'Status',
                        ],
                    ],
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Jeda minimal (menit) antar peminjaman ruangan yang sama.
     */
    private const ROOM_GAP_MINUTES = 60;

    /** Ubah "HH:MM" / "HH:MM:SS" menjadi menit sejak tengah malam. */
    private function minutesOfDay(string $time): int
    {
        return ((int) substr($time, 0, 2)) * 60 + ((int) substr($time, 3, 2));
    }

    /**
     * Tolak jadwal yang terlalu dekat dengan peminjaman ruangan lain pada
     * tanggal yang sama. Antar peminjaman wajib berjarak minimal 1 jam
     * (dihitung dua arah: sebelum maupun sesudah peminjaman lain).
     */
    private function ensureRoomGap(array $validated, ?Booking $ignore = null): void
    {
        if (! in_array($validated['booking_mode'], ['room', 'both'], true) || empty($validated['room_id'])) {
            return;
        }

        $dates = $this->normalizeDates($validated['dates']);
        $start = $this->minutesOfDay($validated['start_time']);
        $end = $this->minutesOfDay($validated['end_time']);
        $gap = self::ROOM_GAP_MINUTES;

        $rows = BookingRoom::query()
            ->with(['booking', 'room'])
            ->where('room_id', $validated['room_id'])
            ->where(function ($query) use ($dates) {
                foreach ($dates as $date) {
                    $query->orWhereDate('date', $date);
                }
            })
            ->whereHas('booking', function ($query) use ($ignore) {
                $query->whereIn('status', ['pending', 'approved', 'completed']);

                if ($ignore) {
                    $query->where('id', '!=', $ignore->getKey());
                }
            })
            ->get();

        foreach ($rows as $row) {
            $existingStart = $this->minutesOfDay((string) $row->time_start);
            $existingEnd = $this->minutesOfDay((string) $row->time_end);

            $tooClose = $start < $existingEnd + $gap && $end + $gap > $existingStart;

            if ($tooClose) {
                $dateLabel = Carbon::parse($row->date)->translatedFormat('d F Y');

                throw ValidationException::withMessages([
                    'start_time' => 'Ruangan '.($row->room?->code ?? '-')
                        .' sudah dipakai pada '.$dateLabel.' pukul '
                        .substr((string) $row->time_start, 0, 5).'–'
                        .substr((string) $row->time_end, 0, 5)
                        .'. Beri jeda minimal 1 jam untuk persiapan.',
                ]);
            }
        }
    }

    private function normalizeTimes(Request $request): void
    {
        foreach (['start_time', 'end_time'] as $field) {
            $value = (string) $request->input($field, '');

            if ($value !== '') {
                $request->merge([$field => substr($value, 0, 5)]);
            }
        }
    }

    private function syncDetails(Booking $booking, array $validated): void
    {
        $booking->rooms()->delete();
        $booking->items()->delete();

        $dates = $this->normalizeDates($validated['dates']);
        $start = $validated['start_time'];
        $end = $validated['end_time'];


        if (in_array($validated['booking_mode'], ['room', 'both'], true)) {
            foreach ($dates as $date) {
                $booking->rooms()->create([
                    'room_id'    => $validated['room_id'],
                    'date'       => $date,
                    'time_start' => $start,
                    'time_end'   => $end,
                ]);
            }
        }

        if (in_array($validated['booking_mode'], ['item', 'both'], true)) {
            $quantities = $validated['inventory_quantities'] ?? [];

            foreach ($validated['inventory_ids'] ?? [] as $inventoryId) {
                foreach ($dates as $date) {
                    $booking->items()->create([
                        'inventory_id' => $inventoryId,
                        'quantity'     => (int) ($quantities[$inventoryId] ?? 1),
                        'date'         => $date,
                        'time_start'   => $start,
                        'time_end'     => $end,
                    ]);
                }
            }
        }
    }

    /**
     * Normalisasi daftar tanggal: parse, dedupe, urut naik (ascending).
     */
    private function normalizeDates(array $dates): \Illuminate\Support\Collection
    {
        return collect($dates)
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->unique()
            ->sort()
            ->values();
    }

    private function processReturn(Request $request, Booking $booking, BookingRoom|BookingInventory $detail, string $successMessage)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        abort_if($detail->booking_id !== $booking->id, 404);

        $json = fn (string $message, int $status = 422) => response()->json(['ok' => false, 'message' => $message], $status);
        $redirect = redirect()->route('my-booking.show', $booking);

        try {
            if ($booking->status !== 'approved') {
                $message = 'Pengembalian hanya dapat diisi pada pengajuan yang sudah disetujui.';
                if (! $request->expectsJson()) {
                    ToastMagic::error('Gagal', $message);
                }

                return $request->expectsJson() ? $json($message) : $redirect;
            }

            $returnDate = $detail->date?->copy()->startOfDay();

            if ($returnDate && $returnDate->greaterThan(now()->startOfDay())) {
                $message = 'Pengembalian baru dapat diunggah pada tanggal '
                    .$returnDate->translatedFormat('d F Y').'.';

                if (! $request->expectsJson()) {
                    ToastMagic::error('Gagal', $message);
                }

                return $request->expectsJson() ? $json($message) : $redirect;
            }

            $validatedData = $request->validate([
                'return_image' => FieldRules::image(true),
            ], [
                'return_image.required' => 'Foto bukti pengembalian wajib diunggah.',
                'return_image.image'    => 'File yang diunggah harus berupa gambar.',
                'return_image.mimes'    => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'return_image.max'      => 'Ukuran gambar maksimal 5 MB.',
            ]);

            $validatedData['return_image'] = $this->storeSafeImage(
                $request->file('return_image'),
                'booking-img'
            );

            $oldImage = $detail->return_image;

            // Yang mengisi pengembalian adalah PEMINJAM.
            $detail->update([
                'returned_by'  => $request->user()?->name,
                'returned_at'  => now(),
                'return_image' => $validatedData['return_image'],
            ]);

            // Hapus bukti lama bila ini penggantian agar tidak menumpuk.
            if ($oldImage && $oldImage !== $validatedData['return_image']) {
                Storage::delete($oldImage);
            }

            if (! $request->expectsJson()) {
                ToastMagic::success('Berhasil', $successMessage);
            }

            if ($request->expectsJson()) {
                $detail->refresh();
                $isRoom = $detail instanceof BookingRoom;
                $detail->load($isRoom ? 'room' : 'inventory');

                $label = $isRoom ? ($detail->room?->name ?? 'Ruangan') : ($detail->inventory?->name ?? 'Barang');
                $sub = 'Kode: '.($isRoom
                    ? ($detail->room?->code ?? '-')
                    : ($detail->inventory?->code ?? '-')).($isRoom ? '' : ' • Qty: '.$detail->quantity);

                return response()->json([
                    'ok'      => true,
                    'message' => $successMessage,
                    'html'    => view('bookings.user.partials.return-detail', [
                        'row'     => $detail,
                        'booking' => $booking,
                        'isRoom'  => $isRoom,
                        'label'   => $label,
                        'sub'     => $sub,
                    ])->render(),
                ]);
            }

            return $redirect;
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            if (! $request->expectsJson()) {
                ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'ok'      => false,
                    'message' => $message,
                    'errors'  => $e->validator->errors(),
                ], 422);
            }

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            $message = 'Gagal menyimpan bukti pengembalian. Coba lagi.';
            if (! $request->expectsJson()) {
                ToastMagic::error('Error', $message);
            }

            if ($request->expectsJson()) {
                return $json($message, 500);
            }

            return back();
        }
    }
}
