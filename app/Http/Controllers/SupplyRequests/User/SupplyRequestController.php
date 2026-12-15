<?php

namespace App\Http\Controllers\SupplyRequests\User;

use App\Http\Controllers\Controller;
use App\Models\Supplie;
use App\Models\SupplyRequest;
use App\Notifications\SupplyRequestSubmitted;
use App\Services\NotificationService;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SupplyRequestController extends Controller
{
    public function index(Request $request)
    {
        $supplies = Supplie::with('user')->latest()->get();

        $myRequests = SupplyRequest::where('user_id', $request->user()->id)
            ->latest()
            ->take(20)
            ->get();

        return view('supply-requests.user.index', compact('supplies', 'myRequests'));
    }

    public function show(Supplie $supply)
    {
        $supply->load('user');

        $myRequests = SupplyRequest::where('user_id', request()->user()->id)
            ->where('supply_id', $supply->id)
            ->latest()
            ->get();

        return view('supply-requests.user.show', compact('supply', 'myRequests'));
    }

    public function requestStore(Request $request, Supplie $supply)
    {
        try {
            $rules = [
                'quantity' => FieldRules::number(1, 100000),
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

            $supplyRequest = SupplyRequest::create([
                'user_id' => $request->user()->id,
                'supply_id' => $supply->id,
                'code' => SupplyRequest::generateCode(),
                'quantity' => $requestedQty,
                'unit' => $supply->unit,
                'price_at_request' => $priceAtRequest,
                'total_price' => $totalPrice,
                'status' => 'Pending',
            ]);

            NotificationService::notifyByPermissions(['supplies.edit'], new SupplyRequestSubmitted([
                'category' => 'supply_request',
                'title' => 'Permintaan persediaan baru',
                'message' => ($request->user()->name ?? 'Pengguna').' meminta '.$requestedQty.' '.$supply->unit.' "'.$supply->name.'" ('.$supplyRequest->code.').',
                'url' => route('supply-request.show', $supplyRequest),
                'reference_code' => $supplyRequest->code,
                'status' => $supplyRequest->statusLabel(),
                'actor_name' => $request->user()->name,
                'icon' => 'ri-archive-2-line',
                'icon_bg' => 'bg-orange-50 text-orange-700 border-orange-200',
            ]), $request->user()->id);

            ToastMagic::success('Berhasil', 'Permintaan "' . $supply->name . '" berhasil diajukan.');

            return redirect()->route('my-supply-request.index');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal mengajukan permintaan. Coba lagi.');

            return back()->withInput();
        }
    }

    public function requestIndex(Request $request)
    {
        $requests = SupplyRequest::with(['supply', 'approvedBy'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('supply-requests.user.requests', compact('requests'));
    }

    public function requestShow(SupplyRequest $supplyRequest)
    {
        abort_if($supplyRequest->user_id !== request()->user()->id, 403);
        $supplyRequest->load(['supply', 'approvedBy', 'user']);

        return view('supply-requests.user.request-show', compact('supplyRequest'));
    }
}
