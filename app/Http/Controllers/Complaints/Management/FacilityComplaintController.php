<?php

namespace App\Http\Controllers\Complaints\Management;

use App\Http\Controllers\Controller;
use App\Models\FacilityComplaint;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FacilityComplaintController extends Controller
{
    public function index()
    {
        $complaints = FacilityComplaint::with(['unit', 'room', 'user'])
            ->latest()
            ->get();

        return view('complaints.management.index', compact('complaints'));
    }

    public function show(FacilityComplaint $complaint)
    {
        $complaint->load(['unit', 'room', 'user']);

        return view('complaints.management.show', compact('complaint'));
    }

    public function update(Request $request, FacilityComplaint $complaint)
    {
        try {
            $rules = [
                'status'         => 'required|in:Pending,In Progress,Completed,Rejected',
                'message_admin'  => 'nullable|string|max:1000',
                'image_response' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ];

            $validatedData = $request->validate($rules);

            if ($request->hasFile('image_response')) {
                if ($complaint->image_response) {
                    Storage::delete($complaint->image_response);
                }
                $validatedData['image_response'] = $request->file('image_response')->store('complaint-img');
            }

            $complaint->update([
                'status'         => $validatedData['status'],
                'message_admin'  => $validatedData['message_admin'] ?? null,
                'image_response' => $validatedData['image_response'] ?? $complaint->image_response,
            ]);

            ToastMagic::success('Berhasil', 'Status pengaduan "' . $complaint->code . '" telah diperbarui.');

            return redirect()->route('complaint.show', $complaint);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal memperbarui pengaduan! ' . $e->getMessage());

            return back();
        }
    }
}