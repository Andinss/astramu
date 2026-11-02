<?php

namespace App\Http\Controllers\Supplies\Management;

use App\Http\Controllers\Controller;
use App\Models\Supplie;
use App\Models\SupplyRequest;
use App\Models\SupplyTransaction;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SupplyController extends Controller
{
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
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255|unique:supplies,code',
                'category' => 'required|string|max:255',
                'brand' => 'nullable|string|max:255',
                'quantity' => 'required|numeric|min:0',
                'unit' => 'required|string|max:50',
                'price' => 'required|string',
                'acquired_at' => 'nullable|date',
                'description' => 'nullable|string|max:255',
                'image_supply' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ];

            $validatedData = $request->validate($rules);
            $validatedData['price'] = (float) str_replace('.', '', $validatedData['price']);

            if ($request->hasFile('image_supply')) {
                $validatedData['image_supply'] = $request->file('image_supply')->store('supply-img');
            }

            $validatedData['user_id'] = $request->user()->id;

            Supplie::create($validatedData);

            ToastMagic::success('Success', 'Berhasil Membuat Data Persediaan!');

            return redirect()->route('data-supplie');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal membuat data! ' . $e->getMessage());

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
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255|unique:supplies,code,' . $supply->id,
                'category' => 'required|string|max:255',
                'brand' => 'nullable|string|max:255',
                'quantity' => 'required|numeric|min:0',
                'unit' => 'required|string|max:50',
                'price' => 'required|string',
                'acquired_at' => 'nullable|date',
                'description' => 'nullable|string|max:255',
                'image_supply' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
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
                    if ($supply->image_supply && !str_starts_with($supply->image_supply, 'http')) {
                        Storage::delete($supply->image_supply);
                    }
                    $validatedData['image_supply'] = $request->file('image_supply')->store('supply-img');
                }

                $supply->update($validatedData);
            });

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Persediaan!');

            return redirect()->route('data-supplie');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal memperbarui data! ' . $e->getMessage());

            return back()->withInput();
        }
    }

    public function destroy(Supplie $supply)
    {
        $name = $supply->name;

        if ($supply->image_supply && !str_starts_with($supply->image_supply, 'http')) {
            Storage::delete($supply->image_supply);
        }

        $supply->delete();

        ToastMagic::success('Berhasil', 'Persediaan "' . $name . '" Berhasil Dihapus.');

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

            if (!$supply) {
                ToastMagic::error('Gagal', 'Barang persediaan tidak ditemukan.');
                return back();
            }

            $stockNow = $supply->availableStock();

            if ($stockNow < $supplyRequest->quantity) {
                ToastMagic::error('Stok Tidak Cukup', 'Stok tersedia hanya ' . $stockNow . ' ' . $supply->unit . '.');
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

            ToastMagic::success('Berhasil', 'Permintaan "' . $supplyRequest->code . '" telah diselesaikan & stok diperbarui.');

            return redirect()->route('supply-request.show', $supplyRequest);
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal menyelesaikan permintaan! ' . $e->getMessage());
            return back();
        }
    }

    public function transactionStore(Request $request, Supplie $supply)
    {
        try {
            $rules = [
                'quantity' => 'required|integer|min:1',
                'reserve_price' => 'required|string',
                'transaction_date' => 'required|date',
                'description' => 'nullable|string|max:255',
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
            ToastMagic::error('Validasi Gagal', $message);
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal menyimpan transaksi! ' . $e->getMessage());
            return back()->withInput();
        }
    }
}