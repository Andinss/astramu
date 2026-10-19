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
    $itemRequest->load(['unit', 'user']);

    return view('item-requests.user.show', compact('itemRequest'));
    }

    public function create()
    {
        $units=Unit::all();
        return view('item-requests.user.create', [
            'action'      => route('my-item-request.store'),
            'method'      => 'POST',
            'itemRequest' => null,
        ],compact('units'));
    }

    public function store(Request $request)
    {
        try {
            $rules = [
                'unit_id'        => 'required|exists:units,id',
                'code'           => 'required|string|max:255|unique:item_requests,code',
                'spesification'  => 'required|string|max:255',
                'price'          => 'required|string|max:255',
                'total_price'    => 'required|string|max:255',
                'item_type'      => 'required|in:new,replacement',
                'functional'     => 'required|string|max:255',
                'quantity'       => 'required|string|max:255',
                'uom'            => 'required|string|max:50',
                'date_request'   => 'required|date',
                'date_retrieved' => 'required|date|after_or_equal:date_request',
                'urgency_level'  => 'required|in:urgent_important,important,urgent,neither_urgent_not_important',
                'reference_url'  => 'nullable|url|max:500',
            ];

            $validatedData = $request->validate($rules);

            // Default status & pemilik pengajuan (kolom user_id NOT NULL).
            $validatedData['status'] = 'Pending';
            $validatedData['user_id'] = $request->user()->id;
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
         $units=Unit::all();
        return view('item-requests.user.edit', [
            'action'      => route('my-item-request.update', $itemRequest),
            'method'      => 'PUT',
            'itemRequest' => $itemRequest,
        ],compact('units'));
    }

    public function update(Request $request, ItemRequest $itemRequest)
    {
        try {
            $rules = [
                'unit_id'        => 'required|exists:units,id',
                'code'           => 'required|string|max:255|unique:item_requests,code,' . $itemRequest->id,
                'spesification'  => 'required|string|max:255',
                'price'          => 'required|string|max:255',
                'total_price'    => 'required|string|max:255',
                'item_type'      => 'required|in:new,replacement',
                'functional'     => 'required|string|max:255',
                'quantity'       => 'required|string|max:255',
                'uom'            => 'required|string|max:50',
                'date_request'   => 'required|date',
                'date_retrieved' => 'required|date|after_or_equal:date_request',
                'urgency_level'  => 'required|in:urgent_important,important,urgent,neither_urgent_not_important',
                'reference_url'  => 'nullable|url|max:500',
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
