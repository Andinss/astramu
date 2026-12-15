<?php

namespace App\Http\Controllers\Complaints\User;

use App\Http\Controllers\Concerns\StoresSafeUploads;
use App\Http\Controllers\Controller;
use App\Models\FacilityComplaint;
use App\Models\Room;
use App\Models\Unit;
use App\Notifications\FacilityComplaintSubmitted;
use App\Services\NotificationService;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FacilityComplaintController extends Controller
{
    use StoresSafeUploads;

    public function index(Request $request)
    {
        $complaints = FacilityComplaint::with(['unit', 'room'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('complaints.user.index', compact('complaints'));
    }

    public function show(Request $request, FacilityComplaint $complaint)
    {
        abort_if($complaint->user_id !== $request->user()->id, 403);
        $complaint->load(['unit', 'room', 'user']);

        return view('complaints.user.show', compact('complaint'));
    }

    public function create()
    {
        $units = Unit::all();
        $rooms = Room::all();

        return view('complaints.user.create', [
            'action'    => route('my-complaint.store'),
            'method'    => 'POST',
            'complaint' => null,
            'units'     => $units,
            'rooms'     => $rooms,
            'generatedCode' => FacilityComplaint::generateCode(),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $rules = [
                'unit_id' => ['required', 'exists:units,id'],
                'room_id' => ['required', 'exists:rooms,id'],
                'message_user' => FieldRules::freeText(1000, 5),
                'image_complaint' => FieldRules::image(),
            ];

            $validatedData = $request->validate($rules);
            $validatedData['code'] = FacilityComplaint::generateCode();

            if ($request->hasFile('image_complaint')) {
                $validatedData['image_complaint'] = $this->storeSafeImage(
                    $request->file('image_complaint'),
                    'complaint-img'
                );
            }

            $validatedData['status'] = 'Pending';
            $validatedData['user_id'] = $request->user()->id;

            $complaint = FacilityComplaint::create($validatedData);

            NotificationService::notifyByPermissions(['complaints.update'], new FacilityComplaintSubmitted([
                'category' => 'complaint',
                'title' => 'Pengaduan sarpras baru',
                'message' => ($request->user()->name ?? 'Pengguna').' membuat pengaduan "'.$complaint->code.'".',
                'url' => route('complaint.show', $complaint),
                'reference_code' => $complaint->code,
                'status' => $complaint->statusLabel(),
                'actor_name' => $request->user()->name,
                'icon' => 'ri-tools-line',
                'icon_bg' => 'bg-rose-50 text-rose-700 border-rose-200',
            ]), $request->user()->id);

            ToastMagic::success('Success', 'Pengaduan berhasil dibuat!');

            return redirect()->route('data-my-complaint');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal membuat pengaduan. Coba lagi.');

            return back()->withInput();
        }
    }

    public function destroy(Request $request, FacilityComplaint $complaint)
    {
        $wantsJson = $request->expectsJson();

        if ($complaint->user_id !== $request->user()->id || !in_array($complaint->status, ['Pending', 'Rejected'])) {
            $message = 'Anda tidak dapat menghapus pengaduan yang sedang diproses atau sudah selesai.';

            if ($wantsJson) {
                return response()->json(['title' => 'Gagal Menghapus', 'message' => $message], 422);
            }

            ToastMagic::error('Gagal', $message);

            return redirect()->back();
        }

        if ($complaint->image_complaint) {
            Storage::delete($complaint->image_complaint);
        }

        $complaint->delete();

        $message = 'Pengaduan berhasil dihapus.';

        if ($wantsJson) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-my-complaint');
    }
}