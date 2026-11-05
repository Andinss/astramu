<?php

namespace App\Http\Controllers\Complaints\User;

use App\Http\Controllers\Controller;
use App\Models\FacilityComplaint;
use App\Models\Room;
use App\Models\Unit;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FacilityComplaintController extends Controller
{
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
                'unit_id'         => 'required|exists:units,id',
                'room_id'         => 'required|exists:rooms,id',
                'message_user'    => 'required|string|max:1000',
                'image_complaint' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ];

            $validatedData = $request->validate($rules);
            $validatedData['code'] = FacilityComplaint::generateCode();

            if ($request->hasFile('image_complaint')) {
                $validatedData['image_complaint'] = $request->file('image_complaint')->store('complaint-img');
            }

            $validatedData['status'] = 'Pending';
            $validatedData['user_id'] = $request->user()->id;

            FacilityComplaint::create($validatedData);

            ToastMagic::success('Success', 'Pengaduan berhasil dibuat!');

            return redirect()->route('data-my-complaint');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal membuat pengaduan! ' . $e->getMessage());

            return back()->withInput();
        }
    }

    public function destroy(Request $request, FacilityComplaint $complaint)
    {
        if ($complaint->user_id !== $request->user()->id || !in_array($complaint->status, ['Pending', 'Rejected'])) {
            ToastMagic::error('Gagal', 'Anda tidak dapat menghapus pengaduan yang sedang diproses atau sudah selesai.');
            return redirect()->back();
        }

        if ($complaint->image_complaint) {
            Storage::delete($complaint->image_complaint);
        }

        $complaint->delete();
        ToastMagic::success('Berhasil', 'Pengaduan berhasil dihapus.');
        
        return redirect()->route('data-my-complaint');
    }
}