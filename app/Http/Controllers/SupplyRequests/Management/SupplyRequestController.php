<?php

namespace App\Http\Controllers\SupplyRequests\Management;

use App\Exports\SupplyRequestsExport;
use App\Http\Controllers\Controller;
use App\Models\SupplyRequest;
use App\Notifications\SupplyRequestStatusUpdated;
use App\Services\NotificationService;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class SupplyRequestController extends Controller
{
    public function index()
    {
        $requests = SupplyRequest::with(['user', 'supply', 'approvedBy'])
            ->latest()
            ->get();

        return view('supply-requests.management.index', compact('requests'));
    }

    public function show(SupplyRequest $supplyRequest)
    {
        $supplyRequest->load(['user', 'supply', 'approvedBy']);

        return view('supply-requests.management.show', compact('supplyRequest'));
    }

    public function complete(Request $request, SupplyRequest $supplyRequest)
    {
        try {
            if ($supplyRequest->status !== 'Pending') {
                ToastMagic::error('Gagal', 'Hanya permintaan berstatus Menunggu yang dapat diselesaikan.');

                return back();
            }

            $supply = $supplyRequest->supply;

            if (! $supply) {
                ToastMagic::error('Gagal', 'Barang persediaan tidak ditemukan.');

                return back();
            }

            $stockNow = $supply->availableStock();

            if ($stockNow < $supplyRequest->quantity) {
                ToastMagic::error('Stok Tidak Cukup', 'Stok tersedia hanya '.$stockNow.' '.$supply->unit.'.');

                return back();
            }

            DB::transaction(function () use ($supplyRequest, $supply, $request) {
                $supply->applyOutgoingStock($supplyRequest->quantity);

                $supplyRequest->update([
                    'status' => 'Completed',
                    'approved_by' => $request->user()->id,
                    'processed_at' => now(),
                    'completed_at' => now(),
                ]);
            });

            $supplyRequest->loadMissing(['user', 'supply']);
            NotificationService::notifyUser($supplyRequest->user, new SupplyRequestStatusUpdated([
                'category' => 'supply_request',
                'title' => 'Permintaan persediaan selesai',
                'message' => 'Permintaan "'.($supplyRequest->supply?->name ?? $supplyRequest->code).'" ('.$supplyRequest->code.') telah diselesaikan.',
                'url' => route('my-supply-request.show', $supplyRequest),
                'reference_code' => $supplyRequest->code,
                'status' => $supplyRequest->statusLabel(),
                'actor_name' => $request->user()?->name,
                'icon' => 'ri-checkbox-circle-line',
                'icon_bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ]), $request->user()?->id);

            ToastMagic::success('Berhasil', 'Permintaan "'.$supplyRequest->code.'" telah diselesaikan & stok diperbarui.');

            return redirect()->route('supply-request.show', $supplyRequest);
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal menyelesaikan permintaan. Coba lagi.');

            return back();
        }
    }

    public function export(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $requests = $this->baseRequestQuery($request)->get()->sortByDesc('created_at')->values();

        if (($request->export_format ?? 'pdf') === 'pdf') {
            return response()->view('supply-requests.management.print', $this->requestPrintContext($request, $requests));
        }

        return Excel::download(new SupplyRequestsExport($requests), 'permintaan-'.date('Ymd-His').'.xlsx');
    }

    public function print(Request $request)
    {
        $requests = $this->baseRequestQuery($request)->get()->sortByDesc('created_at')->values();

        return response()->view('supply-requests.management.print', $this->requestPrintContext($request, $requests));
    }

    private function baseRequestQuery(Request $request): Builder
    {
        $status = $request->input('status');
        $unit = $request->input('unit');
        $from = $request->input('tanggal_awal');
        $to = $request->input('tanggal_akhir');

        return SupplyRequest::query()
            ->with(['user', 'supply'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($unit, fn ($query) => $query->whereHas('user', fn ($q) => $q
                ->whereHas('unit', fn ($q2) => $q2->where('name', $unit))))
            ->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to));
    }

    private function requestPrintContext(Request $request, Collection $requests): array
    {
        $from = $request->input('tanggal_awal');
        $to = $request->input('tanggal_akhir');

        return [
            'requests' => $requests,
            'statusLabel' => $request->input('status'),
            'unitFilter' => $request->input('unit'),
            'dateRange' => ($from || $to) ? trim(($from ?? '').' s/d '.($to ?? '')) : null,
        ];
    }
}