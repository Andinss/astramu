<?php

namespace App\Http\Controllers\ItemRequests\Management;

use App\Exports\ItemRequestsExport;
use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\ItemRequest;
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
                'status' => 'required|in:Approved,Rejected',
                'reject_reason' => 'required_if:status,Rejected|nullable|string|max:500',
            ]);

            $user = $request->user();
            $data = [
                'status' => $validated['status'],
                'reject_reason' => $validated['reject_reason'] ?? null,
            ];

            // Tahap 1: status masih Pending, hanya pemegang approval-step-1.
            // Tahap 2: hanya pemegang approval-step-2, dan hanya setelah tahap 1 selesai.
            if ($itemRequest->status === 'Pending' && $user->hasPermission('item-requests.approve-step-1')) {
                if ($validated['status'] === 'Approved') {
                    $data['biro_approved_by'] = $user->id;
                    $data['biro_approved_at'] = now();
                    $data['warek_approved_by'] = null;
                    $data['warek_approved_at'] = null;
                } else {
                    $data['biro_approved_by'] = null;
                    $data['biro_approved_at'] = null;
                }
            } elseif ($itemRequest->status === 'Approved' && $user->hasPermission('item-requests.approve-step-2')) {
                if ($validated['status'] === 'Approved') {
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

            ToastMagic::success(
                'Berhasil',
                'Pengajuan "'.$itemRequest->code.'" selesai diproses pada tahap ACC ini.'
            );

            return redirect()->route('item-request.show', $itemRequest);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal memperbarui status! '.$e->getMessage());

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
                'date_retrieved' => 'nullable|date',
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

            ToastMagic::success(
                'Berhasil',
                'Barang "'.$inventory->code.'" dicatat ke inventaris. Lengkapi detail aset di halaman Inventaris.'
            );

            return redirect()->route('inventory.show', $inventory);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal memproses pengambilan! '.$e->getMessage());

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
