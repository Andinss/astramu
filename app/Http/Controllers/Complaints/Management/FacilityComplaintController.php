<?php

namespace App\Http\Controllers\Complaints\Management;

use App\Exports\ComplaintsExport;
use App\Http\Controllers\Concerns\StoresSafeUploads;
use App\Http\Controllers\Controller;
use App\Models\FacilityComplaint;
use App\Notifications\FacilityComplaintStatusUpdated;
use App\Services\NotificationService;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class FacilityComplaintController extends Controller
{
    use StoresSafeUploads;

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
                'status' => FieldRules::enum(['Pending', 'In Progress', 'Completed', 'Rejected']),
                'message_admin' => FieldRules::freeText(1000, 2, false),
                'image_response' => array_merge(['required_if:status,Completed'], FieldRules::image()),
            ];

            $messages = [
                'image_response.required_if' => 'Foto bukti perbaikan wajib diunggah jika status diubah menjadi Completed.',
                'image_response.image' => 'File yang diunggah harus berupa gambar.',
                'image_response.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'image_response.max' => 'Ukuran gambar maksimal 5 MB.',
            ];

            $validatedData = $request->validate($rules, $messages);

            if ($request->hasFile('image_response')) {
                if ($complaint->image_response) {
                    Storage::delete($complaint->image_response);
                }
                $validatedData['image_response'] = $this->storeSafeImage(
                    $request->file('image_response'),
                    'complaint-img'
                );
            }

            $complaint->update([
                'status' => $validatedData['status'],
                'message_admin' => $validatedData['message_admin'] ?? null,
                'image_response' => $validatedData['image_response'] ?? $complaint->image_response,
            ]);

            $complaint->loadMissing('user');
            $statusLabel = $complaint->statusLabel();
            NotificationService::notifyUser($complaint->user, new FacilityComplaintStatusUpdated([
                'category' => 'complaint',
                'title' => 'Status pengaduan diperbarui',
                'message' => 'Pengaduan "'.$complaint->code.'" kini berstatus '.$statusLabel.'.'.(!empty($validatedData['message_admin']) ? ' Catatan: '.$validatedData['message_admin'] : ''),
                'url' => route('my-complaint.show', $complaint),
                'reference_code' => $complaint->code,
                'status' => $statusLabel,
                'actor_name' => $request->user()?->name,
                'icon' => 'ri-tools-line',
                'icon_bg' => match ($complaint->status) {
                    'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'Rejected' => 'bg-red-50 text-red-600 border-red-200',
                    'In Progress' => 'bg-blue-50 text-blue-700 border-blue-200',
                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                },
            ]), $request->user()?->id);

            ToastMagic::success('Berhasil', 'Status pengaduan "'.$complaint->code.'" telah diperbarui.');

            return redirect()->route('data-complaint', $complaint);
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal memperbarui pengaduan. Coba lagi.');

            return back();
        }
    }

    /**
     * Export pengaduan — Excel (Unduh) atau halaman cetak/PDF.
     * Filter status, ruangan & unit dari form modal export.
     */
    public function export(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $complaints = $this->baseComplaintQuery($request)->get()->sortByDesc('created_at')->values();

        if (($request->input('export_format') ?? 'pdf') === 'pdf') {
            return response()->view('complaints.management.print', $this->printContext($request, $complaints));
        }

        return Excel::download(new ComplaintsExport($complaints), 'pengaduan-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Halaman cetak pengaduan (dipakai Export PDF).
     */
    public function print(Request $request)
    {
        $complaints = $this->baseComplaintQuery($request)->get()->sortByDesc('created_at')->values();

        return response()->view('complaints.management.print', $this->printContext($request, $complaints));
    }

    /**
     * Query dasar pengaduan yang dipakai export & print.
     */
    private function baseComplaintQuery(Request $request): Builder
    {
        $status = $request->input('status');
        $room = $request->input('ruangan');
        $unit = $request->input('unit');

        return FacilityComplaint::query()
            ->with(['unit', 'room', 'user'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($room, fn ($query) => $query->whereHas('room', fn ($q) => $q->where('code', $room)))
            ->when($unit, fn ($query) => $query->whereHas('unit', fn ($q) => $q->where('name', $unit)));
    }

    /**
     * Data view halaman cetak pengaduan.
     */
    private function printContext(Request $request, Collection $complaints): array
    {
        return [
            'complaints' => $complaints,
            'statusLabel' => $request->input('status'),
            'ruanganFilter' => $request->input('ruangan'),
            'unitFilter' => $request->input('unit'),
        ];
    }
}
