<?php

namespace App\Http\Controllers;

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
        $rooms = Room::withCount('inventories')->latest()->get();
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create', [
            'action' => route('room.store'),
            'method' => 'POST',
            'room' => null,
        ]);
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        try {
            $data = $request->validate([
                'code'          => 'required|unique:rooms',
                'name_building' => 'required|string|max:255',
                'width'         => 'required|numeric|min:0',
                'height'        => 'required|numeric|min:0',
                'length'        => 'required|numeric|min:0',
                'chair_total'   => 'required|integer|min:0',
                'is_active'     => 'required|boolean',
                'new_images'    => 'nullable|array|max:7',
                'new_images.*'  => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            // Simpan gambar (multiple) sebagai JSON array di kolom image_room
            $paths = [];
            if ($request->hasFile('new_images')) {
                foreach ($request->file('new_images') as $index => $file) {
                    $ext = $file->getClientOriginalExtension() ?: $file->extension();
                    $filename = $data['code'] . '_' . ($index + 1) . '.' . $ext;
                    $paths[] = $file->storeAs('room-img/' . $data['code'], $filename, 'public');
                }
            }

            $data['image_room'] = count($paths) ? json_encode($paths) : null;
            $data['user_id'] = $userId;

            Room::create($data);

            ToastMagic::success('Success', 'Berhasil membuat data ruangan!');
            return redirect()->route('data-room');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Error', 'Gagal membuat data ruangan! ' . $message);
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', [
            'action' => route('room.update', $room),
            'method' => 'PUT',
            'room'   => $room,
        ]);
    }

    public function update(Request $request, Room $room)
    {
        try {
            $rules = [
                'code'          => 'required|unique:rooms,code,' . $room->id,
                'name_building' => 'required|string|max:255',
                'width'         => 'required|numeric|min:0',
                'height'        => 'required|numeric|min:0',
                'length'        => 'required|numeric|min:0',
                'chair_total'   => 'required|integer|min:0',
                'is_active'     => 'required|boolean',
                'new_images'    => 'nullable|array|max:7',
                'new_images.*'  => 'image|mimes:jpg,jpeg,png,webp|max:5120',
                'replace_paths' => 'nullable|string',
            ];

            $validated = $request->validate($rules);

            // Foto baru hanya diproses saat form disimpan, jadi menekan
            // "Batal" tidak mengubah gambar sama sekali. `replace_paths`
            // sejajar dengan `new_images[]`: path lama yang diganti, atau ""
            // untuk foto tambahan.
            if ($request->hasFile('new_images')) {
                $existing = json_decode($room->image_room ?? '[]', true) ?: [];
                $replacePaths = json_decode($request->input('replace_paths', '[]'), true) ?: [];

                foreach ($request->file('new_images') as $i => $file) {
                    $oldPath = $replacePaths[$i] ?? '';
                    $position = is_string($oldPath) && $oldPath !== ''
                        ? array_search($oldPath, $existing, true)
                        : false;

                    if ($position === false) {
                        $position = count($existing);
                        $oldPath = '';
                    }

                    if ($position >= 7) {
                        continue;
                    }

                    $ext = $file->getClientOriginalExtension() ?: $file->extension();
                    $filename = $validated['code'] . '_' . ($position + 1) . '_' . uniqid() . '.' . $ext;
                    $existing[$position] = $file->storeAs('room-img/' . $validated['code'], $filename, 'public');

                    if ($oldPath !== '') {
                        Storage::disk('public')->delete($oldPath);
                    }
                }

                $validated['image_room'] = json_encode(array_values($existing));
            }

            $room->update($validated);

            ToastMagic::success('Success', 'Berhasil memperbarui data ruangan!');
            return redirect()->route('data-room');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy(Request $request, Room $room)
    {
        $wantsJson = $request->expectsJson();
        $name = $room->name_building;
        $images = json_decode($room->image_room ?? '[]', true) ?: [];
        if (count($images)) {
            Storage::disk('public')->delete($images);
        }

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

        ToastMagic::success(
            'Berhasil',
            'Ruangan "' . $room->name_building . '" berhasil ' .
                ($room->is_active ? 'diaktifkan' : 'dinonaktifkan') . '.'
        );

        return redirect()->route('data-room');
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

    public function uploadImage(Request $request, Room $room)
    {
        try {
            $validated = $request->validate([
                'image'    => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
                'old_path' => 'nullable|string',
            ]);

            if (!$request->hasFile('image')) {
                return response()->json(['success' => false, 'message' => 'Tidak ada file yang diupload'], 400);
            }

            $file = $request->file('image');
            $roomCode = $room->code;
            $ext = $file->getClientOriginalExtension() ?: $file->extension();
            $filename = $roomCode . '_' . time() . '.' . $ext;
            $path = $file->storeAs('rooms/' . $roomCode, $filename, 'public');

            $existing = json_decode($room->image_room ?? '[]', true) ?: [];
            $oldPath  = $validated['old_path'] ?? null;

            // Ganti gambar lama: hapus berkas lama, lalu tukar path-nya pada
            // posisi yang sama supaya urutan gambar tetap.
            if ($oldPath && in_array($oldPath, $existing, true)) {
                Storage::disk('public')->delete($oldPath);

                $index = array_search($oldPath, $existing, true);
                $existing[$index] = $path;
            } else {
                if (count($existing) >= 7) {
                    Storage::disk('public')->delete($path);
                    return response()->json([
                        'success' => false,
                        'message' => 'Maksimal 7 gambar per ruangan.',
                    ], 422);
                }

                $existing[] = $path;
            }

            $room->update(['image_room' => json_encode(array_values($existing))]);

            // Kirim URL relatif: `Storage::url()` memakai APP_URL, sehingga
            // bisa menunjuk host/port yang salah (mis. artisan serve atau https)
            // dan membuat preview gambar gagal dimuat.
            $absoluteUrl = Storage::disk('public')->url($path);
            $relativeUrl = parse_url($absoluteUrl, PHP_URL_PATH) ?: '/storage/' . ltrim($path, '/');

            return response()->json([
                'success' => true,
                'path'    => $path,
                'url'     => $relativeUrl,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => implode("\n", $e->validator->errors()->all()),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus satu gambar (mode edit), path dikirim di body JSON.
     */
    public function deleteImage(Request $request, Room $room)
    {
        try {
            $request->validate([
                'path' => 'required|string',
            ]);

            $path = $request->input('path');
            $existing = json_decode($room->image_room ?? '[]', true) ?: [];

            if (!in_array($path, $existing, true)) {
                return response()->json(['success' => false, 'message' => 'Gambar tidak ditemukan'], 404);
            }

            Storage::disk('public')->delete($path);
            $existing = array_values(array_filter($existing, fn($p) => $p !== $path));
            $room->update(['image_room' => json_encode($existing)]);

            return response()->json(['success' => true]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => implode("\n", $e->validator->errors()->all()),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}