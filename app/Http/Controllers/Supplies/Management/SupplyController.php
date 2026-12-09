<?php

namespace App\Http\Controllers\Supplies\Management;

use App\Exports\SuppliesExport;
use App\Exports\SupplyRequestsExport;
use App\Http\Controllers\Concerns\StoresSafeUploads;
use App\Http\Controllers\Controller;
use App\Models\Supplie;
use App\Models\SupplyRequest;
use App\Models\SupplyTransaction;
use App\Notifications\SupplyRequestStatusUpdated;
use App\Services\NotificationService;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class SupplyController extends Controller
{
    use StoresSafeUploads;

    public function index()
    {
        $supplies = Supplie::with('user')->latest()->get();

        return view('supplies.management.index', compact('supplies'));
    }

    public function create()
    {
        return view('supplies.management.create', [
            'action' => route('supplie.store'),
            'method' => 'POST',
            'supply' => null,
            'generatedCode' => Supplie::generateCode(),
        ]);
    }

    public function show(Supplie $supply)
    {
        $supply->load([
            'user',
            'supplyRequests.user',
            'supplyRequests.approvedBy',
            'transactions',
        ]);

        return view('supplies.management.show', compact('supply'));
    }

    public function store(Request $request)
    {
        try {
            $rules = [
                'name' => FieldRules::label(150),
                'category' => FieldRules::label(100),
                'brand' => FieldRules::label(100, false),
                'quantity' => FieldRules::number(0, 100000, true, false),
                'unit' => FieldRules::label(50),
                'price' => FieldRules::money(),
                'acquired_at' => FieldRules::date(false),
                'description' => FieldRules::freeText(255, 2, false),
                'image_supply' => FieldRules::image(),
            ];

            $validatedData = $request->validate($rules);
            $validatedData['price'] = (float) str_replace('.', '', $validatedData['price']);
            $validatedData['code'] = Supplie::generateCode();

            if ($request->hasFile('image_supply')) {
                $validatedData['image_supply'] = $this->storeSafeImage(
                    $request->file('image_supply'),
                    'supply-img'
                );
            }

            $validatedData['user_id'] = $request->user()->id;

            Supplie::create($validatedData);

            ToastMagic::success('Success', 'Berhasil Membuat Data Persediaan!');

            return redirect()->route('data-supplie');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal membuat data. Coba lagi.');

            return back()->withInput();
        }
    }

    public function edit(Supplie $supply)
    {
        return view('supplies.management.edit', [
            'action' => route('supplie.update', $supply),
            'method' => 'PUT',
            'supply' => $supply,
        ]);
    }

    public function update(Request $request, Supplie $supply)
    {
        try {
            $rules = [
                'name' => FieldRules::label(150),
                'category' => FieldRules::label(100),
                'brand' => FieldRules::label(100, false),
                'quantity' => FieldRules::number(0, 100000, true, false),
                'unit' => FieldRules::label(50),
                'price' => FieldRules::money(),
                'acquired_at' => FieldRules::date(false),
                'description' => FieldRules::freeText(255, 2, false),
                'image_supply' => FieldRules::image(),
            ];

            $validatedData = $request->validate($rules);
            $validatedData['price'] = (float) str_replace('.', '', $validatedData['price']);

            DB::transaction(function () use ($request, $supply, $validatedData) {
                $oldStock = $supply->availableStock();
                $newStock = (int) $validatedData['quantity'];
                $oldPrice = (float) $supply->price;
                $newPrice = (float) $validatedData['price'];

                // Jika stok bertambah, catat sebagai transaksi masuk & hitung moving average
                if ($newStock > $oldStock) {
                    $incomingQty = $newStock - $oldStock;

                    // Hitung harga rata-rata baru (Weighted Average)
                    $newAveragePrice = (($oldStock * $oldPrice) + ($incomingQty * $newPrice)) / $newStock;

                    SupplyTransaction::create([
                        'supply_id' => $supply->id,
                        'transaction_type' => 'in',
                        'quantity' => $incomingQty,
                        'reserve_price' => $newPrice,
                        'total_price' => $incomingQty * $newPrice,
                        'description' => 'Penyesuaian stok via edit barang',
                        'transaction_date' => $request->input('acquired_at') ?? now(),
                    ]);

                    $validatedData['price'] = $newAveragePrice;
                }

                if ($request->hasFile('image_supply')) {
                    if ($supply->image_supply && ! str_starts_with($supply->image_supply, 'http')) {
                        Storage::delete($supply->image_supply);
                    }
                    $validatedData['image_supply'] = $this->storeSafeImage(
                        $request->file('image_supply'),
                        'supply-img'
                    );
                }

                $supply->update($validatedData);
            });

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Persediaan!');

            return redirect()->route('data-supplie');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal memperbarui data. Coba lagi.');

            return back()->withInput();
        }
    }

    public function destroy(Request $request, Supplie $supply)
    {
        $name = $supply->name;

        if ($supply->image_supply && ! str_starts_with($supply->image_supply, 'http')) {
            Storage::delete($supply->image_supply);
        }

        $supply->delete();

        $message = 'Persediaan "'.$name.'" Berhasil Dihapus.';

        if ($request->expectsJson()) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-supplie');
    }

    /* ========================================================
     * SUPPLY REQUEST MANAGEMENT
     * ===================================================== */

    public function requestIndex()
    {
        $requests = SupplyRequest::with(['user', 'supply', 'approvedBy'])
            ->latest()
            ->get();

        return view('supplies.management.requests', compact('requests'));
    }

    public function requestShow(SupplyRequest $supplyRequest)
    {
        $supplyRequest->load(['user', 'supply', 'approvedBy']);

        return view('supplies.management.request-show', compact('supplyRequest'));
    }

    public function requestComplete(Request $request, SupplyRequest $supplyRequest)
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

    public function transactionStore(Request $request, Supplie $supply)
    {
        try {
            $rules = [
                'quantity' => FieldRules::number(1, 100000),
                'reserve_price' => FieldRules::money(),
                'transaction_date' => FieldRules::date(),
                'description' => FieldRules::freeText(255, 2, false),
            ];

            $validatedData = $request->validate($rules);

            $qty = (int) $validatedData['quantity'];

            $purchasePrice = (float) str_replace('.', '', $validatedData['reserve_price']);

            DB::transaction(function () use ($supply, $validatedData, $qty, $purchasePrice) {
                SupplyTransaction::create([
                    'supply_id' => $supply->id,
                    'transaction_type' => 'in',
                    'quantity' => $qty,
                    'reserve_price' => $purchasePrice,
                    'total_price' => $purchasePrice * $qty,
                    'description' => $validatedData['description'] ?? 'Tambah stok manual',
                    'transaction_date' => $validatedData['transaction_date'],
                ]);

                $supply->applyIncomingStock($qty, $purchasePrice);
            });

            ToastMagic::success('Berhasil', 'Stok masuk berhasil dicatat & harga rata-rata diperbarui.');

            return redirect()->route('supplie.show', $supply);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal menyimpan transaksi. Coba lagi.');

            return back()->withInput();
        }
    }

    /* ========================================================
     * EXPORT (Excel / PDF) — Persediaan & Permintaan
     * ===================================================== */

    /**
     * Export persediaan — Excel (Unduh) atau halaman cetak/PDF.
     */
    public function exportSupplies(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $supplies = $this->baseSupplyQuery($request)->get()->sortBy('code')->values();

        if (($request->export_format ?? 'pdf') === 'pdf') {
            return response()->view('supplies.management.print', $this->supplyPrintContext($request, $supplies));
        }

        return Excel::download(new SuppliesExport($supplies), 'persediaan-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Halaman cetak persediaan (dipakai Export PDF).
     */
    public function printSupplies(Request $request)
    {
        $supplies = $this->baseSupplyQuery($request)->get()->sortBy('code')->values();

        return response()->view('supplies.management.print', $this->supplyPrintContext($request, $supplies));
    }

    /**
     * Export permintaan persediaan — Excel (Unduh) atau halaman cetak/PDF.
     */
    public function exportRequests(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $requests = $this->baseRequestQuery($request)->get()->sortByDesc('created_at')->values();

        if (($request->export_format ?? 'pdf') === 'pdf') {
            return response()->view('supplies.management.requests-print', $this->requestPrintContext($request, $requests));
        }

        return Excel::download(new SupplyRequestsExport($requests), 'permintaan-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Halaman cetak permintaan (dipakai Export PDF).
     */
    public function printRequests(Request $request)
    {
        $requests = $this->baseRequestQuery($request)->get()->sortByDesc('created_at')->values();

        return response()->view('supplies.management.requests-print', $this->requestPrintContext($request, $requests));
    }

    private function baseSupplyQuery(Request $request): Builder
    {
        $kategori = $request->input('kategori');
        $from = $request->input('tanggal_awal');
        $to = $request->input('tanggal_akhir');

        return Supplie::query()
            ->with('user')
            ->when($kategori, fn ($query) => $query->where('category', $kategori))
            ->when($from, fn ($query) => $query->whereDate('acquired_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('acquired_at', '<=', $to));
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

    private function supplyPrintContext(Request $request, Collection $supplies): array
    {
        $from = $request->input('tanggal_awal');
        $to = $request->input('tanggal_akhir');

        return [
            'supplies' => $supplies,
            'kategoriFilter' => $request->input('kategori'),
            'dateRange' => ($from || $to) ? trim(($from ?? '').' s/d '.($to ?? '')) : null,
        ];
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
