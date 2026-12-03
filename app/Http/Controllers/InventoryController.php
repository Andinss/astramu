<?php

namespace App\Http\Controllers;

use App\Exports\InventoriesExport;
use App\Models\Inventory;
use App\Models\Room;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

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
        $inventory->generateQrFile();

        return view('inventories.show', compact('inventory'));
    }

    public function generateQr(Inventory $inventory)
    {
        $inventory->generateQrFile();

        return response(Storage::disk('public')->get($inventory->qrStoragePath()), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function printQr(Inventory $inventory)
    {
        $inventory->ensureQrToken();
        $inventory->load('room');

        return view('inventories.qr-print', compact('inventory'));
    }

    public function scanQr(string $code)
    {
        // Kode inventaris adalah tujuan utama QR. Token lama tetap diterima
        // agar QR yang sudah terlanjur dicetak sebelum perubahan ini tetap
        // bisa dipindai.
        $inventory = Inventory::with(['room', 'user'])
            ->where('code', $code)
            ->orWhere('qr_token', $code)
            ->firstOrFail();

        return view('inventory-qr-page', compact('inventory'));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'quantity' => 'required|integer|min:1',
                'unit' => 'required|string|max:50',
                'category' => 'required|string|max:255',
                'brand' => 'required|string|max:255',
                'serial_number' => 'nullable|string|max:255',
                'room_id' => 'nullable|exists:rooms,id',
                'pic_name' => 'nullable|string|max:255',
                'condition' => 'required|in:baik,diperbaiki,rusak',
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
            ToastMagic::error('Error', 'Gagal Membuat Data Inventaris ! '.$message);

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
                'unit' => 'required|string|max:50',
                'category' => 'required|string|max:255',
                'brand' => 'required|string|max:255',
                'serial_number' => 'nullable|string|max:255',
                'room_id' => 'nullable|exists:rooms,id',
                'pic_name' => 'nullable|string|max:255',
                'condition' => 'required|in:baik,diperbaiki,rusak',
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

        ToastMagic::success('Berhasil', 'Inventaris "'.$name.'" Berhasil Dihapus.');

        return redirect()->route('data-inventory');
    }

    /**
     * Export inventaris — Excel (Unduh) atau halaman cetak/PDF.
     * Filter kategori, lokasi & kondisi dari form modal export.
     */
    public function export(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $inventories = $this->baseInventoryQuery($request)->get()->sortBy('code')->values();

        if (($request->input('export_format') ?? 'pdf') === 'pdf') {
            return response()->view('inventories.print', $this->printContext($request, $inventories));
        }

        return Excel::download(new InventoriesExport($inventories), 'inventaris-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Halaman cetak inventaris (dipakai Export PDF).
     */
    public function print(Request $request)
    {
        $inventories = $this->baseInventoryQuery($request)->get()->sortBy('code')->values();

        return response()->view('inventories.print', $this->printContext($request, $inventories));
    }

    /**
     * Query dasar inventaris yang dipakai export & print.
     */
    private function baseInventoryQuery(Request $request): Builder
    {
        $kategori = $request->input('kategori');
        $lokasi = $request->input('lokasi');
        $kondisi = $request->input('kondisi');

        return Inventory::query()
            ->with('room')
            ->when($kategori, fn ($query) => $query->where('category', $kategori))
            ->when($lokasi, fn ($query) => $query->whereHas('room', fn ($q) => $q->where('code', $lokasi)))
            ->when($kondisi, fn ($query) => $query->where('condition', $kondisi));
    }

    /**
     * Data view halaman cetak inventaris.
     */
    private function printContext(Request $request, Collection $inventories): array
    {
        $conditionLabels = [
            'baik' => 'Baik',
            'diperbaiki' => 'Diperbaiki',
            'rusak' => 'Rusak',
        ];
        $kondisi = $request->input('kondisi');

        return [
            'inventories' => $inventories,
            'kategoriFilter' => $request->input('kategori'),
            'lokasiFilter' => $request->input('lokasi'),
            'kondisiLabel' => is_string($kondisi) && isset($conditionLabels[$kondisi])
                ? $conditionLabels[$kondisi]
                : $kondisi,
        ];
    }
}