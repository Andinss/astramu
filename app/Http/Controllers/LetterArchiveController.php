<?php

namespace App\Http\Controllers;

use App\Models\LetterArchive;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LetterArchiveController extends Controller
{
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
                'letter_number' => 'required|string|max:255|unique:letter_archives',
                'letter_title' => 'required|string|max:255',
                'date_archive' => 'required|date',
                'letter_type' => 'required|in:SK,Usulan,Pengadaan,PCM,Ujian/Skripsi,Legalitas',
                'letter_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ]);
            if ($request->hasFile('letter_file')) {
                $data['letter_file'] = $request->file('letter_file')->store('file-letter');
            }
            $data['user_id'] = $userId;
            LetterArchive::create($data);

            ToastMagic::success('Success', 'Berhasil Membuat Data Arsip !');

            return redirect()->route('data-archive');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Error', 'Gagal Membuat Data Arsip ! ' . $message);

            return back()->withInput();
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
                'letter_number' => 'required|string|max:255',
                'letter_title' => 'required|string|max:255',
                'date_archive' => 'required|date',
               'letter_type' => 'required|in:SK,Usulan,Pengadaan,PCM,Ujian/Skripsi,Legalitas',
                'letter_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ];
            $validatedData = $request->validate($rules);

            if ($request->file('letter_file')) {
                if ($archive->letter_archive) {
                    Storage::delete($archive->letter_archive);
                }

                $validatedData['letter_file'] = $request->file('letter_file')->store('file-letter');
            }
            $archive->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Arsip !');

            return redirect()->route('data-archive');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy(LetterArchive $archive)
    {
        $name = $archive->name;
        Storage::delete($archive->letter_file);
        $archive->delete();

        ToastMagic::success('Berhasil', 'Arsip "' . $name . '" Berhasil Dihapus.');

        return redirect()->route('data-archive');
    }

    public function show(LetterArchive $archive)
    {
        return view('archives.show',compact('archive'));
    }
}
