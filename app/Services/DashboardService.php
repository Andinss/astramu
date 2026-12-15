<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\FacilityComplaint;
use App\Models\Inventory;
use App\Models\ItemRequest;
use App\Models\LetterArchive;
use App\Models\Schedule;
use App\Models\Supplie;
use App\Models\SupplyRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Menyusun data dashboard berdasarkan permission user.
 *
 * Prinsip:
 *  - Bila user punya permission modul (mis. `bookings.view`) → data semua user.
 *  - Bila hanya punya permission `my-*` (mis. `my-bookings.view`) → data milik sendiri.
 *  - Widget yang tidak diizinkan tidak dihitung sama sekali (null).
 */
class DashboardService
{
    /** Cache hasil pengecekan permission agar tidak berulang. */
    private array $permissionCache = [];

    public function __construct(private readonly User $user) {}

    /**
     * Data lengkap dashboard untuk satu tahun tampilan.
     *
     * @return array<string, mixed>
     */
    public function data(int $year): array
    {
        $bookingScope = $this->scopeFor('bookings.view', 'my-bookings.view');
        $itemScope = $this->scopeFor('item-requests.view', 'my-item-requests.view');
        $supplyScope = $this->scopeFor('supplies.view', 'my-supplies.view');
        $complaintScope = $this->scopeFor('complaints.view', 'my-complaints.view');

        $years = $this->availableYears();
        $years[] = $year;
        $years = collect($years)->unique()->sortDesc()->values()->all();

        return [
            'year' => $year,
            'years' => $years,
            'bookingUrl' => $this->urlFor($bookingScope, 'data-booking', 'data-my-booking'),
            'itemRequestUrl' => $this->urlFor($itemScope, 'data-item-request', 'data-my-item-request'),
            'supplyRequestUrl' => $this->urlFor($supplyScope, 'supply-request.index', 'my-supply-request.index'),
            'complaintUrl' => $this->urlFor($complaintScope, 'data-complaint', 'data-my-complaint'),
            'charts' => [
                'booking' => $bookingScope ? $this->bookingMonthly($bookingScope, $year) : null,
                'requests' => ($itemScope || $supplyScope)
                    ? $this->requestMonthly($itemScope, $supplyScope, $year)
                    : null,
            ],
            'latestBookings' => $this->latestBookings($bookingScope),
            'latestItemRequests' => $this->latestItemRequests($itemScope),
            'latestSupplyRequests' => $this->latestSupplyRequests($supplyScope),
            'latestComplaints' => $this->latestComplaints($complaintScope),
            'quickActions' => $this->quickActions(),
            'canExport' => $this->canExportSummary(),
        ];
    }

    /**
     * Modul rekap export beserta permission, model, dan kolom tanggalnya.
     *
     * @return array<int, array{permission: string, label: string, model: class-string, date: string}>
     */
    private function summaryModules(): array
    {
        return [
            ['permission' => 'archives.view', 'label' => 'Arsip Surat', 'model' => LetterArchive::class, 'date' => 'date_archive'],
            ['permission' => 'complaints.view', 'label' => 'Pengaduan', 'model' => FacilityComplaint::class, 'date' => 'created_at'],
            ['permission' => 'bookings.view', 'label' => 'Peminjaman', 'model' => Booking::class, 'date' => 'date_time'],
            ['permission' => 'schedule.view', 'label' => 'Jadwal', 'model' => Schedule::class, 'date' => 'created_at'],
            ['permission' => 'item-requests.view', 'label' => 'Pengajuan Barang', 'model' => ItemRequest::class, 'date' => 'date_request'],
            ['permission' => 'supplies.view', 'label' => 'Permintaan Persediaan', 'model' => SupplyRequest::class, 'date' => 'created_at'],
            ['permission' => 'inventories.view', 'label' => 'Inventaris', 'model' => Inventory::class, 'date' => 'acquired_at'],
            ['permission' => 'supplies.view', 'label' => 'Persediaan', 'model' => Supplie::class, 'date' => 'acquired_at'],
        ];
    }

    /**
     * Apakah user boleh mengekspor rekap dashboard (punya minimal satu modul).
     */
    public function canExportSummary(): bool
    {
        foreach ($this->summaryModules() as $module) {
            if ($this->can($module['permission'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Rekap jumlah data per modul (tanpa rincian status) untuk rentang tanggal.
     * Hanya modul yang boleh dilihat user yang dihitung — data "aktivitas saya"
     * tidak pernah ikut karena memakai permission modul manajemen.
     *
     * @return Collection<int, array{label: string, total: int}>
     */
    public function summary(?string $from = null, ?string $to = null): Collection
    {
        $rows = collect();

        foreach ($this->summaryModules() as $module) {
            if (! $this->can($module['permission'])) {
                continue;
            }

            /** @var Model $model */
            $model = $module['model'];

            $query = $model::query()
                ->when($from, fn ($q) => $q->whereDate($module['date'], '>=', $from))
                ->when($to, fn ($q) => $q->whereDate($module['date'], '<=', $to));

            $rows->push([
                'label' => $module['label'],
                'total' => (clone $query)->count(),
            ]);
        }

        return $rows;
    }

    private function can(string $permission): bool
    {
        return $this->permissionCache[$permission]
            ??= $this->user->hasPermission($permission);
    }

    /**
     * 'all' = seluruh data, 'mine' = milik user, null = tidak punya akses.
     */
    private function scopeFor(string $allPermission, string $minePermission): ?string
    {
        if ($this->can($allPermission)) {
            return 'all';
        }

        if ($this->can($minePermission)) {
            return 'mine';
        }

        return null;
    }

    private function urlFor(?string $scope, string $allRoute, string $mineRoute): ?string
    {
        return match ($scope) {
            'all' => route($allRoute),
            'mine' => route($mineRoute),
            default => null,
        };
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<*>  $query
     * @return \Illuminate\Database\Eloquent\Builder<*>
     */
    private function scopeOwned($query, ?string $scope, string $column = 'user_id')
    {
        return $scope === 'mine'
            ? $query->where($column, $this->user->id)
            : $query;
    }

    /**
     * Lima pengajuan peminjaman terbaru.
     *
     * @return Collection<int, array<string, mixed>>|null
     */
    private function latestBookings(?string $scope): ?Collection
    {
        if ($scope === null) {
            return null;
        }

        return $this->scopeOwned(Booking::with(['user', 'unit']), $scope)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Booking $booking) => [
                'code' => $booking->booking_code,
                'requester' => $booking->user?->name ?? '-',
                'unit' => $booking->unit?->name ?? '-',
                'activity' => $booking->activity_name,
                'date' => $booking->datesLabel(),
                'time' => substr((string) $booking->start_time, 0, 5)
                    .' – '.substr((string) $booking->end_time, 0, 5),
                'status' => $booking->statusLabel(),
                'status_class' => $booking->statusBadgeStyle(),
                'url' => $scope === 'all'
                    ? route('booking.show', $booking)
                    : route('my-booking.show', $booking),
            ])
            ->values();
    }

    /**
     * Lima pengajuan barang terbaru.
     *
     * @return Collection<int, array<string, mixed>>|null
     */
    private function latestItemRequests(?string $scope): ?Collection
    {
        if ($scope === null) {
            return null;
        }

        return $this->scopeOwned(ItemRequest::with(['user', 'unit']), $scope)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (ItemRequest $request) => [
                'code' => $request->code,
                'requester' => $request->user?->name ?? '-',
                'unit' => $request->unit?->name ?? '-',
                'detail' => $request->name ?: $request->spesification,
                'quantity' => null,
                'created' => $request->created_at?->format('d M Y, H:i') ?? '-',
                'status' => $request->statusLabel(),
                'status_class' => $request->statusColor(),
                'url' => $scope === 'all'
                    ? route('item-request.show', $request)
                    : route('my-item-request.show', $request),
            ])
            ->values();
    }

    /**
     * Lima permintaan persediaan terbaru.
     *
     * @return Collection<int, array<string, mixed>>|null
     */
    private function latestSupplyRequests(?string $scope): ?Collection
    {
        if ($scope === null) {
            return null;
        }

        return $this->scopeOwned(SupplyRequest::with(['user.unit', 'supply']), $scope)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (SupplyRequest $request) => [
                'code' => $request->code,
                'requester' => $request->user?->name ?? '-',
                'unit' => $request->user?->unit?->name ?? '-',
                'detail' => $request->supply?->name ?? '-',
                'quantity' => $request->quantity.' '.$request->unit,
                'created' => $request->created_at?->format('d M Y, H:i') ?? '-',
                'status' => $request->statusLabel(),
                'status_class' => $request->statusColor(),
                'url' => $scope === 'all'
                    ? route('supply-request.show', $request)
                    : route('my-supply-request.show', $request),
            ])
            ->values();
    }

    /**
     * Lima pengaduan sarpras terbaru.
     *
     * @return Collection<int, array<string, mixed>>|null
     */
    private function latestComplaints(?string $scope): ?Collection
    {
        if ($scope === null) {
            return null;
        }

        return $this->scopeOwned(FacilityComplaint::with(['user', 'room', 'unit']), $scope)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (FacilityComplaint $complaint) => [
                'code' => $complaint->code,
                'reporter' => $complaint->user?->name ?? '-',
                'unit' => $complaint->unit?->name ?? '-',
                'room' => $complaint->room?->code ?? '-',
                'message' => $complaint->message_user,
                'created' => $complaint->created_at?->format('d M Y, H:i') ?? '-',
                'status' => $complaint->statusLabel(),
                'status_class' => $complaint->statusColor(),
                'url' => $scope === 'all'
                    ? route('complaint.show', $complaint)
                    : route('my-complaint.show', $complaint),
            ])
            ->values();
    }

    /**
     * Tahun-tahun yang punya data (dipakai filter grafik).
     *
     * @return array<int, int>
     */
    private function availableYears(): array
    {
        $years = [now()->year];

        $ranges = [];

        $bookingScope = $this->scopeFor('bookings.view', 'my-bookings.view');

        if ($bookingScope !== null) {
            $query = DB::table('booking_rooms')
                ->join('bookings', 'bookings.id', '=', 'booking_rooms.booking_id')
                ->when($bookingScope === 'mine', fn ($q) => $q->where('bookings.user_id', $this->user->id));

            $ranges[] = [
                (clone $query)->min('booking_rooms.date'),
                (clone $query)->max('booking_rooms.date'),
            ];
        }

        $itemScope = $this->scopeFor('item-requests.view', 'my-item-requests.view');

        if ($itemScope !== null) {
            $query = $this->scopeOwned(ItemRequest::query(), $itemScope);

            $ranges[] = [
                (clone $query)->min('date_request'),
                (clone $query)->max('date_request'),
            ];
        }

        $supplyScope = $this->scopeFor('supplies.view', 'my-supplies.view');

        if ($supplyScope !== null) {
            $query = $this->scopeOwned(SupplyRequest::query(), $supplyScope);

            $ranges[] = [
                (clone $query)->min('created_at'),
                (clone $query)->max('created_at'),
            ];
        }

        foreach ($ranges as [$min, $max]) {
            if (! $min || ! $max) {
                continue;
            }

            $start = (int) Carbon::parse($min)->year;
            $end = (int) Carbon::parse($max)->year;

            if ($end - $start <= 10) {
                for ($year = $start; $year <= $end; $year++) {
                    $years[] = $year;
                }
            } else {
                $years[] = $start;
                $years[] = $end;
            }
        }

        return $years;
    }

    /**
     * Statistik peminjaman per bulan, dipecah tipe ruangan.
     *
     * @return array<string, array<int, int>>
     */
    private function bookingMonthly(string $scope, int $year): array
    {
        $month = $this->monthExpression('booking_rooms.date');

        $rows = DB::table('booking_rooms')
            ->join('bookings', 'bookings.id', '=', 'booking_rooms.booking_id')
            ->join('rooms', 'rooms.id', '=', 'booking_rooms.room_id')
            ->whereIn('bookings.status', ['approved', 'completed'])
            ->whereYear('booking_rooms.date', $year)
            ->when($scope === 'mine', fn ($query) => $query->where('bookings.user_id', $this->user->id))
            ->selectRaw($month.' AS month')
            ->selectRaw('rooms.type_code AS type_code')
            ->selectRaw('COUNT(*) AS total')
            ->groupByRaw($month.', rooms.type_code')
            ->get();

        $series = [
            'kelas' => array_fill(0, 12, 0),
            'lab' => array_fill(0, 12, 0),
            'lainnya' => array_fill(0, 12, 0),
        ];

        foreach ($rows as $row) {
            $index = (int) $row->month - 1;

            if ($index < 0 || $index > 11) {
                continue;
            }

            $group = match ((string) $row->type_code) {
                '1' => 'kelas',
                '4' => 'lab',
                default => 'lainnya',
            };

            $series[$group][$index] += (int) $row->total;
        }

        return $series;
    }

    /**
     * Statistik permintaan per bulan (pengajuan barang + permintaan persediaan).
     *
     * @return array<string, array<int, int>>
     */
    private function requestMonthly(?string $itemScope, ?string $supplyScope, int $year): array
    {
        $series = [
            'item' => array_fill(0, 12, 0),
            'supply' => array_fill(0, 12, 0),
        ];

        if ($itemScope !== null) {
            $month = $this->monthExpression('date_request');

            $rows = $this->scopeOwned(ItemRequest::query(), $itemScope)
                ->whereYear('date_request', $year)
                ->selectRaw($month.' AS month')
                ->selectRaw('COUNT(*) AS total')
                ->groupByRaw($month)
                ->get();

            foreach ($rows as $row) {
                $index = (int) $row->month - 1;

                if ($index >= 0 && $index <= 11) {
                    $series['item'][$index] = (int) $row->total;
                }
            }
        }

        if ($supplyScope !== null) {
            $month = $this->monthExpression('created_at');

            $rows = $this->scopeOwned(SupplyRequest::query(), $supplyScope)
                ->whereYear('created_at', $year)
                ->selectRaw($month.' AS month')
                ->selectRaw('COUNT(*) AS total')
                ->groupByRaw($month)
                ->get();

            foreach ($rows as $row) {
                $index = (int) $row->month - 1;

                if ($index >= 0 && $index <= 11) {
                    $series['supply'][$index] = (int) $row->total;
                }
            }
        }

        return [
            'item' => $series['item'],
            'supply' => $series['supply'],
            'has_item' => $itemScope !== null,
            'has_supply' => $supplyScope !== null,
        ];
    }

    /**
     * Ekspresi bulan yang kompatibel dengan driver database yang dipakai.
     */
    private function monthExpression(string $column): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "CAST(strftime('%m', {$column}) AS INTEGER)",
            'pgsql' => "EXTRACT(MONTH FROM {$column})",
            default => "MONTH({$column})",
        };
    }

    /**
     * Shortcut tindakan sesuai permission.
     *
     * @return array<int, array<string, string>>
     */
    private function quickActions(): array
    {
        $actions = [];

        if ($this->can('my-bookings.create')) {
            $actions[] = ['tone' => 'blue', 'label' => 'Ajukan Peminjaman', 'icon' => 'ri-calendar-check-line', 'url' => route('my-booking.create')];
        } elseif ($this->can('bookings.create')) {
            $actions[] = ['tone' => 'blue', 'label' => 'Tambah Peminjaman', 'icon' => 'ri-calendar-check-line', 'url' => route('booking.create')];
        }

        if ($this->can('my-item-requests.create')) {
            $actions[] = ['tone' => 'amber', 'label' => 'Ajukan Pengadaan', 'icon' => 'ri-shopping-cart-2-line', 'url' => route('my-item-request.create')];
        }

        if ($this->can('my-complaints.create')) {
            $actions[] = ['tone' => 'rose', 'label' => 'Laporkan Kerusakan', 'icon' => 'ri-tools-line', 'url' => route('my-complaint.create')];
        }

        if ($this->can('my-supplies.view')) {
            $actions[] = ['tone' => 'amber', 'label' => 'Lihat Persediaan', 'icon' => 'ri-inbox-archive-line', 'url' => route('data-my-supply')];
        }

        if ($this->can('inventories.create')) {
            $actions[] = ['tone' => 'slate', 'label' => 'Tambah Inventaris', 'icon' => 'ri-archive-2-line', 'url' => route('inventory.create')];
        }

        if ($this->can('schedule.create')) {
            $actions[] = ['tone' => 'slate', 'label' => 'Tambah Jadwal', 'icon' => 'ri-time-line', 'url' => route('schedule.create')];
        }

        if ($this->can('archives.create')) {
            $actions[] = ['tone' => 'slate', 'label' => 'Tambah Arsip', 'icon' => 'ri-mail-check-line', 'url' => route('archive.create')];
        }

        return $actions;
    }
}
