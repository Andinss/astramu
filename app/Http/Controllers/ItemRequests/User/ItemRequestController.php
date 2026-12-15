<?php

namespace App\Http\Controllers\ItemRequests\User;

use App\Http\Controllers\Controller;
use App\Models\ItemRequest;
use App\Models\Unit;
use App\Notifications\ItemRequestSubmitted;
use App\Services\NotificationService;
use App\Support\Validation\FieldRules;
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
                'unit_id' => ['required', 'exists:units,id'],
                'name' => FieldRules::label(150),
                'brand' => FieldRules::label(100, false),
                'spesification' => FieldRules::freeText(255, 3),
                'price' => FieldRules::money(),
                'total_price' => FieldRules::money(),
                'item_type' => FieldRules::enum(['new', 'replacement']),
                'functional' => FieldRules::freeText(255, 3),
                'quantity' => FieldRules::number(1, 100000),
                'uom' => FieldRules::label(50),
                'date_request' => FieldRules::date(),
                'date_retrieved' => ['nullable', 'date', 'after_or_equal:date_request'],
                'urgency_level' => FieldRules::enum(['urgent_important', 'important', 'urgent', 'neither_urgent_not_important']),
                'reference_url' => FieldRules::url(),
            ];

            // Quantity dikirim sebagai teks berformat ribuan ("10.000").
            // Buang pemisah ribuan agar lolos validasi integer; huruf tetap ditolak rule.
            $request->merge([
                'quantity' => str_replace('.', '', (string) $request->input('quantity')),
            ]);

            $validatedData = $request->validate($rules);

            // Default status & pemilik pengajuan (kolom user_id NOT NULL).
            $validatedData['status'] = 'Pending';
            $validatedData['user_id'] = $request->user()->id;
            // Kode dibuat otomatis: 01/BAUK-UM/P/IX/2026 (input user diabaikan).
            $validatedData['code'] = ItemRequest::generateCode();
            // Kolom reference_url NOT NULL — kosongkan bila tidak diisi.
            $validatedData['reference_url'] = $validatedData['reference_url'] ?? '';

            $itemRequest = ItemRequest::create($validatedData);

            NotificationService::notifyByPermissions(['item-requests.approve-step-1'], new ItemRequestSubmitted([
                'category' => 'item_request',
                'title' => 'Pengajuan pengadaan baru',
                'message' => ($request->user()->name ?? 'Pengguna').' mengajukan pengadaan "'.($itemRequest->name ?: $itemRequest->spesification).'" ('.$itemRequest->code.').',
                'url' => route('item-request.show', $itemRequest),
                'reference_code' => $itemRequest->code,
                'status' => $itemRequest->statusLabel(),
                'actor_name' => $request->user()->name,
                'icon' => 'ri-file-list-3-line',
                'icon_bg' => 'bg-violet-50 text-violet-700 border-violet-200',
            ]), $request->user()->id);

            ToastMagic::success('Success', 'Berhasil Membuat Pengajuan Barang!');

            return redirect()->route('data-my-item-request');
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
                'unit_id' => ['required', 'exists:units,id'],
                'name' => FieldRules::label(150),
                'brand' => FieldRules::label(100, false),
                'spesification' => FieldRules::freeText(255, 3),
                'price' => FieldRules::money(),
                'total_price' => FieldRules::money(),
                'item_type' => FieldRules::enum(['new', 'replacement']),
                'functional' => FieldRules::freeText(255, 3),
                'quantity' => FieldRules::number(1, 100000),
                'uom' => FieldRules::label(50),
                'date_request' => FieldRules::date(),
                'date_retrieved' => ['nullable', 'date', 'after_or_equal:date_request'],
                'urgency_level' => FieldRules::enum(['urgent_important', 'important', 'urgent', 'neither_urgent_not_important']),
                'reference_url' => FieldRules::url(),
            ];

            // Quantity dikirim sebagai teks berformat ribuan ("10.000").
            $request->merge([
                'quantity' => str_replace('.', '', (string) $request->input('quantity')),
            ]);

            $validatedData = $request->validate($rules);
            // Kolom reference_url NOT NULL — kosongkan bila tidak diisi.
            $validatedData['reference_url'] = $validatedData['reference_url'] ?? '';

            $itemRequest->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Pengajuan!');

            return redirect()->route('data-my-item-request');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function destroy(Request $request, ItemRequest $itemRequest)
    {
        $wantsJson = $request->expectsJson();

        if ($itemRequest->status !== 'Pending') {
            $message = 'Hanya pengajuan dengan status Pending yang dapat dihapus.';

            if ($wantsJson) {
                return response()->json(['title' => 'Gagal Menghapus', 'message' => $message], 422);
            }

            ToastMagic::error('Gagal Menghapus', $message);

            return redirect()->route('data-my-item-request');
        }

        $code = $itemRequest->code;
        $itemRequest->delete();

        $message = 'Pengajuan "' . $code . '" Berhasil Dihapus.';

        if ($wantsJson) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-my-item-request');
    }
}
