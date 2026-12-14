<?php

namespace App\Http\Controllers;

use App\Exports\InventoriesExport;
use App\Http\Controllers\Concerns\StoresSafeUploads;
use App\Models\Inventory;
use App\Models\Room;
use App\Services\DepreciationService;
use App\Support\Validation\FieldRules;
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
    use StoresSafeUploads;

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

        $depreciation = DepreciationService::breakdown($inventory);

        return view('inventories.show', compact('inventory', 'depreciation'));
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
                'name' => FieldRules::label(150),
                'quantity' => FieldRules::number(1, 100000),
                'unit' => FieldRules::label(50),
                'category' => FieldRules::label(100),
                'brand' => FieldRules::label(100),
                'serial_number' => ['nullable', 'string', 'min:2', 'max:100', 'regex:/^[A-Za-z0-9._\-\/#\s]+$/'],
                'room_id' => ['nullable', 'exists:rooms,id'],
                'pic_name' => FieldRules::personName(100, false),
                'condition' => FieldRules::enum(['baik', 'diperbaiki', 'rusak']),
                'acquired_at' => FieldRules::date(),
                'price' => FieldRules::money(),
                'other_expenses' => FieldRules::money(false),
                'use_life_months' => FieldRules::enum(['48', '60', '240']),
                'image_inventory' => FieldRules::image(),
            ]);

            $data['price'] = (float) str_replace('.', '', $data['price']);
            $data['other_expenses'] = (float) str_replace('.', '', $data['other_expenses'] ?? '0');

            // Harga perolehan = harga beli + biaya lain-lain. Nilai buku awal
            // sama dengan harga perolehan (belum ada penyusutan).
            $data['acquisition_cost'] = $data['price'] + $data['other_expenses'];
            $data['book_value'] = $data['acquisition_cost'];
            $data['code'] = Inventory::generateCode();
            $data['qr_token'] = (string) Str::uuid();

            if ($request->hasFile('image_inventory')) {
                $data['image_inventory'] = $this->storeSafeImage(
                    $request->file('image_inventory'),
                    'inventory-img'
                );
            }

            $data['user_id'] = $userId;

            Inventory::create($data);

            ToastMagic::success('Success', 'Berhasil Membuat Data Inventaris !');

            return redirect()->route('data-inventory');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Error', 'Gagal Membuat Data Inventaris ! '.$message);

            return back()->withErrors($e->validator)->withInput();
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
                'name' => FieldRules::label(150),
                'quantity' => FieldRules::number(1, 100000),
                'unit' => FieldRules::label(50),
                'category' => FieldRules::label(100),
                'brand' => FieldRules::label(100),
                'serial_number' => ['nullable', 'string', 'min:2', 'max:100', 'regex:/^[A-Za-z0-9._\-\/#\s]+$/'],
                'room_id' => ['nullable', 'exists:rooms,id'],
                'pic_name' => FieldRules::personName(100, false),
                'condition' => FieldRules::enum(['baik', 'diperbaiki', 'rusak']),
                'acquired_at' => FieldRules::date(),
                'price' => FieldRules::money(),
                'other_expenses' => FieldRules::money(false),
                'use_life_months' => FieldRules::enum(['48', '60', '240']),
                'image_inventory' => FieldRules::image(),
            ];

            $validatedData = $request->validate($rules);

            $validatedData['price'] = (float) str_replace('.', '', $validatedData['price']);
            $validatedData['other_expenses'] = (float) str_replace('.', '', $validatedData['other_expenses'] ?? '0');
            $validatedData['acquisition_cost'] = $validatedData['price'] + $validatedData['other_expenses'];

            // Nilai buku mengikuti harga perolehan baru dikurangi penyusutan
            // yang sudah tercatat (histori pengurang tidak diubah).
            $postedDepreciation = (float) $inventory->depreciations()->sum('depreciation_amount');
            $validatedData['book_value'] = max(
                0,
                round($validatedData['acquisition_cost'] - $postedDepreciation, 2)
            );

            if ($request->file('image_inventory')) {
                if ($inventory->image_inventory) {
                    Storage::delete($inventory->image_inventory);
                }

                $validatedData['image_inventory'] = $this->storeSafeImage(
                    $request->file('image_inventory'),
                    'inventory-img'
                );
            }

            $inventory->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Inventaris !');

            return redirect()->route('data-inventory');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy(Request $request, Inventory $inventory)
    {
        $name = $inventory->name;

        if ($inventory->image_inventory) {
            Storage::delete($inventory->image_inventory);
        }

        $inventory->delete();

        $message = 'Inventaris "'.$name.'" Berhasil Dihapus.';

        if ($request->expectsJson()) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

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
            ->with(['room', 'depreciations'])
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