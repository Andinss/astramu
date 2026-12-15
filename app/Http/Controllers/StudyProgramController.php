<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use App\Models\Unit;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudyProgramController extends Controller
{
    public function index()
    {
        $studyPrograms = StudyProgram::with('unit')
            ->orderBy('code')
            ->get();

        return view('study-program.index', [
            'studyPrograms' => $studyPrograms,
            'totalStudyPrograms' => $studyPrograms->count(),
            'activeStudyPrograms' => $studyPrograms->where('is_active', true)->count(),
            'inactiveStudyPrograms' => $studyPrograms->where('is_active', false)->count(),
        ]);
    }

    public function create()
    {
        return view('study-program.create', [
            'action' => route('study-program.store'),
            'method' => 'POST',
            'studyProgram' => null,
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
{
    try {
        // Validasi langsung di sini (tanpa memanggil $this->rules())
        $validatedData = $request->validate([
            'name' => FieldRules::personName(150),
            'code' => FieldRules::code('study_programs', 'code', null, 50),
            'unit_id' => ['required', 'uuid', 'exists:units,id'],
            'semester' => FieldRules::label(50),
            'is_active' => ['required', 'boolean'],
        ]);

        StudyProgram::create($validatedData);

        ToastMagic::success('Success', 'Berhasil Membuat Data Program Studi!');

        return redirect()->route('data-study-program');
    } catch (ValidationException $e) {
        $message = implode("\n", $e->validator->errors()->all());

        ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

        return back()->withErrors($e->validator)->withInput();
    } catch (\Exception $e) {
        report($e);
        ToastMagic::error('Error', 'Terjadi kesalahan saat menyimpan data. Coba lagi!');

        return back()->withInput();
    }
}

    public function edit(StudyProgram $studyProgram)
    {
        return view('study-program.edit', [
            'action' => route('study-program.update', $studyProgram),
            'method' => 'PUT',
            'studyProgram' => $studyProgram,
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

   public function update(Request $request, StudyProgram $studyProgram)
{
    try {
        // Validasi langsung di sini
        $validatedData = $request->validate([
            'name' => FieldRules::personName(150),
            'code' => FieldRules::code('study_programs', 'code', $studyProgram->id, 50),
            'unit_id' => ['required', 'uuid', 'exists:units,id'],
            'semester' => FieldRules::label(50),
            'is_active' => ['required', 'boolean'],
        ]);

        $studyProgram->update($validatedData);

        ToastMagic::success('Success', 'Berhasil Memperbarui Data Program Studi!');

        return redirect()->route('data-study-program');
    } catch (ValidationException $e) {
        $message = implode("\n", $e->validator->errors()->all());

        ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

        return back()->withErrors($e->validator)->withInput();
    } catch (\Exception $e) {
        report($e);
        ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

        return back()->withInput();
    }
}

    public function destroy(Request $request, StudyProgram $studyProgram)
    {
        $name = $studyProgram->name;
        $studyProgram->delete();

        $message = 'Program Studi "' . $name . '" Berhasil Dihapus.';

        if ($request->expectsJson()) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-study-program');
    }

  
}
