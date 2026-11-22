<?php

namespace App\Http\Controllers\Bookings\User;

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
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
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
        $prodiFilter = $studyPrograms->firstWhere('code', $request->query('prodi'));

        // Kalender mencampur DUA jenis event:
        // 1. Jadwal mata kuliah (warna per program studi, sama dengan
        //    halaman Peminjaman management) — disuntik untuk minggu
        //    berjalan, mengikuti filter tahun ajaran / program studi di
        //    atas kalender.
        // 2. Booking milik user (warna per status) — disuntik juga,
        //    ditampilkan DI ATAS jadwal (urutan akhir array) dan TIDAK
        //    ikut difilter, supaya peminjaman user selalu terlihat.
        $now = now();
        $weekStart = $now->copy()->startOfWeek()->subDay();
        $weekEnd = $now->copy()->endOfWeek()->addDay();

        $schedules = Schedule::query()
            ->with(['room', 'studyProgram', 'academicPeriod'])
            ->when($periodFilter, fn ($query) => $query->where('academic_period_id', $periodFilter->id))
            ->when($prodiFilter, fn ($query) => $query->where('study_program_id', $prodiFilter->id))
            ->get();

        $initialScheduleEvents = $schedules
            ->flatMap(fn (Schedule $schedule) => $schedule->calendarEvents($weekStart, $weekEnd))
            ->values()
            ->all();

        $initialBookingEvents = $bookings
            ->filter(fn (Booking $booking) => $booking->hasSelectedDateInRange($weekStart, $weekEnd)
                && in_array($booking->status, ['pending', 'approved', 'completed'], true))
            ->map(fn (Booking $booking) => $this->toCalendarEvent($booking))
            ->values()
            ->all();

        $initialEvents = array_merge($initialScheduleEvents, $initialBookingEvents);

        // Rentang jam kalender mengikuti jadwal / booking paling awal
        // dan paling akhir supaya tidak ada event yang terpotong.
        $earliestHour = $schedules
            ->map(fn (Schedule $schedule) => (int) $schedule->start_time->format('G'))
            ->concat($bookings->map(fn (Booking $booking) => (int) substr((string) $booking->start_time, 0, 2)))
            ->min();
        $latestHour = $schedules
            ->map(fn (Schedule $schedule) => (int) $schedule->end_time->format('G'))
            ->concat($bookings->map(fn (Booking $booking) => (int) substr((string) $booking->end_time, 0, 2)))
            ->max();

        return view('bookings.user.index', [
            'bookings'        => $bookings,
            'stats'           => $stats,
            'academicPeriods' => $academicPeriods,
            'periodFilter'    => $periodFilter,
            'studyPrograms'   => $studyPrograms,
            'prodiFilter'     => $prodiFilter,
            'schedules'       => $schedules,
            'initialEvents'   => $initialEvents,
            'slotMinTime'     => sprintf('%02d:00:00', max(0, ($earliestHour ?? 7) - 1)),
            'slotMaxTime'     => sprintf('%02d:00:00', min(24, ($latestHour ?? 21) + 2)),
        ]);
    }

    /**
     * Data event kalender (JSON) untuk FullCalendar di halaman
     * "Peminjaman Saya" — mencampur jadwal mata kuliah (bisa difilter
     * tahun ajaran / program studi lewat query `period` & `prodi`) dengan
     * booking milik user yang login (booking rejected / cancelled tidak
     * ditampilkan karena tidak menempati jadwal; booking tidak ikut
     * difilter). Booking tampil di atas jadwal.
     */
    public function events(Request $request)
    {
        $from = Carbon::parse($request->query('start') ?? now())->startOfDay();
        $until = Carbon::parse($request->query('end') ?? $from->copy()->addWeek())->startOfDay();

        // Batasi rentang maksimal 6 bulan per tarikan (jaga-jaga).
        if ($until->gt($maxUntil = $from->copy()->addMonths(6)->startOfDay())) {
            $until = $maxUntil;
        }

        // Filter tahun ajaran / program studi dari kalender (data-period
        // bisa berisi sentinel "all" — hanya uuid valid yang dipakai sebagai
        // filter; data-prodi berisi kode prodi, dipetakan ke prodi id).
        $periodParam = (string) $request->query('period', '');
        $periodId = Str::isUuid($periodParam) ? $periodParam : null;

        $prodiCode = (string) $request->query('prodi', '');
        $prodiFilter = $prodiCode !== ''
            ? StudyProgram::query()->where('code', $prodiCode)->first()
            : null;

        // 1. Jadwal mata kuliah di rentang tampil (dipotong otomatis ke
        //    tahun ajaran masing-masing jadwal oleh calendarEvents();
        //    difilter tahun ajaran / program studi sesuai pilihan di kalender).
        $schedules = Schedule::query()
            ->with(['room', 'studyProgram', 'academicPeriod'])
            ->when($periodId, fn ($query) => $query->where('academic_period_id', $periodId))
            ->when($prodiFilter, fn ($query) => $query->where('study_program_id', $prodiFilter->id))
            ->get();

        $scheduleEvents = $schedules
            ->flatMap(fn (Schedule $schedule) => $schedule->calendarEvents($from, $until))
            ->values()
            ->all();

        // 2. Booking milik user (di atas jadwal) — TIDAK ikut difilter
        //    supaya peminjaman user tetap terlihat walau filter jadwal
        //    sedang aktif.
        $bookings = Booking::with(['unit', 'rooms.room', 'items.inventory'])
            ->where('user_id', Auth::id())
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->get()
            ->filter(fn (Booking $booking) => $booking->hasSelectedDateInRange($from, $until));

        $bookingEvents = $bookings
            ->map(fn (Booking $booking) => $this->toCalendarEvent($booking))
            ->values()
            ->all();

        // Jumlah jadwal + rentang jam ikut dikirim karena filter kalender
        // dikerjakan tanpa reload halaman: JS yang memperbaruinya.
        $earliestHour = $schedules
            ->map(fn (Schedule $schedule) => (int) $schedule->start_time->format('G'))
            ->concat($bookings->map(fn (Booking $booking) => (int) substr((string) $booking->start_time, 0, 2)))
            ->min();
        $latestHour = $schedules
            ->map(fn (Schedule $schedule) => (int) $schedule->end_time->format('G'))
            ->concat($bookings->map(fn (Booking $booking) => (int) substr((string) $booking->end_time, 0, 2)))
            ->max();

        return response()->json([
            'events'      => array_merge($scheduleEvents, $bookingEvents),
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
        return view('bookings.user.create', $this->formData());
    }

    public function store(Request $request)
    {
        try {
            $this->normalizeTimes($request);

            $validated = $request->validate($this->rules());

            DB::transaction(function () use ($request, $validated) {
                $dates = $this->normalizeDates($validated['dates']);

                $booking = Booking::create([
                    'user_id'       => $request->user()->id,
                    'unit_id'       => $validated['unit_id'],
                    'activity_name' => $validated['activity_name'],
                    'date'          => $dates->first(),
                    'dates'         => $dates->toArray(),
                    'participants'  => $validated['participants'],
                    'start_time'    => $validated['start_time'],
                    'end_time'      => $validated['end_time'],
                    'booking_mode'  => $validated['booking_mode'],
                    'notes'         => $validated['notes'] ?? null,
                    'status'        => 'pending',
                ]);

                $this->syncDetails($booking, $validated);
            });

            ToastMagic::success('Berhasil', 'Pengajuan peminjaman dibuat dan menunggu persetujuan.');

            return redirect()->route('data-my-booking');
        } catch (ValidationException $e) {
            ToastMagic::error('Validasi Gagal', implode("\n", $e->validator->errors()->all()));

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal membuat data! ' . $e->getMessage());

            return back()->withInput();
        }
    }

    public function edit(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        return view('bookings.user.edit', array_merge($this->formData(), [
            'booking' => $booking->load(['rooms', 'items']),
        ]));
    }

    public function update(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        // Hanya pengajuan yang masih menunggu yang boleh diubah.
        if ($booking->status !== 'pending') {
            ToastMagic::error('Tidak Bisa Diubah', 'Hanya pengajuan berstatus Pending yang dapat diubah.');

            return redirect()->route('data-my-booking');
        }

        try {
            $this->normalizeTimes($request);

            $validated = $request->validate($this->rules());

            DB::transaction(function () use ($booking, $validated) {
                $dates = $this->normalizeDates($validated['dates']);

                $booking->update([
                    'unit_id'       => $validated['unit_id'],
                    'activity_name' => $validated['activity_name'],
                    'date'          => $dates->first(),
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

            return redirect()->route('data-my-booking');
        } catch (ValidationException $e) {
            ToastMagic::error('Validasi Gagal', implode("\n", $e->validator->errors()->all()));

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal memperbarui data! ' . $e->getMessage());

            return back()->withInput();
        }
    }

    public function destroy(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if ($booking->status !== 'pending') {
            ToastMagic::error('Gagal Menghapus', 'Hanya pengajuan berstatus Pending yang dapat dihapus.');

            return redirect()->route('data-my-booking');
        }

        $booking->delete();

        ToastMagic::success('Berhasil', 'Pengajuan "' . $booking->booking_code . '" berhasil dihapus.');

        return redirect()->route('data-my-booking');
    }

    /**
     * Bukti pengembalian ruangan — diinput PEMINJAM (user yang meminjam)
     * setelah admin mencatat serah terima.
     */
    public function returnRoom(Request $request, Booking $booking, BookingRoom $room)
    {
        return $this->processReturn(
            $request,
            $booking,
            $room,
            'Bukti pengembalian ruangan "' . ($room->room?->name ?? '-') . '" tercatat.'
        );
    }

    /**
     * Bukti pengembalian barang — diinput PEMINJAM (user yang meminjam)
     * setelah admin mencatat serah terima.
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
     * Ubah satu booking menjadi event FullCalendar.
     * Warna mengikuti status (solid, dibedakan dari palet program studi):
     * Pending (amber), Disetujui (biru), Selesai (hijau),
     * Ditolak (merah), Dibatalkan (abu).
     */
    private function toCalendarEvent(Booking $booking): array
    {
        $dates = $booking->selectedDates();
        $startDate = $dates[0] ?? $booking->date;
        $endDate = $dates[count($dates) - 1] ?? $startDate;

        $date = $startDate->format('Y-m-d');
        $start = substr((string) $booking->start_time, 0, 5);
        $end = substr((string) $booking->end_time, 0, 5);

        $roomNames = $booking->rooms->pluck('room.name')->filter();
        $itemCount = $booking->items->count();

        $summary = $roomNames->implode(', ');

        if ($itemCount > 0) {
            $summary = $summary !== ''
                ? $summary . ' • ' . $itemCount . ' barang'
                : $itemCount . ' barang';
        }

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

        return [
            'id'              => $booking->id,
            'title'           => $booking->activity_name,
            'start'           => $date . 'T' . $start . ':00',
            'end'             => $endDate->format('Y-m-d') . 'T' . $end . ':00',
            'backgroundColor' => $colors['bg'],
            'textColor'       => $colors['fg'],
            'borderColor'     => $colors['border'],
            'extendedProps'   => [
                'booking_code' => $booking->booking_code,
                'unit'         => $booking->unit?->name,
                'room'         => $summary !== '' ? $summary : '-',
                'extra'        => $booking->statusLabel(),
                'day'          => $startDate->translatedFormat('l'),
                'time'         => $start . ' – ' . $end,
                'days'         => count($dates),
                // Label baris khusus booking — menimpa label halaman
                // supaya kalender yang mencampur jadwal kuliah + booking
                // tetap menampilkan label yang benar per jenis event.
                'labels'       => [
                    'title' => 'Kegiatan',
                    'unit'  => 'Unit',
                    'time'  => 'Waktu',
                    'room'  => 'Peminjaman',
                    'extra' => 'Status',
                ],
            ],
        ];
    }

    /**
     * Aturan validasi pengajuan (dipakai store & update).
     */
    private function rules(): array
    {
        return [
            'unit_id'                => 'required|exists:units,id',
            'activity_name'          => 'required|string|max:255',
            'dates'                  => 'required|array|min:1',
            'dates.*'                => 'required|date|after_or_equal:today',
            'participants'           => 'required|integer|min:1',
            'start_time'             => 'required|date_format:H:i',
            'end_time'               => 'required|date_format:H:i|after:start_time',
            'booking_mode'           => 'required|in:room,item,both',
            // Ruangan hanya satu per peminjaman — bukan array lagi.
            'room_id'                => 'required_if:booking_mode,room,both|nullable|exists:rooms,id',
            'inventory_ids'          => 'required_if:booking_mode,item,both|array|min:1',
            'inventory_ids.*'        => 'exists:inventories,id',
            'inventory_quantities'   => 'required_if:booking_mode,item,both|array',
            'inventory_quantities.*' => 'integer|min:1',
            'notes'                  => 'nullable|string|max:500',
        ];
    }

    /**
     * Data umum form tambah / ubah (unit, ruangan, inventaris).
     */
    private function formData(): array
    {
        return [
            'units'       => Unit::orderBy('name')->get(),
            'rooms'       => Room::orderBy('name')->get(),
            'inventories' => Inventory::orderBy('name')->get(),
        ];
    }

    /**
     * Input <input type="time"> bisa mengirim "H:i:SS" — potong ke "H:i"
     * supaya lolos validasi date_format:H:i.
     */
    private function normalizeTimes(Request $request): void
    {
        foreach (['start_time', 'end_time'] as $field) {
            $value = (string) $request->input($field, '');

            if ($value !== '') {
                $request->merge([$field => substr($value, 0, 5)]);
            }
        }
    }

    /**
     * Simpan detail ruangan (booking_rooms) & barang (booking_item)
     * sesuai booking_mode — dipakai store & update (dalam transaksi).
     */
    private function syncDetails(Booking $booking, array $validated): void
    {
        $booking->rooms()->delete();
        $booking->items()->delete();

        $dates = $this->normalizeDates($validated['dates']);
        $start = $validated['start_time'];
        $end = $validated['end_time'];

        // Satu baris booking_rooms / booking_item per (ruangan/barang × tanggal),
        // sehingga Serah Terima & Pengembalian per hari berjalan independen.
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

    /**
     * Proses unggah bukti pengembalian OLEH PEMINJAM (ruangan & barang).
     * Saat seluruh baris sudah dikembalikan, status booking menjadi Completed.
     */
    private function processReturn(Request $request, Booking $booking, BookingRoom|BookingInventory $detail, string $successMessage)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        abort_if($detail->booking_id !== $booking->id, 404);

        try {
            if ($booking->status !== 'approved') {
                ToastMagic::error('Gagal', 'Pengembalian hanya dapat diisi pada pengajuan yang sudah disetujui.');

                return redirect()->route('my-booking.show', $booking);
            }

            if (! $detail->isHandedOver()) {
                ToastMagic::error('Gagal', 'Baris ini belum diserahkan, sehingga belum dapat dikembalikan.');

                return redirect()->route('my-booking.show', $booking);
            }

            if ($detail->isReturned()) {
                ToastMagic::error('Gagal', 'Baris ini sudah pernah dikembalikan.');

                return redirect()->route('my-booking.show', $booking);
            }

            $validatedData = $request->validate([
                'return_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            ], [
                'return_image.required' => 'Foto bukti pengembalian wajib diunggah.',
                'return_image.image'    => 'File yang diunggah harus berupa gambar.',
                'return_image.mimes'    => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'return_image.max'      => 'Ukuran gambar maksimal 5 MB.',
            ]);

            $validatedData['return_image'] = $request->file('return_image')->store('booking-img');

            // Yang mengisi pengembalian adalah PEMINJAM.
            $detail->update([
                'returned_by'  => $request->user()?->name,
                'returned_at'  => now(),
                'return_image' => $validatedData['return_image'],
            ]);

            $this->markCompletedIfAllReturned($booking);

            ToastMagic::success('Berhasil', $successMessage);

            return redirect()->route('my-booking.show', $booking);
        } catch (ValidationException $e) {
            ToastMagic::error('Validasi Gagal', implode("\n", $e->validator->errors()->all()));

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal menyimpan bukti pengembalian! ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Jika semua baris booking_rooms & booking_item sudah dikembalikan,
     * ubah status booking menjadi completed.
     */
    private function markCompletedIfAllReturned(Booking $booking): void
    {
        $allRoomsReturned = $booking->rooms()->whereNull('returned_at')->count() === 0;
        $allItemsReturned = $booking->items()->whereNull('returned_at')->count() === 0;

        $hasRooms = $booking->rooms()->exists();
        $hasItems = $booking->items()->exists();

        if (($hasRooms || $hasItems) && $allRoomsReturned && $allItemsReturned) {
            $booking->update(['status' => 'completed']);
        }
    }
}
