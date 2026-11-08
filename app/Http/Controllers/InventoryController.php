<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Room;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('room')->get();
        return view('inventories.index', compact('inventories'));
    }

    public function create()
    {
        $rooms = Room::all();

        return view('inventories.create', [
            'action' => route('inventory.store'),
            'method' => 'POST',
            'inventory' => null,
            'rooms' => $rooms,
            'generatedCode' => Inventory::generateCode(),
        ]);
    }

    public function show(Inventory $inventory)
    {
        $inventory->load('room', 'user');
        $inventory->ensureQrToken();
        return view('inventories.show', compact('inventory'));
    }

    /**
     * Generate gambar QR (SVG) untuk inventaris.
     * File dibuat sekali saja — endpoint ini hanya mengembalikan
     * file yang sudah tersimpan pada panggilan berikutnya.
     */
    public function generateQr(Inventory $inventory)
    {
        $inventory->generateQrFile();

        return response(Storage::disk('public')->get($inventory->qrStoragePath()), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    /**
     * Halaman cetak QR — dibuka lewat tombol "Cetak QR" (onclick _blank).
     * PDF dibuat lewat dialog cetak browser (Ctrl+P / Save as PDF),
     * tanpa library PDF terpisah.
     */
    public function printQr(Inventory $inventory)
    {
        $inventory->ensureQrToken();
        $inventory->load('room');

        return view('inventories.qr-print', compact('inventory'));
    }

    /**
     * Tujuan saat token QR dipindai.
     *
     * TODO: ganti redirect di bawah ini dengan halaman tujuan final
     * saat QR di-scan. Untuk sekarang redirect sementara ke detail
     * inventaris supaya alurnya bisa diuji end-to-end.
     */
    public function scanQr(string $token)
    {
        $inventory = Inventory::where('qr_token', $token)->firstOrFail();

        return redirect()->route('inventory.show', $inventory);
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'quantity' => 'required|integer|min:1',
                'category' => 'required|string|max:255',
                'brand' => 'required|string|max:255',
                'serial_number' => 'nullable|string|max:255',
                'room_id' => 'nullable|exists:rooms,id',
                'pic_name' => 'nullable|string|max:255',
                'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
                'acquired_at' => 'required|date',
                'price' => 'required|string',
                'image_inventory' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            $data['price'] = (float) str_replace('.', '', $data['price']);
            $data['code'] = Inventory::generateCode();
            $data['qr_token'] = (string) Str::uuid();

            if ($request->hasFile('image_inventory')) {
                $data['image_inventory'] = $request->file('image_inventory')->store('inventory-img');
            }

            $data['user_id'] = $userId;

            Inventory::create($data);

            ToastMagic::success('Success', 'Berhasil Membuat Data Inventaris !');

            return redirect()->route('data-inventory');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Error', 'Gagal Membuat Data Inventaris ! ' . $message);

            return back()->withInput();
        }
    }

    public function edit(Inventory $inventory)
    {
        $rooms = Room::all();

        return view('inventories.edit', [
            'action' => route('inventory.update', $inventory),
            'method' => 'PUT',
            'inventory' => $inventory,
            'rooms' => $rooms,
        ]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        try {
            $rules = [
                'name' => 'required|string|max:255',
                'quantity' => 'required|integer|min:1',
                'category' => 'required|string|max:255',
                'brand' => 'required|string|max:255',
                'serial_number' => 'nullable|string|max:255',
                'room_id' => 'nullable|exists:rooms,id',
                'pic_name' => 'nullable|string|max:255',
                'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
                'acquired_at' => 'required|date',
                'price' => 'required|string',
                'image_inventory' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ];

            $validatedData = $request->validate($rules);

            $validatedData['price'] = (float) str_replace('.', '', $validatedData['price']);

            if ($request->file('image_inventory')) {
                if ($inventory->image_inventory) {
                    Storage::delete($inventory->image_inventory);
                }

                $validatedData['image_inventory'] = $request->file('image_inventory')->store('inventory-img');
            }

            $inventory->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Inventaris !');

            return redirect()->route('data-inventory');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy(Inventory $inventory)
    {
        $name = $inventory->name;

        if ($inventory->image_inventory) {
            Storage::delete($inventory->image_inventory);
        }

        $inventory->delete();

        ToastMagic::success('Berhasil', 'Inventaris "' . $name . '" Berhasil Dihapus.');

        return redirect()->route('data-inventory');
    }
}