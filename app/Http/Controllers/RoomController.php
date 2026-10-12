<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Room;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('facilities')->latest()->get();
        return view('rooms.index', compact('rooms'));
    }
    public function create()
    {
        $facilities = Facility::all();
        return view(
            'rooms.create',
            [
                'action' => route('room.store'),
                'method' => 'POST',
                'room' => null,
            ],
            compact('facilities'),
        );
    }
    public function store(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $userId = $user->id;
        }
        try {
            // dd($request->all());
            $data = $request->validate([
                'code' => 'required',
                'name_building' => 'required|string|max:255',
                'width' => 'required|numeric|min:0',
                'height' => 'required|numeric|min:0',
                'chair_total' => 'required|integer|min:0',
                'image_room' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
                'facilities' => 'required|array|min:1',
                'facilities.*' => 'exists:facilities,id',
                'is_active' => 'required|boolean',
            ]);
            if ($request->hasFile('image_room')) {
                $data['image_room'] = $request->file('image_room')->store('room-img');
            }
            $data['user_id'] = $userId;
            $room = Room::create($data);
            $room->syncFacilities($data['facilities']);
            ToastMagic::success('Success', 'Berhasil Membuat Data Pengguna !');
            return redirect()->route('data-room');
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Error', 'Gagal Membuat Data Pengguna !' . $message);
            return back()->withInput();
        }
    }

    public function edit(Room $room)
    {
        $facilities = Facility::all();
        return view(
            'rooms.edit',
            [
                'action' => route('room.update', $room),
                'method' => 'PUT',
                'room' => $room,
            ],
            compact('facilities'),
        );
    }

    public function update(Request $request, $id)
    {
        try {
            $room = Room::findOrFail($id);

            $rules = [
                'code' => 'required',
                'name_building' => 'required|string|max:255',
                'width' => 'required|numeric|min:0',
                'height' => 'required|numeric|min:0',
                'chair_total' => 'required|integer|min:0',
                'image_room' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
                'facilities' => 'required|array|min:1',
                'facilities.*' => 'exists:facilities,id',
                'is_active' => 'required|boolean',
            ];

            $validatedData = $request->validate($rules);
            if ($request->file('image_room')) {
                if ($room->image_room) {
                    Storage::delete($room->image_room);
                }

                $validatedData['image_room'] = $request->file('image_room')->store('room-img');
            }
            $room->update($validatedData);
            $room->syncFacilities($validatedData['facilities']);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Ruangan !');

            return redirect()->route('data-room');
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Validasi Gagal', $message);
            ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function destroy(Request $request, Room $room)
    {
        $wantsJson = $request->expectsJson();

        $name = $room->name_building;
        Storage::delete($room->image_room);
        $room->delete();

        $message = 'Ruangan "' . $name . '" berhasil dihapus.';

        if ($wantsJson) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-room');
    }

    public function toggleActive(Room $room)
    {
        $room->update(['is_active' => !$room->is_active]);

        ToastMagic::success('Berhasil', 'Ruangan "' . $room->name . '" berhasil ' . ($room->is_active ? 'diaktifkan' : 'dinonaktifkan') . '.');

        return redirect()->route('data-user');
    }
}
