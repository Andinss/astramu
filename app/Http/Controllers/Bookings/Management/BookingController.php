<?php

namespace App\Http\Controllers\Bookings\Management;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Booking;
use App\Models\BookingInventory;
use App\Models\BookingRoom;
use App\Models\Schedule;
use App\Models\StudyProgram;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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

        // Filter program studi (dropdown di atas kalender) — hanya prodi aktif,
        // dipilih lewat kode prodi (`code`) supaya tidak bocor uuid di URL.
        $studyPrograms = StudyProgram::where('is_active', true)->orderBy('name')->get();
        $prodiFilter = $studyPrograms->firstWhere('code', $request->query('prodi'));

        $schedulesQuery = $academicPeriod
            ? $academicPeriod->schedules()->with(['room', 'studyProgram'])
            : null;

        if ($schedulesQuery && $prodiFilter) {
            $schedulesQuery->where('study_program_id', $prodiFilter->id);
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

        // Daftar pengajuan peminjaman (tabel di bawah kalender).
        $bookings = Booking::with(['unit', 'user', 'rooms.room', 'items.inventory'])
            ->latest()
            ->get();

        $stats = [
            'total'     => $bookings->count(),
            'pending'   => $bookings->where('status', 'pending')->count(),
            'approved'  => $bookings->where('status', 'approved')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
        ];

        return view('bookings.management.index', [
            'academicPeriods' => $academicPeriods,
            'academicPeriod'  => $academicPeriod,
            'activePeriod'    => $activePeriod,
            'studyPrograms'   => $studyPrograms,
            'prodiFilter'     => $prodiFilter,
            'schedules'       => $schedules,
            'initialEvents'   => $initialEvents,
            'slotMinTime'     => sprintf('%02d:00:00', max(0, ($earliestHour ?? 7) - 1)),
            'slotMaxTime'     => sprintf('%02d:00:00', min(24, ($latestHour ?? 21) + 2)),
            'bookings'        => $bookings,
            'stats'           => $stats,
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
                'events'      => [],
                'count'       => 0,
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

        $schedules = Schedule::query()
            ->with(['room', 'studyProgram', 'academicPeriod'])
            ->where('academic_period_id', $periodId)
            ->when($request->query('prodi'), fn ($query, $prodiCode) => $query->whereHas(
                'studyProgram',
                fn ($prodiQuery) => $prodiQuery->where('code', $prodiCode)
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
            'events'      => $events,
            'count'       => $schedules->count(),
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
            if ($booking->status !== 'pending') {
                ToastMagic::error('Gagal', 'Hanya pengajuan berstatus Pending yang dapat diproses.');

                return redirect()->route('booking.show', $booking);
            }

            $validated = $request->validate([
                'status'        => 'required|in:approved,rejected',
                'reject_reason' => 'required_if:status,rejected|nullable|string|max:500',
            ]);

            $booking->update([
                'status'        => $validated['status'],
                'reject_reason' => $validated['reject_reason'] ?? null,
            ]);

            ToastMagic::success(
                'Berhasil',
                $validated['status'] === 'approved'
                    ? 'Pengajuan "' . $booking->booking_code . '" disetujui.'
                    : 'Pengajuan "' . $booking->booking_code . '" ditolak.'
            );

            return redirect()->route('booking.show', $booking);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal memperbarui status! ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Serah terima ruangan — unggah foto bukti serah terima.
     */
    public function handoverRoom(Request $request, BookingRoom $bookingRoom)
    {
        return $this->processHandover(
            $request,
            $bookingRoom,
            route('booking.show', $bookingRoom->booking),
            'Ruangan "' . $bookingRoom->room?->name_building . '" diserahkan.'
        );
    }

    /**
     * Serah terima barang — unggah foto bukti serah terima.
     */
    public function handoverItem(Request $request, BookingInventory $bookingItem)
    {
        return $this->processHandover(
            $request,
            $bookingItem,
            route('booking.show', $bookingItem->booking),
            'Barang "' . $bookingItem->inventory?->name . '" diserahkan.'
        );
    }

    /**
     * Proses serah terima bersama (ruangan & barang).
     */
    private function processHandover(Request $request, BookingRoom|BookingInventory $detail, string $redirect, string $successMessage)
    {
        try {
            if ($detail->booking->status !== 'approved') {
                ToastMagic::error('Gagal', 'Serah terima hanya dapat dilakukan pada pengajuan yang sudah disetujui.');

                return redirect()->to($redirect);
            }

            if ($detail->isHandedOver()) {
                ToastMagic::error('Gagal', 'Baris ini sudah pernah diserahkan.');

                return redirect()->to($redirect);
            }

            $validatedData = $request->validate([
                'handover_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            ], [
                'handover_image.required' => 'Foto bukti serah terima wajib diunggah.',
                'handover_image.image'    => 'File yang diunggah harus berupa gambar.',
                'handover_image.mimes'    => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'handover_image.max'      => 'Ukuran gambar maksimal 5 MB.',
            ]);

            $validatedData['handover_image'] = $request->file('handover_image')->store('booking-img');

            $detail->update([
                'handed_by'      => $request->user()?->name,
                'handed_at'      => now(),
                'handover_image' => $validatedData['handover_image'],
            ]);

            ToastMagic::success('Berhasil', $successMessage);

            return redirect()->to($redirect);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal menyimpan data serah terima! ' . $e->getMessage());

            return back();
        }
    }
}
