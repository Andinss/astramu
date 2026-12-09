<?php

namespace App\Http\Controllers\ItemRequests\Management;

use App\Exports\ItemRequestsExport;
use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\ItemRequest;
use App\Notifications\ItemRequestStatusUpdated;
use App\Services\NotificationService;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ItemRequestController extends Controller
{
    /**
     * Daftar seluruh pengajuan (sisi manajemen / admin).
     */
    public function index()
    {
        $itemRequests = ItemRequest::with(['unit', 'user', 'biroApprover', 'warekApprover'])
            ->latest()
            ->get();

        return view('item-requests.management.index', compact('itemRequests'));
    }

    /**
     * Detail satu pengajuan.
     */
    public function show(ItemRequest $itemRequest)
    {
        $itemRequest->load(['unit', 'user', 'biroApprover', 'warekApprover', 'inventory']);

        return view('item-requests.management.show', compact('itemRequest'));
    }

    public function approve(Request $request, ItemRequest $itemRequest)
    {
        try {
            $validated = $request->validate([
                'status' => FieldRules::enum(['Approved', 'Rejected']),
                'reject_reason' => ['required_if:status,Rejected', 'nullable', ...FieldRules::freeText(500, 3, false)],
            ]);

            $user = $request->user();
            $data = [
                'status' => $validated['status'],
                'reject_reason' => $validated['reject_reason'] ?? null,
            ];

            $stage = null;
            $approved = $validated['status'] === 'Approved';

            // Tahap 1: status masih Pending, hanya pemegang approval-step-1.
            // Tahap 2: hanya pemegang approval-step-2, dan hanya setelah tahap 1 selesai.
            if ($itemRequest->status === 'Pending' && $user->hasPermission('item-requests.approve-step-1')) {
                $stage = 1;
                if ($approved) {
                    $data['biro_approved_by'] = $user->id;
                    $data['biro_approved_at'] = now();
                    $data['warek_approved_by'] = null;
                    $data['warek_approved_at'] = null;
                } else {
                    $data['biro_approved_by'] = null;
                    $data['biro_approved_at'] = null;
                }
            } elseif ($itemRequest->status === 'Approved' && $user->hasPermission('item-requests.approve-step-2')) {
                $stage = 2;
                if ($approved) {
                    $data['status'] = 'Ongoing'; // ACC tahap 2 → siap diproses.
                    $data['reject_reason'] = null;
                    $data['warek_approved_by'] = $user->id;
                    $data['warek_approved_at'] = now();
                } else {
                    $data['warek_approved_by'] = null;
                    $data['warek_approved_at'] = null;
                }
            } else {
                ToastMagic::error(
                    'Tidak Diizinkan',
                    'Pengajuan ini belum bisa Anda proses pada tahap ACC ini.'
                );

                return redirect()->route('item-request.show', $itemRequest);
            }

            $itemRequest->update($data);
            $itemRequest->loadMissing('user');

            $actorId = $user?->id;
            $actorName = $user?->name;
            $base = [
                'category' => 'item_request',
                'reference_code' => $itemRequest->code,
                'status' => $itemRequest->statusLabel(),
                'actor_name' => $actorName,
            ];

            if ($stage === 1 && $approved) {
                NotificationService::notifyUser($itemRequest->user, new ItemRequestStatusUpdated($base + [
                    'title' => 'Pengajuan pengadaan di-ACC tahap 1',
                    'message' => 'Pengajuan "'.$itemRequest->code.'" telah di-ACC tahap 1 dan menunggu ACC tahap 2.',
                    'url' => route('my-item-request.show', $itemRequest),
                    'icon' => 'ri-checkbox-circle-line',
                    'icon_bg' => 'bg-blue-50 text-blue-700 border-blue-200',
                ]), $actorId);
                NotificationService::notifyByPermissions(['item-requests.approve-step-2'], new ItemRequestStatusUpdated($base + [
                    'title' => 'Pengajuan menunggu ACC tahap 2',
                    'message' => 'Pengajuan "'.$itemRequest->code.'" telah di-ACC tahap 1 dan menunggu persetujuan tahap 2.',
                    'url' => route('item-request.show', $itemRequest),
                    'icon' => 'ri-time-line',
                    'icon_bg' => 'bg-amber-50 text-amber-700 border-amber-200',
                ]), $actorId);
            } elseif ($stage === 1 && ! $approved) {
                NotificationService::notifyUser($itemRequest->user, new ItemRequestStatusUpdated($base + [
                    'title' => 'Pengajuan pengadaan ditolak',
                    'message' => 'Pengajuan "'.$itemRequest->code.'" ditolak pada tahap 1.'.(!empty($data['reject_reason']) ? ' Alasan: '.$data['reject_reason'] : ''),
                    'url' => route('my-item-request.show', $itemRequest),
                    'icon' => 'ri-close-circle-line',
                    'icon_bg' => 'bg-red-50 text-red-600 border-red-200',
                ]), $actorId);
            } elseif ($stage === 2 && $approved) {
                NotificationService::notifyUser($itemRequest->user, new ItemRequestStatusUpdated($base + [
                    'title' => 'Pengajuan pengadaan disetujui',
                    'message' => 'Pengajuan "'.$itemRequest->code.'" telah di-ACC tahap 2 dan sedang diproses.',
                    'url' => route('my-item-request.show', $itemRequest),
                    'icon' => 'ri-checkbox-circle-line',
                    'icon_bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                ]), $actorId);
                NotificationService::notifyByPermissions(['item-requests.retrieve'], new ItemRequestStatusUpdated($base + [
                    'title' => 'Pengajuan siap diproses/diambil',
                    'message' => 'Pengajuan "'.$itemRequest->code.'" telah di-ACC tahap 2 dan siap diproses.',
                    'url' => route('item-request.show', $itemRequest),
                    'icon' => 'ri-archive-line',
                    'icon_bg' => 'bg-orange-50 text-orange-700 border-orange-200',
                ]), $actorId);
            } elseif ($stage === 2 && ! $approved) {
                NotificationService::notifyUser($itemRequest->user, new ItemRequestStatusUpdated($base + [
                    'title' => 'Pengajuan pengadaan ditolak',
                    'message' => 'Pengajuan "'.$itemRequest->code.'" ditolak pada tahap 2.'.(!empty($data['reject_reason']) ? ' Alasan: '.$data['reject_reason'] : ''),
                    'url' => route('my-item-request.show', $itemRequest),
                    'icon' => 'ri-close-circle-line',
                    'icon_bg' => 'bg-red-50 text-red-600 border-red-200',
                ]), $actorId);
            }

            ToastMagic::success(
                'Berhasil',
                'Pengajuan "'.$itemRequest->code.'" selesai diproses pada tahap ACC ini.'
            );

            return redirect()->route('item-request.show', $itemRequest);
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
     * Tandai pengajuan sudah diambil & auto-buat data inventaris yang
     * terisi merk, nama barang, kategori, dan jumlah — sisanya dilengkapi
     * manual lewat halaman inventaris.
     */
    public function retrieve(Request $request, ItemRequest $itemRequest)
    {
        try {
            $validated = $request->validate([
                'date_retrieved' => FieldRules::date(false),
            ]);

            if ($itemRequest->status !== 'Ongoing') {
                ToastMagic::error(
                    'Tidak Diizinkan',
                    'Hanya pengajuan yang sudah di-ACC tahap 2 (status Ongoing) yang dapat diambil.'
                );

                return redirect()->route('item-request.show', $itemRequest);
            }

            $inventory = Inventory::create([
                'user_id' => $request->user()->id,
                'code' => Inventory::generateCode(),
                'name' => $itemRequest->name ?: $itemRequest->spesification,
                'brand' => $itemRequest->brand,
                'category' => ItemRequest::categoryForInventory($itemRequest->spesification),
                'quantity' => (int) $itemRequest->quantity ?: null,
            ]);

            $itemRequest->update([
                'status' => 'Completed',
                'date_retrieved' => $validated['date_retrieved'] ?? now()->toDateString(),
                'inventory_id' => $inventory->id,
            ]);

            $itemRequest->loadMissing('user');
            NotificationService::notifyUser($itemRequest->user, new ItemRequestStatusUpdated([
                'category' => 'item_request',
                'title' => 'Pengajuan pengadaan selesai',
                'message' => 'Pengajuan "'.$itemRequest->code.'" telah selesai dan barang dapat diambil/dicatat.',
                'url' => route('my-item-request.show', $itemRequest),
                'reference_code' => $itemRequest->code,
                'status' => $itemRequest->statusLabel(),
                'actor_name' => $request->user()?->name,
                'icon' => 'ri-check-double-line',
                'icon_bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ]), $request->user()?->id);

            ToastMagic::success(
                'Berhasil',
                'Barang "'.$inventory->code.'" dicatat ke inventaris. Lengkapi detail aset di halaman Inventaris.'
            );

            return redirect()->route('inventory.show', $inventory);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal memproses pengambilan. Coba lagi.');

            return back();
        }
    }

    /**
     * Export pengajuan pengadaan — Excel (Unduh) atau halaman cetak/PDF.
     * Filter status & unit dari form modal export.
     */
    public function export(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $itemRequests = $this->baseItemRequestQuery($request)->get()->sortByDesc('date_request')->values();

        if (($request->input('export_format') ?? 'pdf') === 'pdf') {
            return response()->view('item-requests.management.print', $this->printContext($request, $itemRequests));
        }

        return Excel::download(new ItemRequestsExport($itemRequests), 'pengajuan-barang-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Halaman cetak pengajuan (dipakai Export PDF).
     */
    public function print(Request $request)
    {
        $itemRequests = $this->baseItemRequestQuery($request)->get()->sortByDesc('date_request')->values();

        return response()->view('item-requests.management.print', $this->printContext($request, $itemRequests));
    }

    /**
     * Query dasar pengajuan yang dipakai export & print.
     */
    private function baseItemRequestQuery(Request $request): Builder
    {
        $status = $request->input('status');
        $unit = $request->input('unit');

        return ItemRequest::query()
            ->with(['unit', 'user', 'biroApprover', 'warekApprover'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($unit, fn ($query) => $query->whereHas('unit', fn ($q) => $q->where('name', $unit)));
    }

    /**
     * Data view halaman cetak pengajuan.
     */
    private function printContext(Request $request, Collection $itemRequests): array
    {
        return [
            'itemRequests' => $itemRequests,
            'statusLabel' => $request->input('status'),
            'unitFilter' => $request->input('unit'),
        ];
    }
}
