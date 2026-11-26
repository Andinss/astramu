<?php

namespace App\Http\Controllers;

use App\Exports\RoomsExport;
use App\Exports\RoomTemplateExport;
use App\Imports\RoomsImport;
use App\Models\Room;
use App\Models\Unit;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class RoomController extends Controller
{
    /**
     * Whitelist value yang boleh dikirim dari <select> form.
     * Generator kode tetap memakai nilai dari request, bukan konstanta ini.
     */
    private const BUILDINGS = ['A', 'B'];

    private const TYPE_CODES = ['1', 'R', '3', '4'];

    public function index()
    {
        $rooms = Room::withCount('inventories')->latest()->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create', [
            'action' => route('rooms.store'),
            'method' => 'POST',
            'room' => null,
        ]);
    }

    public function store(Request $request)
    {
        try {
            // code_preview sengaja tidak divalidasi/dipakai: kode & nomor
            // dibuat oleh event creating pada model Room.
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'building' => ['required', 'string', 'size:1', Rule::in(self::BUILDINGS)],
                'type_code' => ['required', 'string', 'max:2', Rule::in(self::TYPE_CODES)],
                'width' => 'nullable|numeric|min:0',
                'height' => 'nullable|numeric|min:0',
                'length' => 'nullable|numeric|min:0',
                'chair_total' => 'required|integer|min:0',
                'is_active' => 'required|boolean',
                'new_images' => 'nullable|array|max:7',
                'new_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            $validated['user_id'] = Auth::id();

            // Transaksi menahan lockForUpdate() dari generator sampai baris
            // rooms benar-benar tersimpan (anti race condition).
            $room = DB::transaction(fn () => Room::create($validated));

            // Foto disimpan setelah kode ruangan terbentuk dari event creating.
            if ($request->hasFile('new_images')) {
                $paths = [];
                foreach ($request->file('new_images') as $index => $file) {
                    $ext = $file->getClientOriginalExtension() ?: $file->extension();
                    $filename = $room->code.'_'.($index + 1).'.'.$ext;
                    $paths[] = $file->storeAs('room-img/'.$room->code, $filename, 'public');
                }

                $room->update(['image_room' => count($paths) ? json_encode($paths) : null]);
            }

            ToastMagic::success('Success', 'Berhasil membuat data ruangan!');

            return redirect()->route('data-room');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Error', 'Gagal membuat data ruangan! '.$message);

            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', [
            'action' => route('room.update', $room),
            'method' => 'PUT',
            'room' => $room,
        ]);
    }

    public function update(Request $request, Room $room)
    {
        try {
            $rules = [
                'name' => 'required|string|max:255',
                'building' => ['required', 'string', 'size:1', Rule::in(self::BUILDINGS)],
                'type_code' => ['required', 'string', 'max:2', Rule::in(self::TYPE_CODES)],
                'width' => 'nullable|numeric|min:0',
                'height' => 'nullable|numeric|min:0',
                'length' => 'nullable|numeric|min:0',
                'chair_total' => 'required|integer|min:0',
                'is_active' => 'required|boolean',
                'new_images' => 'nullable|array|max:7',
                'new_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
                'replace_paths' => 'nullable|string',
            ];

            $validated = $request->validate($rules);

            // Foto baru hanya diproses saat form disimpan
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
                    $filename = $room->code.'_'.($position + 1).'_'.uniqid().'.'.$ext;
                    $existing[$position] = $file->storeAs('room-img/'.$room->code, $filename, 'public');

                    if ($oldPath !== '') {
                        Storage::disk('public')->delete($oldPath);
                    }
                }

                $validated['image_room'] = json_encode(array_values($existing));
            }

            // Event updating pada model akan menghitung ulang number + code
            // bila building/type_code berubah.
            DB::transaction(fn () => $room->update($validated));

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
        $name = $room->name;
        $images = json_decode($room->image_room ?? '[]', true) ?: [];
        if (count($images)) {
            Storage::disk('public')->delete($images);
        }

        $room->delete();

        $message = 'Ruangan "'.$name.'" berhasil dihapus.';

        if ($wantsJson) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-room');
    }

    public function toggleActive(Room $room)
    {
        $room->update(['is_active' => ! $room->is_active]);

        ToastMagic::success(
            'Berhasil',
            'Ruangan "'.$room->name.'" berhasil '.
                ($room->is_active ? 'diaktifkan' : 'dinonaktifkan').'.'
        );

        return redirect()->route('data-room');
    }

    /**
     * Export ruangan — Excel (Unduh) atau halaman cetak/PDF.
     * Filter status & unit pengelola dari form modal.
     */
    public function export(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $rooms = $this->baseRoomQuery($request)->get()->sortBy('code')->values();

        // PDF → halaman cetak (user cetak ke PDF via browser).
        if (($request->export_format ?? 'pdf') === 'pdf') {
            return response()->view('rooms.print', $this->printContext($request, $rooms));
        }

        return Excel::download(new RoomsExport($rooms), 'ruangan-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Halaman cetak ruangan (dipakai Export PDF).
     */
    public function print(Request $request)
    {
        $rooms = $this->baseRoomQuery($request)->get()->sortBy('code')->values();

        return response()->view('rooms.print', $this->printContext($request, $rooms));
    }

    /**
     * Unduh template Excel impor ruangan.
     */
    public function template()
    {
        $exampleRow = [
            '',              // KODE — sistem generate dari GEDUNG + TIPE
            'Ruang Kelas 1', // NAMA RUANGAN
            'A',             // GEDUNG
            '1',             // TIPE RUANGAN
            40,              // KURSI
            8,               // PANJANG
            10,              // LEBAR
            3,               // TINGGI
            'Aktif',         // STATUS
        ];

        return Excel::download(new RoomTemplateExport($exampleRow), 'template-import-ruangan.xlsx');
    }

    /**
     * Import ruangan dari Excel/CSV — validasi per baris, simpan baris valid,
     * kumpulkan error baris yang gagal.
     */
    public function import(Request $request)
    {
        $request->validate(['import_file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:2048']]);

        $import = new RoomsImport;
        Excel::import($import, $request->file('import_file'));

        $errorCount = count($import->errors);

        if ($errorCount > 0) {
            $errors = array_slice($import->errors, 0, 5);
            $message = "Berhasil diimpor: {$import->imported} baris. Gagal: {$errorCount} baris.";
            if ($errorCount > count($errors)) {
                $message .= "\n...dan ".($errorCount - count($errors)).' baris lainnya.';
            }
            $message .= "\n".implode("\n", $errors);
            ToastMagic::warning('Import Ruangan', $message);
        } else {
            ToastMagic::success('Berhasil', "Berhasil diimpor {$import->imported} baris ruangan.");
        }

        return redirect()->route('data-room');
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

    /**
     * Endpoint JSON untuk pratinjau kode ruangan di form.
     * Hanya membaca kombinasi dari query string, tidak menyimpan apa pun.
     */
    public function previewCode(Request $request)
    {
        $validated = $request->validate([
            'building' => ['required', 'string', 'size:1', Rule::in(self::BUILDINGS)],
            'type_code' => ['required', 'string', 'max:2', Rule::in(self::TYPE_CODES)],
        ]);

        return response()->json([
            'code' => Room::generateCode($validated['building'], $validated['type_code']),
        ]);
    }

    public function uploadImage(Request $request, Room $room)
    {
        try {
            $validated = $request->validate([
                'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
                'old_path' => 'nullable|string',
            ]);

            if (! $request->hasFile('image')) {
                return response()->json(['success' => false, 'message' => 'Tidak ada file yang diupload'], 400);
            }

            $file = $request->file('image');
            $roomCode = $room->code;
            $ext = $file->getClientOriginalExtension() ?: $file->extension();
            $filename = $roomCode.'_'.time().'.'.$ext;
            $path = $file->storeAs('rooms/'.$roomCode, $filename, 'public');

            $existing = json_decode($room->image_room ?? '[]', true) ?: [];
            $oldPath = $validated['old_path'] ?? null;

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

            $absoluteUrl = Storage::url($path);
            $relativeUrl = parse_url($absoluteUrl, PHP_URL_PATH) ?: '/storage/'.ltrim($path, '/');

            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => $relativeUrl,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => implode("\n", $e->validator->errors()->all()),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }

    public function deleteImage(Request $request, Room $room)
    {
        try {
            $request->validate([
                'path' => 'required|string',
            ]);

            $path = $request->input('path');
            $existing = json_decode($room->image_room ?? '[]', true) ?: [];

            if (! in_array($path, $existing, true)) {
                return response()->json(['success' => false, 'message' => 'Gambar tidak ditemukan'], 404);
            }

            Storage::disk('public')->delete($path);
            $existing = array_values(array_filter($existing, fn ($p) => $p !== $path));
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
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Query dasar ruangan yang dipakai export & print
     * (filter status & unit pengelola dari form modal).
     */
    private function baseRoomQuery(Request $request): Builder
    {
        $status = $request->input('status');
        $unit = $request->input('unit');

        return Room::query()
            ->with(['user.unit'])
            ->withCount('inventories')
            ->when($status !== null && $status !== '', fn ($query) => $query->where('is_active', (bool) $status))
            ->when($unit, fn ($query) => $query->whereHas('user', fn ($q) => $q
                ->whereHas('unit', fn ($q2) => $q2->where('name', $unit))));
    }

    /**
     * Data view halaman cetak ruangan.
     */
    private function printContext(Request $request, Collection $rooms): array
    {
        $status = $request->input('status');
        $unit = $request->input('unit');

        return [
            'rooms' => $rooms,
            'statusFilter' => $status === null || $status === '' ? null : (bool) $status,
            'unitFilter' => $unit ? Unit::where('name', $unit)->first() : null,
        ];
    }
}
