<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Room;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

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
        return view('inventories.show', compact('inventory'));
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