<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\StoresSafeUploads;
use App\Models\LetterArchive;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LetterArchiveController extends Controller
{
    use StoresSafeUploads;

    public function index()
    {
          $archives = LetterArchive::query()
        // 1. Urutkan berdasarkan tipe surat (SK, Legalitas, PCM, dst)
        ->orderBy('letter_type', 'asc') 
        // 2. Urutkan berdasarkan tanggal arsip terbaru di dalam tiap kelompok
        ->orderBy('date_archive', 'desc') 
        ->get();
    
        return view('archives.index',compact('archives'));
    }

    public function create()
    {
        return view('archives.create', [
            'action' => route('archive.store'),
            'method' => 'POST',
            'archive' => null,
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
                'letter_number' => FieldRules::code('letter_archives', 'letter_number', null, 50),
                'letter_title' => FieldRules::label(150),
                'date_archive' => FieldRules::date(),
                'letter_type' => FieldRules::enum(['SK', 'Usulan', 'Pengadaan', 'PCM', 'Ujian/Skripsi', 'Legalitas']),
                'letter_file' => FieldRules::document(),
            ]);
            if ($request->hasFile('letter_file')) {
                $data['letter_file'] = $this->storeSafeDocument($request->file('letter_file'), 'file-letter');
            }
            $data['user_id'] = $userId;
            LetterArchive::create($data);

            ToastMagic::success('Success', 'Berhasil Membuat Data Arsip !');

            return redirect()->route('data-archive');
        } catch (ValidationException $e) {
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function edit(LetterArchive $archive)
    {
        return view('archives.edit', [
            'action' => route('archive.update', $archive),
            'method' => 'PUT',
            'archive' => $archive,
        ]);
    }

    public function update(Request $request, LetterArchive $archive)
    {
        try {
            $rules = [
                'letter_number' => FieldRules::code('letter_archives', 'letter_number', $archive->id, 50),
                'letter_title' => FieldRules::label(150),
                'date_archive' => FieldRules::date(),
                'letter_type' => FieldRules::enum(['SK', 'Usulan', 'Pengadaan', 'PCM', 'Ujian/Skripsi', 'Legalitas']),
                'letter_file' => FieldRules::document(),
            ];
            $validatedData = $request->validate($rules);

            if ($request->file('letter_file')) {
                if ($archive->letter_archive) {
                    Storage::delete($archive->letter_archive);
                }

                $validatedData['letter_file'] = $this->storeSafeDocument($request->file('letter_file'), 'file-letter');
            }
            $archive->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Arsip !');

            return redirect()->route('data-archive');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy(Request $request, LetterArchive $archive)
    {
        $name = $archive->name;
        Storage::delete($archive->letter_file);
        $archive->delete();

        $message = 'Arsip "' . $name . '" Berhasil Dihapus.';

        if ($request->expectsJson()) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-archive');
    }

    public function show(LetterArchive $archive)
    {
        return view('archives.show',compact('archive'));
    }
}
