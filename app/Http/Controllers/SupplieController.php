<?php

namespace App\Http\Controllers;

use App\Models\Supplie;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SupplieController extends Controller
{
    public function index()
    {
        $supplies = Supplie::all();
        return view('supplies.management.index', compact('supplies'));
    }

    public function create()
    {
        return view('supplies.management.create', [
            'action' => route('supplie.store'),
            'method' => 'POST',
            'supply' => null,
        ]);
    }

    public function show(Supplie $supply)
    {
        return view('supplies.management.show', compact('supply'));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255',
                'category' => 'required|string|max:255',
                'brand' => 'nullable|string|max:255',
                'quantity' => 'required|string|max:255',
                'unit' => 'required|string|max:50',
                'price' => 'required|numeric|min:0',
                'acquired_at' => 'nullable|date',
                'description' => 'nullable|string|max:255',
                'image_supply' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            if ($request->hasFile('image_supply')) {
                $data['image_supply'] = $request->file('image_supply')->store('supply-img');
            }

            $data['user_id'] = $userId;

            Supplie::create($data);

            ToastMagic::success('Success', 'Berhasil Membuat Data Persediaan !');

            return redirect()->route('data-supplie');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Error', 'Gagal Membuat Data Persediaan ! ' . $message);

            return back()->withInput();
        }
    }

    public function edit(Supplie $supply)
    {
        return view('supplies.management.edit', [
            'action' => route('supplie.update', $supply),
            'method' => 'PUT',
            'supply' => $supply,
        ]);
    }

    public function update(Request $request, $id)
    {
        $supply = Supplie::findOrFail($id);

        try {
            $rules = [
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255',
                'category' => 'required|string|max:255',
                'brand' => 'nullable|string|max:255',
                'quantity' => 'required|string|max:255',
                'unit' => 'required|string|max:50',
                'price' => 'required|numeric|min:0',
                'acquired_at' => 'nullable|date',
                'description' => 'nullable|string|max:255',
                'image_supply' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ];

            $validatedData = $request->validate($rules);

            if ($request->file('image_supply')) {
                if ($supply->image_supply) {
                    Storage::delete($supply->image_supply);
                }

                $validatedData['image_supply'] = $request->file('image_supply')->store('supply-img');
            }

            $supply->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Persediaan !');

            return redirect()->route('data-supplie');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy(Supplie $supply)
    {
        $name = $supply->name;

        if ($supply->image_supply) {
            Storage::delete($supply->image_supply);
        }

        $supply->delete();

        ToastMagic::success('Berhasil', 'Persediaan "' . $name . '" Berhasil Dihapus.');

        return redirect()->route('data-supplie');
    }
}