<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::all();
        return view('facilities.index', compact('facilities'));
    }

    public function create()
    {
        return view('facilities.create', [
            'action' => route('facility.store'),
            'method' => 'POST',
            'facility' => null,
        ]);
    }

    public function store(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $userId = $user->id;
        }
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255',
                'quantity' => 'required|string|max:255',
                'merk' => 'required|string|max:255',
                'description' => 'nullable|string|max:255',
                'is_active' => 'required',
                'image_facility' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);
            if ($request->hasFile('image_facility')) {
                $data['image_facility'] = $request->file('image_facility')->store('facility-img');
            }
            $data['user_id'] = $userId;
            Facility::create($data);

            ToastMagic::success('Success', 'Berhasil Membuat Data Fasilitas !');

            return redirect()->route('data-facility');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Error', 'Gagal Membuat Data Fasilitas ! ' . $message);

            return back()->withInput();
        }
    }

    public function edit(Facility $facility)
    {
        return view('facilities.edit', [
            'action' => route('facility.update', $facility),
            'method' => 'PUT',
            'facility' => $facility,
        ]);
    }

    public function update(Request $request, $id)
    {
        $facility = Facility::findOrFail($id);
        try {
            $rules = [
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255',
                'quantity' => 'required|string|max:255',
                'merk' => 'required|string|max:255',
                'description' => 'nullable|string|max:255',
                'is_active' => 'required',
                'image_facility' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ];
            $validatedData = $request->validate($rules);

            if ($request->file('image_facility')) {
                if ($facility->image_facility) {
                    Storage::delete($facility->image_facility);
                }

                $validatedData['image_facility'] = $request->file('image_facility')->store('facility-img');
            }
            $facility->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Fasilitas !');

            return redirect()->route('data-facility');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy(Facility $facility)
    {
        $name = $facility->name;
        Storage::delete($facility->image_facility);
        $facility->delete();

        ToastMagic::success('Berhasil', 'Fasilitas "' . $name . '" Berhasil Dihapus.');

        return redirect()->route('data-facility');
    }
}
