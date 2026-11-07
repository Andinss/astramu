<?php

namespace App\Http\Controllers\ItemRequests\User;

use App\Http\Controllers\Controller;
use App\Models\ItemRequest;
use App\Models\Unit;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ItemRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        $itemRequests = ItemRequest::with(['unit', 'user'])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('item-requests.user.index', compact('itemRequests'));
    }
    
    public function show(ItemRequest $itemRequest)
    {
        abort_if($itemRequest->user_id !== Auth::id(), 403);
        $itemRequest->load(['unit', 'user', 'biroApprover', 'warekApprover']);

        return view('item-requests.user.show', compact('itemRequest'));
    }

    public function create()
    {
        $units = Unit::all();
        // Preview kode otomatis (01/BAUK-UM/P/IX/2026).
        $suggestedCode = ItemRequest::generateCode();

        return view(
            'item-requests.user.create',
            [
                'action' => route('my-item-request.store'),
                'method' => 'POST',
                'itemRequest' => null,
                'suggestedCode' => $suggestedCode,
            ],
            compact('units'),
        );
    }

    public function store(Request $request)
    {
        try {
            $rules = [
                'unit_id' => 'required|exists:units,id',
                'name' => 'required|string|max:255',
                'brand' => 'nullable|string|max:255',
                'spesification' => 'required|string|max:255',
                'price' => 'required|string|max:255',
                'total_price' => 'required|string|max:255',
                'item_type' => 'required|in:new,replacement',
                'functional' => 'required|string|max:255',
                'quantity' => 'required|string|max:255',
                'uom' => 'required|string|max:50',
                'date_request' => 'required|date',
                'date_retrieved' => 'nullable|date|after_or_equal:date_request',
                'urgency_level' => 'required|in:urgent_important,important,urgent,neither_urgent_not_important',
                'reference_url' => 'nullable|url|max:500',
            ];

            $validatedData = $request->validate($rules);

            // Default status & pemilik pengajuan (kolom user_id NOT NULL).
            $validatedData['status'] = 'Pending';
            $validatedData['user_id'] = $request->user()->id;
            // Kode dibuat otomatis: 01/BAUK-UM/P/IX/2026 (input user diabaikan).
            $validatedData['code'] = ItemRequest::generateCode();
            // Kolom reference_url NOT NULL — kosongkan bila tidak diisi.
            $validatedData['reference_url'] = $validatedData['reference_url'] ?? '';

            ItemRequest::create($validatedData);

            ToastMagic::success('Success', 'Berhasil Membuat Pengajuan Barang!');

            return redirect()->route('data-my-item-request');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal membuat data! ' . $e->getMessage());

            return back()->withInput();
        }
    }

    public function edit(ItemRequest $itemRequest)
    {
        $units = Unit::all();
        return view(
            'item-requests.user.edit',
            [
                'action' => route('my-item-request.update', $itemRequest),
                'method' => 'PUT',
                'itemRequest' => $itemRequest,
            ],
            compact('units'),
        );
    }

    public function update(Request $request, ItemRequest $itemRequest)
    {
        try {
            $rules = [
                'unit_id' => 'required|exists:units,id',
                'name' => 'required|string|max:255',
                'brand' => 'nullable|string|max:255',
                'spesification' => 'required|string|max:255',
                'price' => 'required|string|max:255',
                'total_price' => 'required|string|max:255',
                'item_type' => 'required|in:new,replacement',
                'functional' => 'required|string|max:255',
                'quantity' => 'required|string|max:255',
                'uom' => 'required|string|max:50',
                'date_request' => 'required|date',
                'date_retrieved' => 'nullable|date|after_or_equal:date_request',
                'urgency_level' => 'required|in:urgent_important,important,urgent,neither_urgent_not_important',
                'reference_url' => 'nullable|url|max:500',
            ];

            $validatedData = $request->validate($rules);
            // Kolom reference_url NOT NULL — kosongkan bila tidak diisi.
            $validatedData['reference_url'] = $validatedData['reference_url'] ?? '';

            $itemRequest->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Pengajuan!');

            return redirect()->route('data-my-item-request');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function destroy(ItemRequest $itemRequest)
    {
        if ($itemRequest->status !== 'Pending') {
            ToastMagic::error('Gagal Menghapus', 'Hanya pengajuan dengan status Pending yang dapat dihapus.');

            return redirect()->route('data-my-item-request');
        }

        $itemRequest->delete();

        ToastMagic::success('Berhasil', 'Pengajuan "' . $itemRequest->code . '" Berhasil Dihapus.');

        return redirect()->route('data-my-item-request');
    }
}
