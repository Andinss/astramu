<?php

namespace App\Http\Controllers\Supplies\User;

use App\Http\Controllers\Controller;
use App\Models\Supplie;
use App\Models\SupplyRequest;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SupplyController extends Controller
{
    public function index(Request $request)
    {
        $supplies = Supplie::with('user')->latest()->get();

        $myRequests = SupplyRequest::where('user_id', $request->user()->id)
            ->latest()
            ->take(20)
            ->get();

        return view('supplies.user.index', compact('supplies', 'myRequests'));
    }

    public function show(Supplie $supply)
    {
        $supply->load('user');

        $myRequests = SupplyRequest::where('user_id', request()->user()->id)
            ->where('supply_id', $supply->id)
            ->latest()
            ->get();

        return view('supplies.user.show', compact('supply', 'myRequests'));
    }

    public function requestStore(Request $request, Supplie $supply)
    {
        try {
            $rules = [
                'quantity' => 'required|integer|min:1',
            ];

            $validatedData = $request->validate($rules);

            $requestedQty = (int) $validatedData['quantity'];
            $availableStock = (int) filter_var($supply->quantity, FILTER_SANITIZE_NUMBER_INT);

            if ($availableStock <= 0) {
                ToastMagic::error('Stok Habis', 'Barang "' . $supply->name . '" sedang tidak tersedia.');
                return back();
            }

            if ($requestedQty > $availableStock) {
                ToastMagic::error('Stok Tidak Cukup', 'Stok tersedia hanya ' . $availableStock . ' ' . $supply->unit . '.');
                return back()->withInput();
            }

            $priceAtRequest = (float) $supply->price;
            $totalPrice = $priceAtRequest * $requestedQty;

            SupplyRequest::create([
                'user_id' => $request->user()->id,
                'supply_id' => $supply->id,
                'code' => $this->generateRequestCode(),
                'quantity' => $requestedQty,
                'unit' => $supply->unit,
                'price_at_request' => $priceAtRequest,
                'total_price' => $totalPrice,
                'status' => 'Pending',
            ]);

            ToastMagic::success('Berhasil', 'Permintaan "' . $supply->name . '" berhasil diajukan.');

            return redirect()->route('data-my-supply-request');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal mengajukan permintaan! ' . $e->getMessage());

            return back()->withInput();
        }
    }

    public function requestIndex(Request $request)
    {
        $requests = SupplyRequest::with(['supply', 'approvedBy'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('supplies.user.requests', compact('requests'));
    }

    public function requestShow(SupplyRequest $supplyRequest)
    {
        abort_if($supplyRequest->user_id !== request()->user()->id, 403);
        $supplyRequest->load(['supply', 'approvedBy', 'user']);

        return view('supplies.user.request-show', compact('supplyRequest'));
    }

    private function generateRequestCode(): string
    {
        do {
            $code = 'REQ-SPL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (SupplyRequest::where('code', $code)->exists());

        return $code;
    }
}