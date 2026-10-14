<?php

namespace App\Http\Controllers\ItemRequests\Management;

use App\Http\Controllers\Controller;
use App\Models\ItemRequest;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ItemRequestController extends Controller
{
    /**
     * Daftar seluruh pengajuan (sisi manajemen / admin).
     */
    public function index()
    {
        $itemRequests = ItemRequest::with(['unit', 'user'])
            ->latest()
            ->get();

        return view('item-requests.management.index', compact('itemRequests'));
    }

    /**
     * Detail satu pengajuan.
     */
    public function show(ItemRequest $itemRequest)
    {
        $itemRequest->load(['unit', 'user']);

        return view('item-requests.management.show', compact('itemRequest'));
    }

    /**
     * Setujui / tolak pengajuan.
     */
    public function approve(Request $request, ItemRequest $itemRequest)
    {
        try {
            $validated = $request->validate([
                'status'        => 'required|in:Approved,Rejected',
                'reject_reason' => 'required_if:status,Rejected|nullable|string|max:500',
            ]);

            $itemRequest->update([
                'status'        => $validated['status'],
                'reject_reason' => $validated['reject_reason'] ?? null,
            ]);

            ToastMagic::success(
                'Berhasil',
                $validated['status'] === 'Approved'
                    ? 'Pengajuan "' . $itemRequest->code . '" disetujui.'
                    : 'Pengajuan "' . $itemRequest->code . '" ditolak.'
            );

            return redirect()->route('item-request.show', $itemRequest);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal memperbarui status! ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Hapus pengajuan (hanya status Pending, konsisten dengan sisi user).
     */
    public function destroy(ItemRequest $itemRequest)
    {
        if ($itemRequest->status !== 'Pending') {
            ToastMagic::error('Gagal Menghapus', 'Hanya pengajuan dengan status Pending yang dapat dihapus.');

            return redirect()->route('data-item-request');
        }

        $itemRequest->delete();

        ToastMagic::success('Berhasil', 'Pengajuan "' . $itemRequest->code . '" berhasil dihapus.');

        return redirect()->route('data-item-request');
    }
}
